<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Helpers;

use Illuminate\Support\Str;

class Theme
{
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
     * Color name as it appears in a class.
     */
    private static function name(string $color): string
    {
        return Str::slug(str_replace(['.', '_'], '-', $color));
    }
}
