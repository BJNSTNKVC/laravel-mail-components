<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Components\Button\Tests\Unit;

use Bjnstnkvc\MailComponents\Components\Button\View\Components\Button;
use Bjnstnkvc\MailComponents\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class ButtonTest extends TestCase
{
    #[Test]
    public function it_takes_its_settings_from_the_config(): void
    {
        config([
            'mail_components.button' => ['width' => 120, 'height' => 50, 'color' => 'red'],
            'mail_components.theme.radius' => 8,
        ]);

        $button = Button::resolve(['url' => 'https://example.com']);

        $this->assertSame([120, 50, 'red', 8], [$button->width, $button->height, $button->color, $button->radius]);
    }

    #[Test]
    public function it_has_defaults_without_settings_of_its_own(): void
    {
        config(['mail_components.button' => []]);

        $button = Button::resolve(['url' => 'https://example.com']);

        $this->assertSame([200, 40, 'primary', 24], [$button->width, $button->height, $button->color, $button->radius]);
    }

    #[Test]
    public function it_prefers_its_own_settings_over_the_config(): void
    {
        config(['mail_components.button' => ['width' => 120, 'height' => 50, 'color' => 'red']]);

        $button = Button::resolve(['url' => 'https://example.com', 'width' => 300, 'height' => 60, 'color' => 'blue', 'radius' => 0]);

        $this->assertSame([300, 60, 'blue', 0], [$button->width, $button->height, $button->color, $button->radius]);
    }

    #[Test]
    public function it_takes_its_size_from_the_config_when_it_has_none(): void
    {
        $button = Button::resolve(['url' => 'https://example.com', 'width' => '', 'height' => null]);

        $this->assertSame([200, 40], [$button->width, $button->height]);
    }

    #[Test]
    #[DataProvider('colors')]
    public function it_resolves_its_colors(?string $color, string $text, string $background, string $border): void
    {
        $button = Button::resolve(['url' => 'https://example.com', 'color' => $color]);

        $this->assertSame([$text, $background, $border], [$button->text, $button->background, $button->border]);
    }

    #[Test]
    #[DataProvider('textColors')]
    public function it_resolves_its_text_color(?string $textColor, string $expected, string $darkText): void
    {
        $button = Button::resolve(['url' => 'https://example.com', 'textColor' => $textColor]);

        $this->assertSame([$expected, $darkText], [$button->text, $button->darkText]);
    }

    #[Test]
    #[DataProvider('darkColors')]
    public function it_has_dark_classes_for_colors_with_a_dark_version(string $color, string $dark, string $darkText): void
    {
        $button = Button::resolve(['url' => 'https://example.com', 'color' => $color]);

        $this->assertSame([$dark, $darkText], [$button->dark, $button->darkText]);
    }

    #[Test]
    public function it_has_no_dark_classes_with_dark_mode_off(): void
    {
        config(['mail_components.dark_mode' => false]);

        $button = Button::resolve(['url' => 'https://example.com']);

        $this->assertSame(['', ''], [$button->dark, $button->darkText]);
    }

    #[Test]
    #[DataProvider('arcs')]
    public function it_measures_its_corners_for_classic_outlook(int $width, int $height, int $radius, int $expected): void
    {
        $this->assertSame($expected, Button::resolve(['url' => 'https://example.com', 'width' => $width, 'height' => $height, 'radius' => $radius])->arc);
    }

    /**
     * Colors with their text, background and border.
     *
     * @return array<string, array{string|null, string, string, string}>
     */
    public static function colors(): array
    {
        return [
            'none' => [null, '#ffffff', '#000000', '#000000'],
            'empty' => ['', '#ffffff', '#000000', '#000000'],
            'named' => ['yellow', '#000000', '#ffdb58', '#ffdb58'],
            'outlined' => ['blue-t', '#0f7bb9', '#ffffff', '#0f7bb9'],
            'outlined in a pale color' => ['yellow-t', '#000000', '#ffffff', '#ffdb58'],
            'color of its own' => ['rgb(253, 230, 138)', '#000000', 'rgb(253, 230, 138)', 'rgb(253, 230, 138)'],
            'outlined color of its own' => ['#be185d-t', '#be185d', '#ffffff', '#be185d'],
            'unknown' => ['unknown', '#ffffff', '#000000', '#000000'],
        ];
    }

    /**
     * Text colors with the color and dark class they give.
     *
     * @return array<string, array{string|null, string, string}>
     */
    public static function textColors(): array
    {
        return [
            'none' => [null, '#ffffff', 'dark-text-primary-text'],
            'empty' => ['', '#ffffff', 'dark-text-primary-text'],
            'theme color' => ['muted', '#eae9e9', 'dark-text-muted'],
            'color of its own' => ['#fde68a', '#fde68a', 'dark-text-primary-text'],
        ];
    }

    /**
     * Colors with the dark classes they give.
     *
     * @return array<string, array{string, string, string}>
     */
    public static function darkColors(): array
    {
        return [
            'primary' => ['primary', 'dark-bg-primary dark-border-primary', 'dark-text-primary-text'],
            'outlined primary' => ['primary-t', 'dark-bg-surface dark-border-primary', 'dark-text-primary'],
            'named' => ['black', 'dark-bg-buttons-black-background dark-border-buttons-black-background', 'dark-text-buttons-black-text'],
            'without a dark version' => ['blue', '', ''],
            'color of its own' => ['#be185d', '', ''],
        ];
    }

    /**
     * Sizes and radii with the percentage Outlook rounds by.
     *
     * @return array<string, array{int, int, int, int}>
     */
    public static function arcs(): array
    {
        return [
            'wide' => [200, 40, 8, 17],
            'tall' => [40, 200, 8, 17],
            'squared' => [200, 40, 0, 0],
            'round' => [200, 40, 24, 50],
            'rounder than its size' => [200, 40, 100, 50],
        ];
    }
}
