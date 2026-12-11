<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Components\Layout\Tests\Unit;

use Bjnstnkvc\MailComponents\Components\Layout\View\Components\Layout;
use Bjnstnkvc\MailComponents\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class LayoutTest extends TestCase
{
    #[Test]
    #[DataProvider('backgrounds')]
    public function it_resolves_its_background(?string $background, string $expected, string $dark): void
    {
        $layout = new Layout(background: $background);

        $this->assertSame([$expected, $dark], [$layout->background, $layout->dark]);
    }

    #[Test]
    public function it_takes_its_colors_from_the_config(): void
    {
        config(['mail_components.layout' => ['background' => 'surface', 'color' => '#333333']]);

        $layout = new Layout;

        $this->assertSame(['#ffffff', '#333333'], [$layout->background, $layout->color]);
    }

    #[Test]
    public function it_follows_the_theme_without_settings_of_its_own(): void
    {
        config(['mail_components.layout' => []]);

        $layout = new Layout;

        $this->assertSame(['#f2f2f2', '#000000', null], [$layout->background, $layout->color, $layout->font]);
    }

    #[Test]
    public function it_has_no_dark_classes_with_dark_mode_off(): void
    {
        config(['mail_components.dark_mode' => false]);

        $layout = new Layout;

        $this->assertSame(['', ''], [$layout->dark, $layout->darkText]);
    }

    #[Test]
    #[DataProvider('colors')]
    public function it_resolves_its_text_color(?string $color, string $expected, string $dark): void
    {
        $layout = new Layout(color: $color);

        $this->assertSame([$expected, $dark], [$layout->color, $layout->darkText]);
    }

    #[Test]
    public function it_is_titled_after_the_app(): void
    {
        config(['app.name' => 'Example']);

        $this->assertSame('Example', (new Layout)->title);
        $this->assertSame('Welcome', (new Layout(title: 'Welcome'))->title);
    }

    #[Test]
    public function it_has_no_preview_text_by_default(): void
    {
        $this->assertNull((new Layout)->preview);
        $this->assertSame('Lorem ipsum', (new Layout(preview: 'Lorem ipsum'))->preview);
    }

    #[Test]
    #[DataProvider('fonts')]
    public function it_prefers_its_own_font_over_the_config(?string $font, string $expected): void
    {
        config(['mail_components.layout.font_link' => 'https://example.com/config.css']);

        $this->assertSame($expected, (new Layout(font: $font))->font);
    }

    #[Test]
    public function it_prefers_its_own_font_family_over_the_theme(): void
    {
        config(['mail_components.theme.font' => 'Georgia']);

        $this->assertSame('Georgia', (new Layout)->fontFamily);
        $this->assertSame('Verdana', (new Layout(fontFamily: 'Verdana'))->fontFamily);
    }

    #[Test]
    public function it_takes_its_language_from_the_app(): void
    {
        app()->setLocale('pt_BR');

        $this->assertSame('pt-BR', (new Layout)->lang);
        $this->assertSame('es', (new Layout(lang: 'es'))->lang);
    }

    #[Test]
    #[DataProvider('directions')]
    public function it_takes_its_direction_from_the_language(string $lang, ?string $dir, string $expected): void
    {
        $this->assertSame($expected, (new Layout(lang: $lang, dir: $dir))->dir);
    }

    /**
     * Backgrounds with the color and dark class they give.
     *
     * @return array<string, array{string|null, string, string}>
     */
    public static function backgrounds(): array
    {
        return [
            'none' => [null, '#f2f2f2', 'dark-bg-background'],
            'theme color' => ['surface', '#ffffff', 'dark-bg-surface'],
            'color of its own' => ['#fef3c7', '#fef3c7', 'dark-keep'],
            'transparent' => ['transparent', 'transparent', ''],
        ];
    }

    /**
     * Text colors with the color and dark class they give.
     *
     * @return array<string, array{string|null, string, string}>
     */
    public static function colors(): array
    {
        return [
            'none' => [null, '#000000', 'dark-text-text'],
            'theme color' => ['primary', '#000000', 'dark-text-primary'],
            'color of its own' => ['#333333', '#333333', 'dark-text-text'],
        ];
    }

    /**
     * Fonts given and the one used.
     *
     * @return array<string, array{string|null, string}>
     */
    public static function fonts(): array
    {
        return [
            'none' => [null, 'https://example.com/config.css'],
            'address' => ['https://example.com/font.css', 'https://example.com/font.css'],
            'turned off' => ['', ''],
        ];
    }

    /**
     * Languages with a direction given and the one used.
     *
     * @return array<string, array{string, string|null, string}>
     */
    public static function directions(): array
    {
        return [
            'left to right' => ['es', null, 'ltr'],
            'right to left' => ['ar', null, 'rtl'],
            'given' => ['ar', 'ltr', 'ltr'],
        ];
    }
}
