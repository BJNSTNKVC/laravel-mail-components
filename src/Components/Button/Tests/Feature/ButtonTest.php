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
            ->assertSee('class="button btn-primary"', false)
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
            ->assertSee(sprintf('class="button btn-%s"', $color), false)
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
