<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Tests\Concerns;

/**
 * Support is taken from caniemail.com, for Gmail, Outlook, Outlook.com, Yahoo and Apple Mail.
 */
trait ChecksEmailClientRules
{
    use ReadsEmailsLikeOutlook;

    /**
     * Bytes after which Gmail hides the rest of an email.
     */
    private const int EMAIL_SIZE = 102 * 1024;

    /**
     * Characters after which Gmail drops a style block.
     */
    private const int STYLE_SIZE = 8192;

    /**
     * Width of the email, which classic Outlook lets images stretch.
     */
    private const int EMAIL_WIDTH = 600;

    /**
     * Elements every email client shows.
     */
    private const array ELEMENTS = [
        'html', 'head', 'meta', 'title', 'link', 'style', 'body',
        'table', 'thead', 'tbody', 'tfoot', 'tr', 'th', 'td',
        'div', 'span', 'center', 'p', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'hr', 'br',
        'a', 'img', 'ul', 'ol', 'li', 'strong', 'b', 'em', 'i', 'u', 'small', 'blockquote', 'pre', 'code',
    ];

    /**
     * Elements only classic Outlook reads.
     */
    private const string OUTLOOK_ELEMENTS = '/^(xml|[ovw]:\w+)$/';

    /**
     * Attributes webmail removes.
     */
    private const string REMOVED_ATTRIBUTES = '/^(on\w+|srcset|sizes|loading|hidden|aria-labelledby|aria-describedby)$/';

    /**
     * Attributes holding an address.
     */
    private const array ADDRESSES = ['href', 'src', 'background', 'action'];

    /**
     * Addresses that work outside of a website.
     */
    private const string ABSOLUTE = '/^(https?:\/\/[^\/\s]|mailto:.|tel:.|cid:.)/i';

    /**
     * CSS properties webmail keeps.
     */
    private const string PROPERTIES = '/^(
        background(-(color|image|position|repeat|size))?
        |border(-(top|right|bottom|left))?(-(color|style|width))?|border-(collapse|radius|spacing)
        |(margin|padding)(-(top|right|bottom|left))?
        |((min|max)-)?(width|height)|box-sizing|display|float|clear|overflow(-[xy])?|opacity
        |table-layout|caption-side|empty-cells|vertical-align|direction
        |color|font(-(family|size|style|weight|variant))?|line-height|letter-spacing|list-style(-type)?
        |text-(align|decoration|indent|overflow|transform)|white-space|word-(break|spacing|wrap)
        |mso-[a-z-]+|v-text-anchor
    )$/x';

    /**
     * CSS properties for a whole email, not a single element.
     */
    private const string DOCUMENT_PROPERTIES = '/^((supported-)?color-schemes?|-(webkit|ms)-text-size-adjust|-ms-interpolation-mode)$/';

    /**
     * CSS values email clients ignore, by what they are called.
     */
    private const array VALUES = [
        'a variable' => '/var\(/i',
        'a calculation' => '/\b(calc|min|max|clamp)\(/i',
        'a gradient' => '/gradient\(/i',
        'a see-through color' => '/\b(rgb|hsl)a\(|\b(rgb|hsl)\([^)]*\/|#([\da-f]{4}|[\da-f]{8})\b/i',
        'a modern color' => '/\b(oklch|oklab|lch|lab|hwb|color|color-mix|light-dark)\(/i',
        'a unit classic Outlook ignores' => '/\d(rem|ch|[sld]?v(w|h|i|b|min|max))\b/i',
        'twice escaped text' => '/&#?\w+;/',
    ];

    /**
     * Check that every email client can show an email.
     */
    private function assertFollowsEmailClientRules(string $html): void
    {
        $this->assertSame([], $this->brokenRules($html));
    }

    /**
     * Email client rules some markup breaks.
     *
     * @return list<string>
     */
    private function brokenRules(string $html): array
    {
        $broken = strlen($html) > self::EMAIL_SIZE ? ['Gmail cuts off emails over 102 KB.'] : [];

        foreach ([$this->others($html), $this->outlook($html)] as $outlook => $markup) {
            preg_match_all('/<style[^>]*>(.*?)<\/style>/s', $markup, $blocks);

            $markup = str_replace($blocks[1], '', $markup);

            $broken = [
                ...$broken,
                ...array_merge(...array_map($this->brokenStyleRules(...), $blocks[1])),
                ...$this->brokenMarkupRules($markup, $outlook === 1),
            ];
        }

        return array_values(array_unique($broken));
    }

    /**
     * Rules the tags of an email break.
     *
     * @return list<string>
     */
    private function brokenMarkupRules(string $html, bool $outlook): array
    {
        $broken = [];

        preg_match_all('/<([a-z][\w:-]*)((?:"[^"]*"|\'[^\']*\'|[^"\'>])*)>/i', $html, $tags, PREG_SET_ORDER);

        if (count($tags) !== preg_match_all('/<[a-z]/i', $html)) {
            $broken[] = 'A tag is not closed.';
        }

        foreach ($tags as [, $tag, $rest]) {
            $tag = strtolower($tag);

            if (! in_array($tag, self::ELEMENTS, true) && (! $outlook || ! preg_match(self::OUTLOOK_ELEMENTS, $tag))) {
                $broken[] = "<$tag> is not supported.";
            }

            preg_match_all('/([^\s=]+)(?:\s*=\s*(?|"([^"]*)"|\'([^\']*)\'|([^\s"\']+)))?/', rtrim($rest, '/ '), $pairs, PREG_SET_ORDER);

            $attributes = [];

            foreach ($pairs as $pair) {
                $name = strtolower($pair[1]);

                if (preg_match('/["\'<>]/', $name)) {
                    $broken[] = "<$tag> has an unescaped quote.";
                } elseif (isset($attributes[$name])) {
                    $broken[] = "<$tag> has more than one $name.";
                }

                $attributes[$name] ??= trim(html_entity_decode($pair[2] ?? '', ENT_QUOTES | ENT_HTML5));
            }

            $broken = [...$broken, ...$this->brokenAttributeRules($tag, $attributes)];
        }

        return $broken;
    }

    /**
     * Rules the attributes of a tag break.
     *
     * @param  array<string, string>  $attributes
     * @return list<string>
     */
    private function brokenAttributeRules(string $tag, array $attributes): array
    {
        $broken = [];

        foreach ($attributes as $name => $value) {
            $rule = match (true) {
                (bool) preg_match(self::REMOVED_ATTRIBUTES, $name) => 'is not supported',
                in_array($name, self::ADDRESSES, true) && ! preg_match(self::ABSOLUTE, $value) => 'is not a full address',
                in_array($name, ['width', 'height'], true) && ! preg_match('/^\d+(\.\d+)?%?$/', $value) => 'is not a size',
                $name === 'bgcolor' && ! preg_match('/^#([\da-f]{3}|[\da-f]{6})$/i', $value) => 'is not a hex color',
                default => null,
            };

            if ($rule !== null) {
                $broken[] = "<$tag $name=\"$value\"> $rule.";
            }
        }

        if ($tag === 'img') {
            if (! isset($attributes['alt'])) {
                $broken[] = '<img> has no alt.';
            }

            if (! ctype_digit($attributes['width'] ?? '') || (int) $attributes['width'] > self::EMAIL_WIDTH) {
                $broken[] = '<img> has no width in pixels that fits the email.';
            }
        }

        return [...$broken, ...$this->brokenDeclarationRules($attributes['style'] ?? '', $tag === 'html')];
    }

    /**
     * Rules a style block breaks.
     *
     * @return list<string>
     */
    private function brokenStyleRules(string $css): array
    {
        $broken = strlen($css) > self::STYLE_SIZE ? ['Gmail drops style blocks over 8192 characters.'] : [];

        if (str_contains($css, '@import')) {
            $broken[] = '@import is not supported.';
        }

        preg_match_all('/\{([^{}]*)\}/', (string) preg_replace('/\/\*.*?\*\//s', '', $css), $rules);

        foreach ($rules[1] as $declarations) {
            $broken = [...$broken, ...$this->brokenDeclarationRules($declarations, true)];
        }

        return $broken;
    }

    /**
     * Rules CSS declarations break.
     *
     * @return list<string>
     */
    private function brokenDeclarationRules(string $css, bool $document = false): array
    {
        $broken = [];

        foreach (self::VALUES as $name => $pattern) {
            if (preg_match($pattern, $css)) {
                $broken[] = "CSS has $name.";
            }
        }

        // Semicolons inside of brackets belong to an address.
        foreach (preg_split('/;(?![^(]*\))/', html_entity_decode($css, ENT_QUOTES | ENT_HTML5)) ?: [] as $declaration) {
            if (trim($declaration) === '') {
                continue;
            }

            [$property, $value] = [...array_map(trim(...), explode(':', $declaration, 2)), ''];

            $property = strtolower($property);

            if (! preg_match(self::PROPERTIES, $property) && (! $document || ! preg_match(self::DOCUMENT_PROPERTIES, $property))) {
                $broken[] = "CSS property $property is not supported.";
            }

            if ($value === '' || ($property === 'display' && preg_match('/flex|grid/i', $value)) || (str_starts_with($property, 'margin') && preg_match('/(^|\s)-/', $value))) {
                $broken[] = "CSS value $property: $value is not supported.";
            }

            if (preg_match('/url\(\s*["\']?([^"\')]*)/i', $value, $address) && ! preg_match(self::ABSOLUTE, $address[1])) {
                $broken[] = "CSS $value is not a full address.";
            }
        }

        return $broken;
    }
}
