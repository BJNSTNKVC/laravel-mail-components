<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Components\Content\Tests\Browser;

use Bjnstnkvc\MailComponents\Tests\Browser\TestCase;
use Laravel\Dusk\Browser;
use Override;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class ContentTest extends TestCase
{
    /**
     * Email with sections of content and a long link.
     */
    #[Override]
    protected function mail(): string
    {
        return <<<'BLADE'
            <x-email::layout title="Welcome" font-family="Georgia">
                <x-email::content id="plain"><p>Lorem ipsum</p></x-email::content>
                <x-email::content id="surface" background="surface">
                    <h1 style="margin: 0;">Hello John Doe</h1>
                    <p id="link" style="margin: 0;">https://example.com/{{ str_repeat('verify', 40) }}</p>
                    <x-email::content id="nested"><p>Dolor sit amet</p></x-email::content>
                </x-email::content>
                <x-email::content id="own" background="#fef3c7" style="font-size: 14px;"><p>Consectetur</p></x-email::content>
            </x-email::layout>
            BLADE;
    }

    #[Test]
    #[DataProvider('widths')]
    public function it_fits_the_screen_with_space_around_its_content(int $width, int $expected): void
    {
        $this->browse(function (Browser $browser) use ($width, $expected): void {
            $this->scheme($this->viewport($browser, $width), 'light')->visit('/');

            $this->assertSame([$width, $expected, $expected - 32, 8, $expected - 32, true], $browser->script(<<<'JS'
                const element = (id) => document.getElementById(id);
                const box = (id) => element(id).getBoundingClientRect();

                return [
                    document.documentElement.scrollWidth,
                    box('surface').width,
                    box('link').width,
                    document.querySelector('#surface h1').getBoundingClientRect().top - box('surface').top,
                    box('nested').width,
                    element('link').scrollWidth <= element('link').clientWidth,
                ];
                JS)[0]);
        });
    }

    #[Test]
    public function it_stacks_its_sections(): void
    {
        $this->browse(function (Browser $browser): void {
            $this->scheme($this->viewport($browser, 800), 'light')->visit('/');

            $this->assertSame([true, true], $browser->script(<<<'JS'
                const box = (id) => document.getElementById(id).getBoundingClientRect();

                return [box('surface').top === box('plain').bottom, box('own').top === box('surface').bottom];
                JS)[0]);
        });
    }

    #[Test]
    public function it_styles_its_text(): void
    {
        $this->browse(function (Browser $browser): void {
            $this->scheme($this->viewport($browser, 800), 'light')->visit('/');

            $this->assertSame([
                ['Georgia, sans-serif', '16px', '25.6px', 'center'],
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
                return Object.fromEntries(['nested', 'own', 'plain', 'surface'].map((id) => [id, [
                    getComputedStyle(document.getElementById(id)).backgroundColor,
                    getComputedStyle(document.querySelector(`#${id} p`)).color,
                ]]));
                JS)[0]);
            $this->assertSame([], $this->unreadable($browser));
        });
    }

    /**
     * Screen widths with the width of a Content.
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
                'nested' => ['rgba(0, 0, 0, 0)', 'rgb(0, 0, 0)'],
                'own' => ['rgb(254, 243, 199)', 'rgb(0, 0, 0)'],
                'plain' => ['rgba(0, 0, 0, 0)', 'rgb(0, 0, 0)'],
                'surface' => ['rgb(255, 255, 255)', 'rgb(0, 0, 0)'],
            ]],
            'dark mode' => ['dark', [
                'nested' => ['rgba(0, 0, 0, 0)', 'rgb(242, 242, 242)'],
                'own' => ['rgb(254, 243, 199)', 'rgb(0, 0, 0)'],
                'plain' => ['rgba(0, 0, 0, 0)', 'rgb(242, 242, 242)'],
                'surface' => ['rgb(30, 30, 30)', 'rgb(242, 242, 242)'],
            ]],
        ];
    }
}
