<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Components\Footer\Tests\Browser;

use Bjnstnkvc\MailComponents\Tests\Browser\TestCase;
use Laravel\Dusk\Browser;
use Override;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class FooterTest extends TestCase
{
    /**
     * Email ending in a full footer and a plain one.
     */
    #[Override]
    protected function mail(): string
    {
        return <<<'BLADE'
            <x-email::layout title="Welcome" font-family="Georgia" :lang="request('lang')">
                <x-email::content background="surface"><p>Lorem ipsum</p></x-email::content>
                <x-email::footer
                    id="full"
                    email="john@example.com"
                    address="123 Main Street"
                    city="Rome"
                    zip="00100"
                    state="Lazio"
                    country="Italy"
                    phone="+1 555 0100"
                ><p id="slot" style="margin: 0;">Lorem ipsum</p></x-email::footer>
                <x-email::footer id="plain" />
            </x-email::layout>
            BLADE;
    }

    #[Test]
    #[DataProvider('widths')]
    public function it_fits_the_screen(int $width, int $footer): void
    {
        $this->browse(function (Browser $browser) use ($width, $footer): void {
            $this->scheme($this->viewport($browser, $width), 'light')->visit('/');

            $this->assertSame([$width, $footer, $footer, true], $browser->script(<<<'JS'
                const full = document.getElementById('full').getBoundingClientRect();

                return [
                    document.documentElement.scrollWidth,
                    Math.round(full.width),
                    Math.round(document.getElementById('plain').getBoundingClientRect().width),
                    [...document.querySelectorAll('#full a')].every((link) => {
                        const box = link.getBoundingClientRect();

                        return box.left >= full.left && box.right <= full.right;
                    }),
                ];
                JS)[0]);
        });
    }

    #[Test]
    public function it_keeps_the_same_space_between_its_parts(): void
    {
        $this->browse(function (Browser $browser): void {
            $this->scheme($this->viewport($browser, 800), 'light')->visit('/');

            $this->assertSame([[16, 16, 0, 16, 16], [16, 16], true], $browser->script(<<<'JS'
                const box = (element) => element.getBoundingClientRect();
                const gaps = (id) => {
                    const footer = box(document.getElementById(id));
                    const parts = [...document.querySelectorAll(`#${id} .content__body`)].map(box);

                    return parts.map((part, index) => Math.round(part.top - (index ? parts[index - 1].bottom : footer.top)))
                        .concat(Math.round(footer.bottom - parts.at(-1).bottom));
                };

                return [
                    gaps('full'),
                    gaps('plain'),
                    box(document.getElementById('plain')).top === box(document.getElementById('full')).bottom,
                ];
                JS)[0]);
        });
    }

    #[Test]
    public function it_centers_its_text(): void
    {
        $this->browse(function (Browser $browser): void {
            $this->scheme($this->viewport($browser, 800), 'light')->visit('/');

            $this->assertSame([400, 400, 400, 400], $browser->script(<<<'JS'
                const center = (element) => {
                    const range = document.createRange();

                    range.selectNodeContents(element);

                    const { left, right } = range.getBoundingClientRect();

                    return Math.round((left + right) / 2);
                };

                return [
                    center(document.getElementById('slot')),
                    center(document.querySelector('#full a[href^="mailto:"]')),
                    center(document.querySelectorAll('#full .content__body')[2]),
                    center(document.querySelector('#plain .content__body')),
                ];
                JS)[0]);
        });
    }

    #[Test]
    public function it_styles_its_links_like_the_text(): void
    {
        $this->browse(function (Browser $browser): void {
            $this->scheme($this->viewport($browser, 800), 'light')->visit('/');

            $this->assertSame([
                ['john@example.com', 'mailto:john@example.com', 'Georgia, sans-serif', '16px', 'none'],
                ['123 Main Street, Rome, 00100, Lazio, Italy', 'https://www.google.com/maps/search/?api=1&query=123%20Main%20Street%2C%20Rome%2C%2000100%2C%20Lazio%2C%20Italy', 'Georgia, sans-serif', '16px', 'none'],
                ['+1 555 0100', 'tel:+15550100', 'Georgia, sans-serif', '16px', 'none'],
            ], $browser->script(<<<'JS'
                return [...document.querySelectorAll('#full a')].map((link) => {
                    const style = getComputedStyle(link);

                    return [link.textContent, link.href, style.fontFamily, style.fontSize, style.textDecorationLine];
                });
                JS)[0]);
        });
    }

    #[Test]
    public function it_keeps_the_phone_left_to_right_in_right_to_left_emails(): void
    {
        $this->browse(function (Browser $browser): void {
            $this->scheme($this->viewport($browser, 800), 'light')->visit('/?lang=ar');

            $this->assertSame(['rtl', 'ltr'], $browser->script(<<<'JS'
                return [
                    getComputedStyle(document.querySelectorAll('#full .content__body')[2]).direction,
                    getComputedStyle(document.querySelector('#full a[href^="tel:"]')).direction,
                ];
                JS)[0]);
        });
    }

    /**
     * @param  'light'|'dark'  $scheme
     */
    #[Test]
    #[DataProvider('colors')]
    public function it_shows_its_text_and_links_in_the_text_color(string $scheme, string $expected): void
    {
        $this->browse(function (Browser $browser) use ($scheme, $expected): void {
            $this->scheme($this->viewport($browser, 800), $scheme)->visit('/');

            $this->assertSame(array_fill(0, 6, $expected), $browser->script(<<<'JS'
                return ['#slot', '#full a[href^="mailto:"]', '#full a[href^="https:"]', '#full span', '#full a[href^="tel:"]', '#plain .content__body']
                    .map((selector) => getComputedStyle(document.querySelector(selector)).color);
                JS)[0]);
            $this->assertSame([], $this->unreadable($browser));
        });
    }

    /**
     * Screen widths with the width of the footer.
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
