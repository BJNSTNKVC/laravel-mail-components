<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Components\Button\Tests\Feature;

use Bjnstnkvc\MailComponents\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class ButtonTest extends TestCase
{
    #[Test]
    public function it_renders_a_button(): void
    {
        $this->blade('<x-email::button url="https://example.com">Open</x-email::button>')
            ->assertSee('href="https://example.com"', false)
            ->assertSee('class="button btn-primary dark-text-primary-text"', false)
            ->assertSee('width: 200px; height: 40px; background-color: #000000;', false)
            ->assertSee('color: #ffffff; text-decoration: none;', false)
            ->assertSee('Open');
    }

    #[Test]
    public function it_renders_the_title_without_a_slot(): void
    {
        $this->blade('<x-email::button url="https://example.com" title="Open" />')->assertSee('Open');
    }

    #[Test]
    public function it_renders_a_custom_size(): void
    {
        $this->blade('<x-email::button url="https://example.com" width="120" height="50" />')
            ->assertSee('width="120"', false)
            ->assertSee('height="50"', false)
            ->assertSee('width: 120px; height: 50px;', false)
            ->assertSee('padding: 13px 10px;', false);
    }

    #[Test]
    #[DataProvider('colors')]
    public function it_renders_a_custom_color(string $color, string $text, string $background, string $border): void
    {
        $this->blade('<x-email::button url="https://example.com" :color="$color" />', ['color' => $color])
            ->assertSee(sprintf('class="button btn-%s', $color), false)
            ->assertSee(sprintf('bgcolor="%s"', $background), false)
            ->assertSee(sprintf('background-color: %s; border: 2px solid %s;', $background, $border), false)
            ->assertSee(sprintf('color: %s; text-decoration: none;', $text), false);
    }

    #[Test]
    public function it_renders_a_color_of_its_own(): void
    {
        $this->blade('<x-email::button url="https://example.com" color="#4f46e5" />')
            ->assertSee('class="button"', false)
            ->assertSee('background-color: #4f46e5; border: 2px solid #4f46e5;', false)
            ->assertSee('color: #ffffff; text-decoration: none;', false);
    }

    #[Test]
    public function it_follows_the_theme(): void
    {
        config([
            'mail_components.theme.primary' => '#4f46e5',
            'mail_components.theme.primary_text' => '#eef2ff',
            'mail_components.theme.radius' => 8,
        ]);

        $this->blade('<x-email::button url="https://example.com" />')
            ->assertSee('background-color: #4f46e5; border: 2px solid #4f46e5; border-radius: 8px;', false)
            ->assertSee('color: #eef2ff; text-decoration: none;', false);
    }

    #[Test]
    public function it_renders_a_color_added_to_the_theme(): void
    {
        config([
            'mail_components.theme.surface' => '#fafafa',
            'mail_components.theme.buttons.accent' => ['background' => '#be185d'],
        ]);

        $this->blade('<x-email::button url="https://example.com" color="accent" />')
            ->assertSee('background-color: #be185d;', false)
            ->assertSee('color: #ffffff; text-decoration: none;', false);

        $this->blade('<x-email::button url="https://example.com" color="accent-t" />')
            ->assertSee('background-color: #fafafa; border: 2px solid #be185d;', false)
            ->assertSee('color: #be185d; text-decoration: none;', false);
    }

    #[Test]
    #[DataProvider('textColors')]
    public function it_renders_a_custom_text_color(string $color, string $expected): void
    {
        $this->blade('<x-email::button url="https://example.com" :text-color="$color" />', ['color' => $color])
            ->assertSee(sprintf('color: %s; text-decoration: none;', $expected), false);
    }

    #[Test]
    #[DataProvider('darkButtons')]
    public function it_turns_dark_with_readable_text(string $attributes, string $cell, string $link): void
    {
        config([
            'mail_components.theme.dark.buttons.brown' => ['background' => '#d4b04a'],
            'mail_components.theme.buttons.accent' => ['background' => 'primary', 'text' => '#fde68a'],
            'mail_components.theme.buttons.quiet' => ['background' => 'muted', 'text' => '#333333'],
        ]);

        $this->blade('<x-email::button url="https://example.com" '.$attributes.' />')
            ->assertSee(sprintf('class="%s"', $cell), false)
            ->assertSee(sprintf('class="%s"', $link), false);
    }

    #[Test]
    #[DataProvider('unchangedButtons')]
    public function it_keeps_every_color_without_a_dark_version(string $attributes): void
    {
        $this->blade('<x-email::button url="https://example.com" '.$attributes.' />')->assertDontSee('dark-', false);
    }

    #[Test]
    #[DataProvider('radii')]
    public function it_renders_a_custom_radius(int|string $radius, string $expected): void
    {
        $this->blade('<x-email::button url="https://example.com" :radius="$radius" />', ['radius' => $radius])
            ->assertSee(sprintf('border-radius: %s;', $expected), false);
    }

    #[Test]
    public function it_renders_the_attributes_on_the_link(): void
    {
        $this->blade('<x-email::button url="https://example.com" id="open" style="letter-spacing: 1px" />')
            ->assertSeeInOrder(['<a', 'text-decoration: none; letter-spacing: 1px;"', 'id="open"', 'href="https://example.com"'], false);
    }

    /**
     * Colors with their text, background and border.
     *
     * @return array<string, array{string, string, string, string}>
     */
    public static function colors(): array
    {
        return [
            'filled' => ['red', '#ffffff', '#d62d30', '#d62d30'],
            'outlined' => ['red-t', '#d62d30', '#ffffff', '#d62d30'],
            'disabled' => ['disabled', '#736f6e', '#eae9e9', '#eae9e9'],
            'outlined primary' => ['primary-t', '#000000', '#ffffff', '#000000'],
            'unknown' => ['unknown', '#ffffff', '#000000', '#000000'],
        ];
    }

    /**
     * Text colors and what they render as.
     *
     * @return array<string, array{string, string}>
     */
    public static function textColors(): array
    {
        return [
            'color' => ['#fde68a', '#fde68a'],
            'theme color' => ['muted', '#eae9e9'],
        ];
    }

    /**
     * Buttons with the dark classes of their cell and link.
     *
     * @return array<string, array{string, string, string}>
     */
    public static function darkButtons(): array
    {
        return [
            'primary' => ['', 'dark-bg-primary dark-border-primary', 'button btn-primary dark-text-primary-text'],
            'outlined primary' => ['color="primary-t"', 'dark-bg-surface dark-border-primary', 'button btn-primary-t dark-text-primary'],
            'named' => ['color="brown"', 'dark-bg-buttons-brown-background dark-border-buttons-brown-background', 'button btn-brown dark-text-buttons-brown-text'],
            'outlined named' => ['color="brown-t"', 'dark-bg-surface dark-border-buttons-brown-background', 'button btn-brown-t dark-text-buttons-brown-background'],
            'named after a theme color' => ['color="accent"', 'dark-bg-primary dark-border-primary', 'button btn-accent dark-text-primary-text'],
            'named after a theme color without a text color' => ['color="quiet"', 'dark-bg-muted dark-border-muted', 'button btn-quiet dark-text-text'],
            'theme text color' => ['text-color="muted"', 'dark-bg-primary dark-border-primary', 'button btn-primary dark-text-muted'],
            'text color of its own' => ['text-color="#fde68a"', 'dark-bg-primary dark-border-primary', 'button btn-primary dark-text-primary-text'],
        ];
    }

    /**
     * Buttons that look the same in dark mode.
     *
     * @return array<string, array{string}>
     */
    public static function unchangedButtons(): array
    {
        return [
            'named' => ['color="blue"'],
            'outlined named' => ['color="blue-t"'],
            'color of its own' => ['color="#be185d"'],
            'theme text color' => ['color="#be185d" text-color="primary_text"'],
        ];
    }

    /**
     * Corner radii and what they render as.
     *
     * @return array<string, array{int|string, string}>
     */
    public static function radii(): array
    {
        return [
            'number' => [8, '8px'],
            'text' => ['8', '8px'],
            'squared' => [0, '0px'],
            'squared text' => ['0', '0px'],
        ];
    }
}
