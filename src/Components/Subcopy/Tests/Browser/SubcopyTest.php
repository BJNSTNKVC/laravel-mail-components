<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Components\Subcopy\Tests\Browser;

use Bjnstnkvc\MailComponents\Tests\Browser\TestCase;
use Laravel\Dusk\Browser;
use Override;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class SubcopyTest extends TestCase
{
    /**
     * Email ending in subcopies, one with a long link.
     */
    #[Override]
    protected function mail(): string
    {
        return <<<'BLADE'
            <x-email::layout title="Welcome" font-family="Georgia">
                <x-email::content background="surface"><p>Lorem ipsum</p></x-email::content>
                <x-email::subcopy id="plain">
                    <p id="link" style="margin: 0;">https://example.com/{{ str_repeat('verify', 40) }}</p>
                </x-email::subcopy>
                <x-email::subcopy id="surface" background="surface"><p style="margin: 0;">Dolor sit amet</p></x-email::subcopy>
                <x-email::subcopy id="own" background="#fef3c7" style="font-size: 14px;"><p style="margin: 0;">Consectetur</p></x-email::subcopy>
            </x-email::layout>
            BLADE;
    }

    #[Test]
    #[DataProvider('widths')]
    public function it_fits_the_screen_and_breaks_long_links(int $width, int $expected): void
    {
        $this->browse(function (Browser $browser) use ($width, $expected): void {
            $this->scheme($this->viewport($browser, $width), 'light')->visit('/');

            $this->assertSame([$width, $expected, $expected - 32, true], $browser->script(<<<'JS'
                const link = document.getElementById('link');

                return [
                    document.documentElement.scrollWidth,
                    document.getElementById('plain').getBoundingClientRect().width,
                    link.getBoundingClientRect().width,
                    link.scrollWidth <= link.clientWidth,
                ];
                JS)[0]);
        });
    }

    #[Test]
    public function it_keeps_space_around_its_text(): void
    {
        $this->browse(function (Browser $browser): void {
            $this->scheme($this->viewport($browser, 800), 'light')->visit('/');

            $this->assertSame([[24, 24], [24, 24], true, true], $browser->script(<<<'JS'
                const box = (selector) => document.querySelector(selector).getBoundingClientRect();
                const gaps = (id) => [
                    Math.round(box(`#${id} p`).top - box(`#${id}`).top),
                    Math.round(box(`#${id}`).bottom - box(`#${id} p`).bottom),
                ];

                return [gaps('plain'), gaps('own'), box('#surface').top === box('#plain').bottom, box('#own').top === box('#surface').bottom];
                JS)[0]);
        });
    }

    #[Test]
    public function it_styles_its_text_smaller(): void
    {
        $this->browse(function (Browser $browser): void {
            $this->scheme($this->viewport($browser, 800), 'light')->visit('/');

            $this->assertSame([
                ['Georgia, sans-serif', '12px', '19.2px', 'center'],
                ['Georgia, sans-serif', '14px', '22.4px', 'center'],
            ], $browser->script(<<<'JS'
                return ['plain', 'own'].map((id) => {
                    const { fontFamily, fontSize, lineHeight, textAlign } = getComputedStyle(document.querySelector(`#${id} p`));

                    return [fontFamily, fontSize, lineHeight, textAlign.replace('-webkit-', '')];
                });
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
                return Object.fromEntries(['own', 'plain', 'surface'].map((id) => [id, [
                    getComputedStyle(document.getElementById(id)).backgroundColor,
                    getComputedStyle(document.querySelector(`#${id} p`)).color,
                ]]));
                JS)[0]);
            $this->assertSame([], $this->unreadable($browser));
        });
    }

    /**
     * Screen widths with the width of a Subcopy.
     *
     * @return array<string, array{int, int}>
     */
    public static function widths(): array
    {
        return [
            'desktop' => [800, 600],
            'width of the email' => [600, 600],
            'phone' => [375, 375],
            'small phone' => [320, 320],
        ];
    }

    /**
     * Modes with the background and text they show.
     *
     * @return array<string, array{'light'|'dark', array<string, list<string>>}>
     */
    public static function colors(): array
    {
        return [
            'light mode' => ['light', [
                'own' => ['rgb(254, 243, 199)', 'rgb(0, 0, 0)'],
                'plain' => ['rgba(0, 0, 0, 0)', 'rgb(0, 0, 0)'],
                'surface' => ['rgb(255, 255, 255)', 'rgb(0, 0, 0)'],
            ]],
            'dark mode' => ['dark', [
                'own' => ['rgb(254, 243, 199)', 'rgb(0, 0, 0)'],
                'plain' => ['rgba(0, 0, 0, 0)', 'rgb(242, 242, 242)'],
                'surface' => ['rgb(30, 30, 30)', 'rgb(242, 242, 242)'],
            ]],
        ];
    }
}
