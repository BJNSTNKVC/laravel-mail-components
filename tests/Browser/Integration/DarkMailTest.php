<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Tests\Browser\Integration;

use Bjnstnkvc\MailComponents\Tests\Browser\TestCase;
use Laravel\Dusk\Browser;
use Override;
use PHPUnit\Framework\Attributes\Test;

class DarkMailTest extends TestCase
{
    /**
     * Email mixing theme colors with colors of its own.
     */
    #[Override]
    protected function mail(): string
    {
        return <<<'BLADE'
            <x-email::layout title="Welcome">
                <x-email::header logo="data:image/gif;base64,R0lGODlhAQABAAAAACw=">Lorem ipsum</x-email::header>
                <x-email::hero title="Welcome" subtitle="Lorem ipsum" button="Open" button-url="https://example.com" />
                <x-email::content id="surface" background="surface">
                    <p id="text">Hello John Doe</p>
                    <x-email::button id="primary" url="https://example.com" title="Open" />
                    <x-email::button id="outlined" url="https://example.com" title="Open" color="primary-t" />
                    <x-email::button id="black" url="https://example.com" title="Open" color="black-t" />
                    <x-email::button id="disabled" url="https://example.com" title="Open" color="disabled" />
                    <x-email::button id="red" url="https://example.com" title="Open" color="red" />
                    <x-email::button id="custom" url="https://example.com" title="Open" color="#be185d-t" />
                </x-email::content>
                <x-email::content id="own" background="#fef3c7">
                    <p id="kept">Lorem ipsum <a id="link" href="https://example.com">dolor</a></p>
                    <x-email::content background="surface"><p id="nested">Lorem ipsum</p></x-email::content>
                </x-email::content>
                <x-email::hero background="data:image/gif;base64,R0lGODlhAQABAAAAACw=" height="100">
                    <x-slot:title><h1 id="image">Welcome</h1></x-slot:title>
                </x-email::hero>
                <x-email::table headers="Name" columns="1:John,2:Jane" row-index="true" />
                <x-email::subcopy>Lorem ipsum</x-email::subcopy>
                <x-email::footer email="john@example.com" city="Rome" phone="+1 555 0100" />
            </x-email::layout>
            BLADE;
    }

    #[Test]
    public function it_shows_the_dark_palette_to_readers_in_dark_mode(): void
    {
        $this->browse(function (Browser $browser): void {
            $this->scheme($this->viewport($browser, 800), 'dark')->visit('/');

            $this->assertSame([
                'body' => 'rgb(18, 18, 18)',
                'border' => 'rgb(64, 64, 64)',
                'header' => 'rgb(45, 45, 45)',
                'image' => ['rgb(242, 242, 242)', 'rgb(0, 0, 0)'],
                'kept' => 'rgb(0, 0, 0)',
                'nested' => 'rgb(242, 242, 242)',
                'own' => 'rgb(254, 243, 199)',
                'primary' => ['rgb(255, 255, 255)', 'rgb(0, 0, 0)'],
                'red' => ['rgb(214, 45, 48)', 'rgb(255, 255, 255)'],
                'surface' => 'rgb(30, 30, 30)',
                'text' => 'rgb(242, 242, 242)',
            ], $this->colors($browser));
        });
    }

    #[Test]
    public function it_stays_light_for_everyone_else(): void
    {
        $this->browse(function (Browser $browser): void {
            $this->scheme($this->viewport($browser, 800), 'light')->visit('/');

            $this->assertSame([
                'body' => 'rgb(242, 242, 242)',
                'border' => 'rgb(220, 219, 219)',
                'header' => 'rgb(234, 233, 233)',
                'image' => ['rgba(0, 0, 0, 0)', 'rgb(0, 0, 0)'],
                'kept' => 'rgb(0, 0, 0)',
                'nested' => 'rgb(0, 0, 0)',
                'own' => 'rgb(254, 243, 199)',
                'primary' => ['rgb(0, 0, 0)', 'rgb(255, 255, 255)'],
                'red' => ['rgb(214, 45, 48)', 'rgb(255, 255, 255)'],
                'surface' => 'rgb(255, 255, 255)',
                'text' => 'rgb(0, 0, 0)',
            ], $this->colors($browser));
        });
    }

    #[Test]
    public function it_shows_the_dark_palette_in_outlook_on_the_web(): void
    {
        $this->browse(function (Browser $browser): void {
            $this->scheme($this->viewport($browser, 800), 'light')->visit('/');

            $browser->script('document.body.dataset.ogsc = ""; document.body.dataset.ogsb = "";');

            $colors = $this->colors($browser);

            $this->assertSame('rgb(30, 30, 30)', $colors['surface']);
            $this->assertSame('rgb(242, 242, 242)', $colors['text']);
            $this->assertSame(['rgb(255, 255, 255)', 'rgb(0, 0, 0)'], $colors['primary']);
            $this->assertSame('rgb(64, 64, 64)', $colors['border']);
            $this->assertSame(['rgb(242, 242, 242)', 'rgb(0, 0, 0)'], $colors['image']);
        });
    }

    #[Test]
    public function it_keeps_all_text_readable_in_dark_mode(): void
    {
        $this->browse(function (Browser $browser): void {
            $this->scheme($this->viewport($browser, 800), 'dark')->visit('/');

            $this->assertSame([], $browser->script(<<<'JS'
                const channels = (color) => color.match(/[\d.]+/g).map(Number);
                const luminance = (color) => channels(color).slice(0, 3)
                    .map((value) => value / 255)
                    .map((value) => value <= 0.04045 ? value / 12.92 : ((value + 0.055) / 1.055) ** 2.4)
                    .reduce((sum, value, index) => sum + value * [0.2126, 0.7152, 0.0722][index], 0);
                const background = (element) => {
                    const color = getComputedStyle(element).backgroundColor;

                    return channels(color)[3] === 0 ? background(element.parentElement) : color;
                };

                return [...document.body.querySelectorAll('*')]
                    .filter((element) => [...element.childNodes].some((node) => node.nodeType === 3 && node.data.trim()))
                    .map((element) => {
                        const [dark, light] = [luminance(getComputedStyle(element).color), luminance(background(element))].sort((a, b) => a - b);

                        return [element.id || element.tagName, element.textContent.trim(), (light + 0.05) / (dark + 0.05)];
                    })
                    .filter(([, , contrast]) => contrast < 4.5)
                    .map((result) => result.join(' '));
                JS)[0]);
        });
    }

    /**
     * Colors the email shows.
     *
     * @return array<string, mixed>
     */
    private function colors(Browser $browser): array
    {
        /** @var array<string, mixed> $colors */
        $colors = $browser->script(<<<'JS'
            const style = (selector) => getComputedStyle(document.querySelector(selector));
            const button = (selector) => [
                getComputedStyle(document.querySelector(selector).closest('td')).backgroundColor,
                style(selector).color,
            ];

            return {
                body: style('body').backgroundColor,
                surface: style('#surface').backgroundColor,
                text: style('#text').color,
                own: style('#own').backgroundColor,
                kept: style('#kept').color,
                nested: style('#nested').color,
                image: [style('.hero--image').backgroundColor, style('#image').color],
                primary: button('#primary'),
                red: button('#red'),
                header: style('th').backgroundColor,
                border: style('th').borderBottomColor,
            };
            JS)[0];

        ksort($colors);

        return $colors;
    }
}
