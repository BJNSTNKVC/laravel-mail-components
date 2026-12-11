<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Components\Header\Tests\Browser;

use Bjnstnkvc\MailComponents\Tests\Browser\TestCase;
use Laravel\Dusk\Browser;
use Override;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class HeaderTest extends TestCase
{
    /**
     * Email with a header of each kind, above some content.
     */
    #[Override]
    protected function mail(): string
    {
        return <<<'BLADE'
            @php($logo = 'data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22400%22 height=%22100%22%3E%3C/svg%3E')

            <x-email::layout title="Welcome" font-family="Georgia">
                <x-email::header id="name" app-url="https://example.com" />
                <x-email::header id="logo" :logo="$logo" width="120" height="30" />
                <x-email::header id="wide" :logo="$logo" width="560" height="140" />
                <x-email::header id="slot"><p id="text" style="margin: 0;">Lorem ipsum</p></x-email::header>
                <x-email::header id="hidden" show-logo="false"><p id="alone" style="margin: 0;">Lorem ipsum</p></x-email::header>
                <x-email::content background="surface"><p>Lorem ipsum</p></x-email::content>
            </x-email::layout>
            BLADE;
    }

    /**
     * @param  array<string, list<int>>  $expected
     */
    #[Test]
    #[DataProvider('widths')]
    public function it_fits_the_screen_with_space_around_the_logo(int $width, array $expected): void
    {
        $this->browse(function (Browser $browser) use ($width, $expected): void {
            $this->scheme($this->viewport($browser, $width), 'light')->visit('/');

            $this->assertSame([$width, $expected], $browser->script(<<<'JS'
                const box = (selector) => document.querySelector(selector).getBoundingClientRect();
                const space = (id, selector) => [
                    Math.round(box(`#${id}`).width),
                    Math.round(box(selector).width),
                    Math.round(box(selector).height),
                    Math.round(box(selector).top - box(`#${id}`).top),
                    Math.round(box(`#${id}`).bottom - box(selector).bottom),
                ];

                return [
                    document.documentElement.scrollWidth,
                    {
                        logo: space('logo', '#logo img'),
                        wide: space('wide', '#wide img'),
                    },
                ];
                JS)[0]);
        });
    }

    #[Test]
    public function it_keeps_the_same_space_around_each_part(): void
    {
        $this->browse(function (Browser $browser): void {
            $this->scheme($this->viewport($browser, 800), 'light')->visit('/');

            $this->assertSame([[16, 48, 16], [16, 42, 16], [16, 48, 16, 42, 16], true], $browser->script(<<<'JS'
                const box = (element) => element.getBoundingClientRect();
                const cells = (id) => {
                    const header = box(document.getElementById(id));
                    const parts = [...document.querySelectorAll(`#${id} .content__body`)].map(box);

                    return parts.flatMap((part, index) => [
                        Math.round(part.top - (index ? parts[index - 1].bottom : header.top)),
                        Math.round(part.height),
                    ]).concat(Math.round(header.bottom - parts.at(-1).bottom));
                };

                return [
                    cells('name'),
                    cells('hidden'),
                    cells('slot'),
                    box(document.getElementById('hidden')).top === box(document.getElementById('slot')).bottom,
                ];
                JS)[0]);
        });
    }

    #[Test]
    public function it_centers_the_logo_and_app_name(): void
    {
        $this->browse(function (Browser $browser): void {
            $this->scheme($this->viewport($browser, 800), 'light')->visit('/');

            $this->assertSame([400, 400, 400, 400], $browser->script(<<<'JS'
                return ['#name a', '#logo img', '#wide img', '#text'].map((selector) => {
                    const { left, right } = document.querySelector(selector).getBoundingClientRect();

                    return Math.round((left + right) / 2);
                });
                JS)[0]);
        });
    }

    #[Test]
    public function it_styles_the_app_name(): void
    {
        $this->browse(function (Browser $browser): void {
            $this->scheme($this->viewport($browser, 800), 'light')->visit('/');

            $this->assertSame(['Laravel', 'https://example.com/', 'Georgia, sans-serif', '20px', '700', 'none'], $browser->script(<<<'JS'
                const link = document.querySelector('#name a');
                const style = getComputedStyle(link);

                return [link.textContent.trim(), link.href, style.fontFamily, style.fontSize, style.fontWeight, style.textDecorationLine];
                JS)[0]);
        });
    }

    /**
     * @param  'light'|'dark'  $scheme
     */
    #[Test]
    #[DataProvider('colors')]
    public function it_shows_the_app_name_in_the_text_color(string $scheme, string $expected): void
    {
        $this->browse(function (Browser $browser) use ($scheme, $expected): void {
            $this->scheme($this->viewport($browser, 800), $scheme)->visit('/');

            $this->assertSame([$expected, $expected], $browser->script(<<<'JS'
                return ['#name a', '#text'].map((selector) => getComputedStyle(document.querySelector(selector)).color);
                JS)[0]);
            $this->assertSame([], $this->unreadable($browser));
        });
    }

    /**
     * Screen widths with the header width, logo size and space around it.
     *
     * @return array<string, array{int, array<string, list<int>>}>
     */
    public static function widths(): array
    {
        return [
            'desktop' => [800, ['logo' => [600, 120, 30, 24, 24], 'wide' => [600, 560, 140, 24, 24]]],
            'width of the email' => [600, ['logo' => [600, 120, 30, 24, 24], 'wide' => [600, 560, 140, 24, 24]]],
            'phone' => [375, ['logo' => [375, 120, 30, 24, 24], 'wide' => [375, 343, 86, 24, 24]]],
            'small phone' => [320, ['logo' => [320, 120, 30, 24, 24], 'wide' => [320, 288, 72, 24, 24]]],
        ];
    }

    /**
     * Modes with the color of the text.
     *
     * @return array<string, array{'light'|'dark', string}>
     */
    public static function colors(): array
    {
        return [
            'light mode' => ['light', 'rgb(0, 0, 0)'],
            'dark mode' => ['dark', 'rgb(242, 242, 242)'],
        ];
    }
}
