<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Components\Hero\Tests\Unit;

use Bjnstnkvc\MailComponents\Components\Hero\View\Components\Hero;
use Bjnstnkvc\MailComponents\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class HeroTest extends TestCase
{
    #[Test]
    public function it_takes_its_settings_from_the_config(): void
    {
        config(['mail_components.hero' => [
            'background' => 'surface',
            'height' => 300,
        ]]);

        $hero = Hero::resolve([]);

        $this->assertSame(['#ffffff', 'dark-bg-surface', 300], [$hero->background, $hero->dark, $hero->height]);
    }

    #[Test]
    public function it_has_defaults_without_settings_of_its_own(): void
    {
        config(['mail_components.hero' => []]);

        $hero = Hero::resolve([]);

        $this->assertSame(
            ['transparent', false, '', 400, null, null, null, null, null, ''],
            [$hero->background, $hero->heroImage, $hero->dark, $hero->height, $hero->title, $hero->subtitle, $hero->button, $hero->buttonUrl, $hero->color, $hero->darkText],
        );
    }

    #[Test]
    public function it_prefers_its_own_settings_over_the_config(): void
    {
        config(['mail_components.hero' => [
            'background' => 'surface',
            'height' => 300,
        ]]);

        $hero = Hero::resolve(['background' => 'transparent', 'height' => 200, 'title' => 'Welcome', 'subtitle' => 'Lorem ipsum', 'button' => 'Open', 'buttonUrl' => 'https://example.com']);

        $this->assertSame(
            ['transparent', 200, 'Welcome', 'Lorem ipsum', 'Open', 'https://example.com'],
            [$hero->background, $hero->height, $hero->title, $hero->subtitle, $hero->button, $hero->buttonUrl],
        );
    }

    #[Test]
    #[DataProvider('backgrounds')]
    public function it_resolves_its_background(?string $background, string $expected, bool $image, string $dark): void
    {
        $hero = Hero::resolve(['background' => $background]);

        $this->assertSame([$expected, $image, $dark], [$hero->background, $hero->heroImage, $hero->dark]);
    }

    #[Test]
    #[DataProvider('colors')]
    public function it_resolves_a_readable_text_color(string $background, ?string $expected, string $dark): void
    {
        $hero = Hero::resolve(['background' => $background]);

        $this->assertSame([$expected, $dark], [$hero->color, $hero->darkText]);
    }

    #[Test]
    public function it_keeps_the_text_color_of_the_layout_when_readable(): void
    {
        config(['mail_components.layout.color' => '#333333']);

        $this->assertSame('#333333', Hero::resolve(['background' => '#fef3c7'])->color);
        $this->assertSame('#ffffff', Hero::resolve(['background' => '#1e3a8a'])->color);
    }

    #[Test]
    public function it_has_no_dark_classes_with_dark_mode_off(): void
    {
        config(['mail_components.dark_mode' => false]);

        $hero = Hero::resolve(['background' => 'primary']);

        $this->assertSame(['', '#ffffff', ''], [$hero->dark, $hero->color, $hero->darkText]);
    }

    #[Test]
    #[DataProvider('heights')]
    public function it_resolves_its_height(?int $height, int $expected): void
    {
        $this->assertSame($expected, Hero::resolve(['height' => $height])->height);
    }

    #[Test]
    public function it_renders_the_hero_view(): void
    {
        $this->assertSame('mail-components::hero', Hero::resolve([])->render()->name());
    }

    /**
     * Backgrounds with what they resolve to.
     *
     * @return array<string, array{string|null, string, bool, string}>
     */
    public static function backgrounds(): array
    {
        return [
            'none' => [null, 'transparent', false, ''],
            'empty' => ['', 'transparent', false, ''],
            'theme color' => ['surface', '#ffffff', false, 'dark-bg-surface'],
            'color of its own' => ['#fef3c7', '#fef3c7', false, 'dark-keep'],
            'color function' => ['rgb(254, 243, 199)', 'rgb(254, 243, 199)', false, 'dark-keep'],
            'transparent' => ['transparent', 'transparent', false, ''],
            'address' => ['https://example.com/hero.png', 'https://example.com/hero.png', true, 'dark-keep'],
            'address without a scheme' => ['//example.com/hero.png', '//example.com/hero.png', true, 'dark-keep'],
            'embedded image' => ['cid:hero', 'cid:hero', true, 'dark-keep'],
            'escaped address' => ['https://example.com/hero.png?a=1&amp;b=2', 'https://example.com/hero.png?a=1&b=2', true, 'dark-keep'],
        ];
    }

    /**
     * Backgrounds with their text color and its dark class.
     *
     * @return array<string, array{string, string|null, string}>
     */
    public static function colors(): array
    {
        return [
            'transparent' => ['transparent', null, ''],
            'image' => ['https://example.com/hero.png', null, ''],
            'theme color with a text color' => ['primary', '#ffffff', 'dark-text-primary-text'],
            'theme color' => ['surface', '#000000', 'dark-text-text'],
            'light color of its own' => ['#fef3c7', '#000000', ''],
            'dark color of its own' => ['#1e3a8a', '#ffffff', ''],
        ];
    }

    /**
     * Heights given with the one used.
     *
     * @return array<string, array{int|null, int}>
     */
    public static function heights(): array
    {
        return [
            'none' => [null, 400],
            'custom' => [250, 250],
            'zero' => [0, 0],
        ];
    }
}
