<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Tests\Feature\Helpers;

use Bjnstnkvc\MailComponents\Helpers\Theme;
use Bjnstnkvc\MailComponents\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class ThemeTest extends TestCase
{
    #[Test]
    #[DataProvider('colors')]
    public function it_resolves_a_color(?string $color, string $expected): void
    {
        config(['mail_components.theme.surface' => '#fafafa']);

        $this->assertSame($expected, Theme::color($color));
    }

    /**
     * @param  'bg'|'text'|'border'  $property
     */
    #[Test]
    #[DataProvider('classes')]
    public function it_names_the_dark_class_of_a_color(string $property, ?string $color, string $expected): void
    {
        $this->assertSame($expected, Theme::dark($property, $color));
    }

    #[Test]
    public function it_needs_no_dark_classes_with_dark_mode_off(): void
    {
        config(['mail_components.dark_mode' => false]);

        $this->assertSame('', Theme::dark('bg', 'surface'));
        $this->assertSame('', Theme::dark('bg', '#fef3c7'));
        $this->assertSame([], Theme::palette());
    }

    #[Test]
    public function it_fills_in_what_a_dark_button_leaves_out(): void
    {
        config([
            'mail_components.theme.buttons.accent' => ['background' => '#be185d'],
            'mail_components.theme.dark' => [
                'primary_text' => '#111111',
                'muted' => '#222222',
                'buttons' => [
                    'accent' => ['background' => 'muted'],
                    'blue' => ['text' => '#333333'],
                    'unknown' => [],
                ],
            ],
        ]);

        $this->assertSame([
            'primary-text' => '#111111',
            'muted' => '#222222',
            'buttons-accent-background' => '#222222',
            'buttons-accent-text' => '#111111',
            'buttons-blue-background' => '#0f7bb9',
            'buttons-blue-text' => '#333333',
            'buttons-unknown-background' => '#000000',
            'buttons-unknown-text' => '#111111',
        ], Theme::palette());
    }

    #[Test]
    public function it_finds_the_dark_colors_an_email_uses(): void
    {
        $this->assertSame([
            'bg' => ['surface' => '#1e1e1e'],
            'text' => ['text' => '#f2f2f2'],
            'border' => [],
        ], Theme::used('<td class="dark-bg-surface"><p class="lead dark-text-text dark-text-unknown">'));
    }

    /**
     * @param  array<string, string>  $expected
     */
    #[Test]
    #[DataProvider('styles')]
    public function it_turns_dark_classes_into_styles(string $classes, array $expected): void
    {
        $this->assertSame($expected, Theme::styles($classes));
    }

    #[Test]
    public function it_keeps_the_text_color_without_a_dark_one(): void
    {
        config(['mail_components.theme.dark' => ['surface' => '#1e1e1e']]);

        $this->assertSame('#000000', Theme::styles('dark-bg-surface')['color']);
    }

    /**
     * @param  non-empty-list<string>  $colors
     */
    #[Test]
    #[DataProvider('readableColors')]
    public function it_picks_a_color_readers_can_see(array $colors, string $background, bool $dark, string $expected): void
    {
        $this->assertSame($expected, Theme::readable($colors, $background, $dark));
    }

    #[Test]
    #[DataProvider('contrasts')]
    public function it_measures_the_contrast_of_two_colors(string $color, string $other, float $expected): void
    {
        $this->assertEqualsWithDelta($expected, Theme::contrast($color, $other), 0.01);
        $this->assertEqualsWithDelta($expected, Theme::contrast($other, $color), 0.01);
    }

    #[Test]
    #[DataProvider('fonts')]
    public function it_picks_a_font_for_classic_outlook(string $family, string $expected, bool $replaced): void
    {
        $this->assertSame($expected, Theme::outlookFont($family));
        $this->assertSame($replaced, Theme::replacesFont($family));
    }

    #[Test]
    #[DataProvider('hexColors')]
    public function it_turns_a_color_into_a_hex_value(string $color, string $expected): void
    {
        $this->assertSame($expected, Theme::hex($color));
    }

    /**
     * Colors and their class in dark mode.
     *
     * @return array<string, array{'bg'|'text'|'border', string|null, string}>
     */
    public static function classes(): array
    {
        return [
            'theme background' => ['bg', 'surface', 'dark-bg-surface'],
            'theme text' => ['text', 'primary_text', 'dark-text-primary-text'],
            'theme border' => ['border', 'border', 'dark-border-border'],
            'button background' => ['bg', 'buttons.black.background', 'dark-bg-buttons-black-background'],
            'background of its own' => ['bg', '#fef3c7', 'dark-keep'],
            'image address' => ['bg', 'https://example.com/hero.png', 'dark-keep'],
            'transparent background' => ['bg', 'transparent', ''],
            'text color of its own' => ['text', '#333333', ''],
            'border color of its own' => ['border', '#333333', ''],
            'nothing' => ['text', null, ''],
        ];
    }

    /**
     * Colors and what they resolve to.
     *
     * @return array<string, array{string|null, string}>
     */
    public static function colors(): array
    {
        return [
            'theme color' => ['surface', '#fafafa'],
            'hex color' => ['#4f46e5', '#4f46e5'],
            'color name' => ['red', 'red'],
            'color function' => ['rgb(0, 0, 0, 0.5)', 'rgb(0, 0, 0, 0.5)'],
            'image address' => ['https://example.com/hero.png', 'https://example.com/hero.png'],
            'setting that is not a color' => ['buttons', 'buttons'],
            'nothing' => [null, ''],
        ];
    }

    /**
     * Pairs of colors and their contrast.
     *
     * @return array<string, array{string, string, float}>
     */
    public static function contrasts(): array
    {
        return [
            'black and white' => ['#000000', '#ffffff', 21],
            'same color' => ['#4f46e5', 'rgb(79, 70, 229)', 1],
            'grey and white' => ['#777777', '#fff', 4.48],
            'transparent' => ['transparent', '#ffffff', 21],
        ];
    }

    /**
     * Font families, their Outlook font and whether it's another.
     *
     * @return array<string, array{string, string, bool}>
     */
    public static function fonts(): array
    {
        return [
            'windows font' => ['Georgia, Times', 'Georgia', false],
            'lower case' => ['georgia', 'Georgia', false],
            'quoted' => ["'Segoe UI', Arial", 'Segoe UI', false],
            'web font with a windows font after it' => ['Roboto, Verdana', 'Verdana', true],
            'web font with a serif after it' => ['Merriweather, serif', 'Times New Roman', true],
            'web font only' => ['Roboto', 'Arial', true],
        ];
    }

    /**
     * Colors and their hex value.
     *
     * @return array<string, array{string, string}>
     */
    public static function hexColors(): array
    {
        return [
            'hex' => ['#4f46e5', '#4f46e5'],
            'short hex' => ['#fA0', '#ffAA00'],
            'color name' => ['red', 'red'],
            'rgb' => ['rgb(79, 70, 229)', '#4f46e5'],
            'rgb with spaces and opacity' => ['rgb(79 70 229 / 50%)', '#4f46e5'],
            'rgba' => ['rgba(255, 300, 0, 0.5)', '#ffff00'],
            'hsl' => ['hsl(210, 50%, 40%)', '#336699'],
            'hsl with degrees' => ['hsl(0deg 100% 50%)', '#ff0000'],
            'grey hsl' => ['hsl(120, 0%, 100%)', '#ffffff'],
        ];
    }

    /**
     * Colors, their background, dark mode and the readable one.
     *
     * @return array<string, array{non-empty-list<string>, string, bool, string}>
     */
    public static function readableColors(): array
    {
        return [
            'readable' => [['primary', 'text'], 'surface', false, 'primary'],
            'too pale' => [['muted', '#fde68a', 'text'], 'surface', false, 'text'],
            'nothing readable' => [['muted', '#fde68a'], 'surface', false, 'muted'],
            'too dark in dark mode' => [['muted', 'text'], 'surface', true, 'text'],
            'without a dark version' => [['#ffffff', 'text'], 'surface', true, 'text'],
        ];
    }

    /**
     * Dark classes and their styles.
     *
     * @return array<string, array{string, array<string, string>}>
     */
    public static function styles(): array
    {
        return [
            'background' => ['dark-bg-surface', ['background-color' => '#1e1e1e', 'color' => '#f2f2f2', 'color-scheme' => 'dark']],
            'background with a text color' => ['dark-bg-primary', ['background-color' => '#ffffff', 'color' => '#000000', 'color-scheme' => 'dark']],
            'text over background' => ['dark-bg-surface dark-text-primary-text', ['background-color' => '#1e1e1e', 'color' => '#000000', 'color-scheme' => 'dark']],
            'border' => ['dark-border-border', ['border-color' => '#404040']],
            'background of its own' => ['dark-keep', ['color' => '#000000', 'color-scheme' => 'light']],
            'nothing' => [' ', []],
        ];
    }
}
