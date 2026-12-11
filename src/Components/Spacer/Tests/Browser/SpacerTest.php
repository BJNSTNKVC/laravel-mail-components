<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Components\Spacer\Tests\Browser;

use Bjnstnkvc\MailComponents\Tests\Browser\TestCase;
use Laravel\Dusk\Browser;
use Override;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class SpacerTest extends TestCase
{
    /**
     * Email with Spacers between sections, inside them and as lines.
     */
    #[Override]
    protected function mail(): string
    {
        return <<<'BLADE'
            <x-email::layout title="Welcome">
                <x-email::content background="surface">
                    <p>Lorem ipsum</p>
                    <x-email::spacer id="inside" height="32" />
                    <p>Dolor sit amet</p>
                </x-email::content>
                <x-email::spacer id="default" />
                <x-email::spacer id="tall" height="120" />
                <x-email::spacer id="line" height="1" background="border" />
                <x-email::spacer id="own" height="8" background="#fef3c7" />
                <x-email::spacer id="none" height="0" />
                <x-email::content>Consectetur</x-email::content>
            </x-email::layout>
            BLADE;
    }

    #[Test]
    #[DataProvider('widths')]
    public function it_keeps_its_height_and_fills_the_width(int $width, int $expected): void
    {
        $this->browse(function (Browser $browser) use ($width, $expected): void {
            $this->scheme($this->viewport($browser, $width), 'light')->visit('/');

            $this->assertSame([$width, $expected, 32, 16, 120, 1, 8, 0], $browser->script(<<<'JS'
                const box = (id) => document.getElementById(id).getBoundingClientRect();

                return [
                    document.documentElement.scrollWidth,
                    box('default').width,
                    ...['inside', 'default', 'tall', 'line', 'own', 'none'].map((id) => box(id).height),
                ];
                JS)[0]);
        });
    }

    /**
     * @param  'light'|'dark'  $scheme
     * @param  list<string>  $expected
     */
    #[Test]
    #[DataProvider('colors')]
    public function it_shows_its_background(string $scheme, array $expected): void
    {
        $this->browse(function (Browser $browser) use ($scheme, $expected): void {
            $this->scheme($this->viewport($browser, 800), $scheme)->visit('/');

            $this->assertSame($expected, $browser->script(<<<'JS'
                return ['default', 'line', 'own']
                    .map((id) => getComputedStyle(document.querySelector(`#${id} td`)).backgroundColor);
                JS)[0]);
        });
    }

    /**
     * Screen widths with the width of a Spacer.
     *
     * @return array<string, array{int, int}>
     */
    public static function widths(): array
    {
        return [
            'desktop' => [800, 600],
            'width of the email' => [600, 600],
            'phone' => [375, 375],
        ];
    }

    /**
     * Modes with the backgrounds they show.
     *
     * @return array<string, array{'light'|'dark', list<string>}>
     */
    public static function colors(): array
    {
        return [
            'light mode' => ['light', ['rgba(0, 0, 0, 0)', 'rgb(220, 219, 219)', 'rgb(254, 243, 199)']],
            'dark mode' => ['dark', ['rgba(0, 0, 0, 0)', 'rgb(64, 64, 64)', 'rgb(254, 243, 199)']],
        ];
    }
}
