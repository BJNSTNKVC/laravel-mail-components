<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Helpers;

use DOMDocument;
use DOMElement;
use DOMNode;
use DOMText;
use Illuminate\Support\Str;

class PlainText
{
    /**
     * Elements readers never see.
     */
    private const array HIDDEN = ['head', 'script', 'style', 'template', 'title'];

    /**
     * Elements with an empty line around them.
     */
    private const array BLOCKS = [
        'address', 'article', 'aside', 'dl', 'fieldset', 'figure', 'footer', 'form', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6',
        'header', 'main', 'nav', 'p', 'section', 'table',
    ];

    /**
     * Elements starting on a line of their own.
     */
    private const array LINES = ['caption', 'center', 'dd', 'div', 'dt', 'figcaption'];

    /**
     * Text of an email's markup.
     */
    public static function from(string $html): string
    {
        $document = new DOMDocument;
        $errors = libxml_use_internal_errors(true);

        // Without the encoding, letters outside of ASCII would be misread.
        $document->loadHTML('<?xml encoding="utf-8" ?>'.$html);

        libxml_clear_errors();
        libxml_use_internal_errors($errors);

        return trim((string) preg_replace(['/ +\n/', '/\n{3,}/'], ["\n", "\n\n"], self::children($document)));
    }

    /**
     * Text of everything inside an element.
     */
    private static function children(DOMNode $node): string
    {
        $text = '';

        foreach ($node->childNodes as $child) {
            $part = self::read($child);

            // Spaces next to another space or at the edge of a line don't show.
            if (preg_match('/\s$/', $text)) {
                $part = ltrim($part, ' ');
            }

            // An element that needs a line of its own is on one already.
            if (str_ends_with($text, "\n") && preg_match('/^\n[^\n]/', $part)) {
                $part = substr($part, 1);
            }

            $text = (str_starts_with($part, "\n") ? rtrim($text, ' ') : $text).$part;
        }

        return $text;
    }

    /**
     * Text of a single element.
     */
    private static function read(DOMNode $node): string
    {
        if ($node instanceof DOMText) {
            return (string) preg_replace('/[\s\x{A0}]+/u', ' ', $node->data);
        }

        if (! $node instanceof DOMElement || self::hidden($node)) {
            return '';
        }

        return match (true) {
            $node->tagName === 'br' => "\n",
            $node->tagName === 'hr' => self::block('---'),
            $node->tagName === 'img' => $node->getAttribute('alt'),
            $node->tagName === 'a' => self::link($node),
            $node->tagName === 'pre' => self::block($node->textContent),
            $node->tagName === 'blockquote' => self::block(self::indent('> ', self::children($node), '> ')),
            $node->tagName === 'tr' => self::row($node),
            in_array($node->tagName, ['ol', 'ul'], true) => self::items($node),
            in_array($node->tagName, self::BLOCKS, true) => self::block(trim(self::children($node))),
            in_array($node->tagName, self::LINES, true) => self::line(self::children($node)),
            default => self::children($node),
        };
    }

    /**
     * Whether readers of the HTML version don't see an element.
     */
    private static function hidden(DOMElement $element): bool
    {
        return in_array($element->tagName, self::HIDDEN, true)
            || $element->hasAttribute('hidden')
            || preg_match('/display:\s*none/i', $element->getAttribute('style'));
    }

    /**
     * Text with an empty line around it.
     */
    private static function block(string $text): string
    {
        return trim($text) === '' ? '' : "\n\n".trim($text, "\n")."\n\n";
    }

    /**
     * Text on a line of its own.
     */
    private static function line(string $text): string
    {
        return trim($text) === '' ? '' : "\n".trim($text, ' ')."\n";
    }

    /**
     * Text with a marker in front of it.
     */
    private static function indent(string $marker, string $text, string $next): string
    {
        return $marker.str_replace("\n", "\n".$next, trim((string) preg_replace('/\n{3,}/', "\n\n", $text)));
    }

    /**
     * Text of a link, followed by its address.
     */
    private static function link(DOMElement $link): string
    {
        $text = self::children($link);
        $address = (string) preg_replace('/^(mailto:|tel:)([^?]*).*$/i', '$2', trim($link->getAttribute('href')));

        if ($address === '' || str_starts_with($address, '#') || trim($text) === $address) {
            return $text;
        }

        if (trim($text) === '') {
            return $address;
        }

        return rtrim($text)." ($address)".Str::after($text, rtrim($text));
    }

    /**
     * Items of a list, one per line.
     */
    private static function items(DOMElement $list): string
    {
        $number = (int) ($list->getAttribute('start') ?: 1);
        $items = [];

        foreach ($list->childNodes as $item) {
            if (! $item instanceof DOMElement) {
                continue;
            }

            $marker = $list->tagName === 'ol' ? $number++.'. ' : '- ';
            $text = (string) preg_replace('/\n{2,}/', "\n", self::children($item));

            if (trim($text) !== '') {
                $items[] = self::indent($marker, $text, str_repeat(' ', strlen($marker)));
            }
        }

        return self::block(implode("\n", $items));
    }

    /**
     * Cells of a table row.
     */
    private static function row(DOMElement $row): string
    {
        $cells = [];

        foreach ($row->childNodes as $cell) {
            $cells[] = trim(self::children($cell));
        }

        $cells = array_filter($cells, fn (string $cell): bool => $cell !== '');

        // Cells that only lay out the email hold sections of their own.
        return self::layout($row) || str_contains(implode('', $cells), "\n")
            ? self::block(implode("\n\n", $cells))
            : self::line(implode(' | ', $cells));
    }

    /**
     * Whether the table around a row only lays out the email.
     */
    private static function layout(DOMElement $row): bool
    {
        $parent = $row->parentNode;

        while ($parent instanceof DOMElement && $parent->tagName !== 'table') {
            $parent = $parent->parentNode;
        }

        return $parent instanceof DOMElement && $parent->getAttribute('role') === 'presentation';
    }
}
