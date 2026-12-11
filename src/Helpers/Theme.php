<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Helpers;

use Illuminate\Support\Str;

class Theme
{
    /**
     * Fonts classic Outlook can show, by lower-case name.
     */
    private const array OUTLOOK_FONTS = [
        'arial' => 'Arial',
        'arial black' => 'Arial Black',
        'calibri' => 'Calibri',
        'cambria' => 'Cambria',
        'candara' => 'Candara',
        'comic sans ms' => 'Comic Sans MS',
        'consolas' => 'Consolas',
        'constantia' => 'Constantia',
        'corbel' => 'Corbel',
        'courier new' => 'Courier New',
        'georgia' => 'Georgia',
        'impact' => 'Impact',
        'lucida sans unicode' => 'Lucida Sans Unicode',
        'palatino linotype' => 'Palatino Linotype',
        'segoe ui' => 'Segoe UI',
        'tahoma' => 'Tahoma',
        'times new roman' => 'Times New Roman',
        'trebuchet ms' => 'Trebuchet MS',
        'verdana' => 'Verdana',
        'monospace' => 'Courier New',
        'sans-serif' => 'Arial',
        'serif' => 'Times New Roman',
    ];

    /**
     * Color behind a theme color name, or the color itself.
     */
    public static function color(mixed $color): string
    {
        /** @var string|null $color */
        $themed = config('mail_components.theme.'.$color);

        return is_string($themed) ? $themed : (string) $color;
    }

    /**
     * Class the Layout gives the dark version of a color.
     *
     * @param  'bg'|'text'|'border'  $property
     */
    public static function dark(string $property, mixed $color): string
    {
        $palette = self::palette();

        /** @var string|null $color */
        $name = self::name((string) $color);

        return match (true) {
            isset($palette[$name]) => "dark-$property-$name",
            $palette === [], $property !== 'bg', $color === 'transparent' => '',
            default => 'dark-keep',
        };
    }

    /**
     * Dark colors by the name used in their classes.
     *
     * @return array<string, string>
     */
    public static function palette(): array
    {
        if (! config('mail_components.dark_mode', true)) {
            return [];
        }

        /** @var array<string, mixed> $dark */
        $dark = config('mail_components.theme.dark') ?: [];

        $colors = array_filter($dark, is_string(...));

        /** @var array<string, array{background?: string, text?: string}> $buttons */
        $buttons = $dark['buttons'] ?? [];

        foreach ($buttons as $name => $button) {
            /** @var array{background?: string, text?: string} $light */
            $light = config('mail_components.theme.buttons.'.$name) ?: [];

            $background = $button['background'] ?? $light['background'] ?? 'primary';
            $text = $button['text'] ?? $light['text'] ?? 'primary_text';

            $colors["buttons.$name.background"] = $colors[$background] ?? self::color($background);
            $colors["buttons.$name.text"] = $colors[$text] ?? self::color($text);
        }

        $palette = [];

        foreach ($colors as $name => $color) {
            $palette[self::name($name)] = $color;
        }

        return $palette;
    }

    /**
     * Dark colors an email uses, by property and name.
     *
     * @return array{bg: array<string, string>, text: array<string, string>, border: array<string, string>}
     */
    public static function used(string $html): array
    {
        $used = fn (string $property): array => array_filter(
            self::palette(),
            fn (string $name): bool => Str::contains($html, "dark-$property-$name"),
            ARRAY_FILTER_USE_KEY,
        );

        return ['bg' => $used('bg'), 'text' => $used('text'), 'border' => $used('border')];
    }

    /**
     * Dark styles behind the classes of a component.
     *
     * @return array<string, string>
     */
    public static function styles(string $classes): array
    {
        $palette = self::palette();
        $text = self::color(config('mail_components.layout.color', 'text'));
        $styles = [];

        foreach (Str::of($classes)->explode(' ') as $class) {
            $name = Str::after($class, '-');
            $color = Str::after($name, '-');

            $styles = [...$styles, ...match (Str::before($name, '-')) {
                'keep' => ['color' => $text, 'color-scheme' => 'light'],
                'bg' => [
                    'background-color' => $palette[$color],
                    'color' => $palette["$color-text"] ?? $palette['text'] ?? $text,
                    'color-scheme' => 'dark',
                ],
                'text' => ['color' => $palette[$color]],
                'border' => ['border-color' => $palette[$color]],
                default => [],
            }];
        }

        return $styles;
    }

    /**
     * First font of a family that classic Outlook can show.
     */
    public static function outlookFont(string $family): string
    {
        foreach (self::fonts($family) as $font) {
            if (isset(self::OUTLOOK_FONTS[$font])) {
                return self::OUTLOOK_FONTS[$font];
            }
        }

        return 'Arial';
    }

    /**
     * Whether classic Outlook needs another font than the first.
     */
    public static function replacesFont(string $family): bool
    {
        return self::fonts($family)[0] !== Str::lower(self::outlookFont($family));
    }

    /**
     * Color as the hex value classic Outlook's shapes need.
     */
    public static function hex(string $color): string
    {
        if (preg_match('/^#([\da-f])([\da-f])([\da-f])$/i', $color, $digits)) {
            return "#$digits[1]$digits[1]$digits[2]$digits[2]$digits[3]$digits[3]";
        }

        if (! preg_match('/^(rgb|hsl)a?\(\s*([\d.]+)(?:deg)?[\s,]+([\d.]+)%?[\s,]+([\d.]+)%?/i', $color, $parts)) {
            return $color;
        }

        $values = array_map(floatval(...), array_slice($parts, 2));

        if (Str::lower($parts[1]) === 'hsl') {
            [$hue, $saturation, $lightness] = [$values[0], $values[1] / 100, $values[2] / 100];

            $values = array_map(function (int $offset) use ($hue, $saturation, $lightness): float {
                $position = fmod($offset + $hue / 30, 12);

                return 255 * ($lightness - $saturation * min($lightness, 1 - $lightness) * max(-1, min($position - 3, 9 - $position, 1)));
            }, [0, 8, 4]);
        }

        return vsprintf('#%02x%02x%02x', array_map(fn (float $value): int => (int) round(min(255, $value)), $values));
    }

    /**
     * Names in a font family, in lower case.
     *
     * @return non-empty-list<string>
     */
    private static function fonts(string $family): array
    {
        return array_map(fn (string $font): string => Str::lower(trim($font, " \n\t\"'")), explode(',', $family));
    }

    /**
     * Color name as it appears in a class.
     */
    private static function name(string $color): string
    {
        return Str::slug(str_replace(['.', '_'], '-', $color));
    }
}
