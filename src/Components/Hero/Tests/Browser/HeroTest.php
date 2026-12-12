<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Components\Hero\Tests\Browser;

use Bjnstnkvc\MailComponents\Tests\Browser\TestCase;
use Laravel\Dusk\Browser;
use Override;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class HeroTest extends TestCase
{
    /**
     * Email with heroes on no, theme, own and image backgrounds.
     */
    #[Override]
    protected function mail(): string
    {
        return <<<'BLADE'
            <x-email::layout title="Welcome" font-family="Georgia">
                <x-email::hero id="plain" title="Welcome" subtitle="Lorem ipsum dolor sit amet." button="Open" button-url="https://example.com" />
                <x-email::hero id="primary" background="primary" height="200" title="Hello John Doe" subtitle="Lorem ipsum" />
                <x-email::hero id="own" background="#1e3a8a" height="200" title="Lorem ipsum" />
                <x-email::hero id="image" background="data:image/gif;base64,R0lGODlhAQABAAAAACw=" height="300" title="Welcome" />
            </x-email::layout>
            BLADE;
    }

    /**
     * @param  array<string, list<int>>  $expected
     */
    #[Test]
    #[DataProvider('widths')]
    public function it_fits_the_screen_and_widens_its_text_on_phones(int $width, array $expected): void
    {
        $this->browse(function (Browser $browser) use ($width, $expected): void {
            $this->scheme($this->viewport($browser, $width), 'light')->visit('/');

            $this->assertSame([$width, $expected], $browser->script(<<<'JS'
                const hero = (id) => {
                    const box = document.getElementById(id).getBoundingClientRect();
                    const container = document.querySelector(`#${id} .hero__container`).getBoundingClientRect();

                    return [Math.round(box.width), Math.round(box.height), Math.round(container.width)];
                };

                return [document.documentElement.scrollWidth, Object.fromEntries(['image', 'own', 'plain', 'primary'].map((id) => [id, hero(id)]))];
                JS)[0]);
        });
    }

    #[Test]
    #[DataProvider('phones')]
    public function it_centers_its_text_in_its_height(int $width): void
    {
        $this->browse(function (Browser $browser) use ($width): void {
            $this->scheme($this->viewport($browser, $width), 'light')->visit('/');

            $this->assertSame([true, true, true, true], $browser->script(<<<'JS'
                return ['image', 'own', 'plain', 'primary'].map((id) => {
                    const box = document.getElementById(id).getBoundingClientRect();
                    const container = document.querySelector(`#${id} .hero__container`).getBoundingClientRect();

                    return Math.abs((container.top - box.top) - (box.bottom - container.bottom)) <= 1
                        && Math.abs((container.left - box.left) - (box.right - container.right)) <= 1;
                });
                JS)[0]);
        });
    }

    #[Test]
    public function it_keeps_space_around_and_between_its_text(): void
    {
        $this->browse(function (Browser $browser): void {
            $this->scheme($this->viewport($browser, 800), 'light')->visit('/');

            $this->assertSame([16, 16, 16, 16, 16], $browser->script(<<<'JS'
                const box = (selector) => document.querySelector(`#plain ${selector}`).getBoundingClientRect();
                const container = document.querySelector('#plain .hero__container');

                return [
                    Math.round(container.previousElementSibling.getBoundingClientRect().height),
                    Math.round(box('p').top - box('h1').bottom),
                    Math.round(box('.hero__button table').top - box('p').bottom),
                    Math.round(container.nextElementSibling.getBoundingClientRect().height),
                    Math.round(box('h1').left - box('.hero__container').left),
                ];
                JS)[0]);
        });
    }

    #[Test]
    public function it_styles_its_text(): void
    {
        $this->browse(function (Browser $browser): void {
            $this->scheme($this->viewport($browser, 800), 'light')->visit('/');

            $this->assertSame([
                ['Georgia, sans-serif', '32px', '700', '40px', 'center'],
                ['Georgia, sans-serif', '16px', '400', '25.6px', 'center'],
            ], $browser->script(<<<'JS'
                return ['#plain h1', '#plain p'].map((selector) => {
                    const { fontFamily, fontSize, fontWeight, lineHeight, textAlign } = getComputedStyle(document.querySelector(selector));

                    return [fontFamily, fontSize, fontWeight, lineHeight, textAlign.replace('-webkit-', '')];
                });
                JS)[0]);
        });
    }

    #[Test]
    public function it_covers_its_background_with_the_image(): void
    {
        $this->browse(function (Browser $browser): void {
            $this->scheme($this->viewport($browser, 800), 'light')->visit('/');

            $this->assertSame(['url("data:image/gif;base64,R0lGODlhAQABAAAAACw=")', 'cover', '50% 50%', 'no-repeat'], $browser->script(<<<'JS'
                const { backgroundImage, backgroundSize, backgroundPosition, backgroundRepeat } = getComputedStyle(document.getElementById('image'));

                return [backgroundImage, backgroundSize, backgroundPosition, backgroundRepeat];
                JS)[0]);
        });
    }

    /**
     * @param  'light'|'dark'  $scheme
     * @param  array<string, list<string>>  $expected
     */
    #[Test]
    #[DataProvider('colors')]
    public function it_shows_its_background_with_readable_text(string $scheme, array $expected): void
    {
        $this->browse(function (Browser $browser) use ($scheme, $expected): void {
            $this->scheme($this->viewport($browser, 800), $scheme)->visit('/');

            $this->assertSame($expected, $browser->script(<<<'JS'
                return Object.fromEntries(['image', 'own', 'plain', 'primary'].map((id) => [id, [
                    getComputedStyle(document.getElementById(id)).backgroundColor,
                    getComputedStyle(document.querySelector(`#${id} h1`)).color,
                ]]));
                JS)[0]);
            $this->assertSame([], $this->unreadable($browser));
        });
    }

    /**
     * Screen widths with the width, height and text width of each hero.
     *
     * @return array<string, array{int, array<string, list<int>>}>
     */
    public static function widths(): array
    {
        return [
            'desktop' => [800, ['image' => [600, 300, 450], 'own' => [600, 200, 450], 'plain' => [600, 400, 450], 'primary' => [600, 200, 450]]],
            'width of the email' => [600, ['image' => [600, 300, 450], 'own' => [600, 200, 450], 'plain' => [600, 400, 450], 'primary' => [600, 200, 450]]],
            'phone' => [375, ['image' => [375, 300, 375], 'own' => [375, 200, 375], 'plain' => [375, 400, 375], 'primary' => [375, 200, 375]]],
            'small phone' => [320, ['image' => [320, 300, 320], 'own' => [320, 200, 320], 'plain' => [320, 400, 320], 'primary' => [320, 200, 320]]],
        ];
    }

    /**
     * Screen widths of a desktop and a phone.
     *
     * @return array<string, array{int}>
     */
    public static function phones(): array
    {
        return [
            'desktop' => [800],
            'phone' => [375],
        ];
    }

    /**
     * Modes with the background and heading color of each hero.
     *
     * @return array<string, array{'light'|'dark', array<string, list<string>>}>
     */
    public static function colors(): array
    {
        return [
            'light mode' => ['light', [
                'image' => ['rgba(0, 0, 0, 0)', 'rgb(0, 0, 0)'],
                'own' => ['rgb(30, 58, 138)', 'rgb(255, 255, 255)'],
                'plain' => ['rgba(0, 0, 0, 0)', 'rgb(0, 0, 0)'],
                'primary' => ['rgb(0, 0, 0)', 'rgb(255, 255, 255)'],
            ]],
            'dark mode' => ['dark', [
                'image' => ['rgb(242, 242, 242)', 'rgb(0, 0, 0)'],
                'own' => ['rgb(30, 58, 138)', 'rgb(255, 255, 255)'],
                'plain' => ['rgba(0, 0, 0, 0)', 'rgb(242, 242, 242)'],
                'primary' => ['rgb(255, 255, 255)', 'rgb(0, 0, 0)'],
            ]],
        ];
    }
}
