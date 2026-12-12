<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Components\Grid\Tests\Browser;

use Bjnstnkvc\MailComponents\Tests\Browser\TestCase;
use Laravel\Dusk\Browser;
use Override;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class GridTest extends TestCase
{
    /**
     * Email with grids of two, three and four columns.
     */
    #[Override]
    protected function mail(): string
    {
        return <<<'BLADE'
            <x-email::layout title="Welcome" font-family="Georgia">
                <x-email::grid id="two" columns="2" background="surface">
                    <x-slot:one><p id="lorem" style="margin: 0;">Lorem ipsum</p></x-slot:one>
                    <x-slot:two><p id="dolor" style="margin: 0;">Dolor sit amet</p></x-slot:two>
                </x-email::grid>
                <x-email::grid id="three" columns="3" background="#fef3c7" style="font-size: 14px;" one="Lorem" two="https://example.com/{{ str_repeat('verify', 20) }}" three="Sit" />
                <x-email::grid id="four" columns="4" spacing="none">
                    <x-slot:one>One</x-slot:one>
                    <x-slot:two>Two</x-slot:two>
                    <x-slot:three>Three</x-slot:three>
                    <x-slot:four>Four</x-slot:four>
                </x-email::grid>
            </x-email::layout>
            BLADE;
    }

    /**
     * @param  array<string, array{list<int>, int}>  $expected
     */
    #[Test]
    #[DataProvider('widths')]
    public function it_fits_the_screen_and_stacks_its_columns_on_phones(int $width, array $expected): void
    {
        $this->browse(function (Browser $browser) use ($width, $expected): void {
            $this->scheme($this->viewport($browser, $width), 'light')->visit('/');

            $this->assertSame([$width, $expected], $browser->script(<<<'JS'
                const grid = (id) => {
                    const columns = [...document.querySelectorAll(`#${id} .grid__column`)].map((column) => column.getBoundingClientRect());

                    return [columns.map(({ width }) => Math.round(width)), new Set(columns.map(({ top }) => Math.round(top))).size];
                };

                return [document.documentElement.scrollWidth, Object.fromEntries(['four', 'three', 'two'].map((id) => [id, grid(id)]))];
                JS)[0]);
        });
    }

    /**
     * @param  list<int>  $expected
     */
    #[Test]
    #[DataProvider('spaces')]
    public function it_keeps_space_around_its_columns(int $width, array $expected): void
    {
        $this->browse(function (Browser $browser) use ($width, $expected): void {
            $this->scheme($this->viewport($browser, $width), 'light')->visit('/');

            $this->assertSame($expected, $browser->script(<<<'JS'
                const box = (selector) => document.querySelector(selector).getBoundingClientRect();

                return [
                    Math.round(box('#lorem').top - box('#two').top),
                    Math.round(box('#two').bottom - box('#dolor').bottom),
                    Math.round(box('#lorem').left - box('#two').left),
                    Math.round(box('#dolor').top - box('#lorem').top),
                    Math.round(box('#four .grid__column').top - box('#four').top),
                ];
                JS)[0]);
        });
    }

    #[Test]
    public function it_breaks_words_too_long_for_a_column(): void
    {
        $this->browse(function (Browser $browser): void {
            $this->scheme($this->viewport($browser, 800), 'light')->visit('/');

            $this->assertSame([600, true], $browser->script(<<<'JS'
                const column = document.querySelectorAll('#three .grid__column')[1];

                return [document.getElementById('three').getBoundingClientRect().width, column.scrollWidth <= column.clientWidth];
                JS)[0]);
        });
    }

    #[Test]
    public function it_styles_the_text_of_its_columns(): void
    {
        $this->browse(function (Browser $browser): void {
            $this->scheme($this->viewport($browser, 800), 'light')->visit('/');

            $this->assertSame([
                ['Georgia, sans-serif', '16px', '25.6px', 'center'],
                ['Georgia, sans-serif', '14px', '22.4px', 'center'],
            ], $browser->script(<<<'JS'
                return ['#lorem', '#three .grid__column'].map((selector) => {
                    const { fontFamily, fontSize, lineHeight, textAlign } = getComputedStyle(document.querySelector(selector));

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
                return Object.fromEntries(['four', 'three', 'two'].map((id) => [id, [
                    getComputedStyle(document.getElementById(id)).backgroundColor,
                    getComputedStyle(document.querySelector(`#${id} .grid__column`)).color,
                ]]));
                JS)[0]);
            $this->assertSame([], $this->unreadable($browser));
        });
    }

    /**
     * Screen widths with the column widths and rows of each grid.
     *
     * @return array<string, array{int, array<string, array{list<int>, int}>}>
     */
    public static function widths(): array
    {
        return [
            'desktop' => [800, ['four' => [[150, 150, 150, 150], 1], 'three' => [[200, 200, 200], 1], 'two' => [[300, 300], 1]]],
            'width of the email' => [600, ['four' => [[150, 150, 150, 150], 1], 'three' => [[200, 200, 200], 1], 'two' => [[300, 300], 1]]],
            'large phone' => [480, ['four' => [[235, 235, 235, 235], 2], 'three' => [[480, 480, 480], 3], 'two' => [[480, 480], 2]]],
            'phone' => [375, ['four' => [[375, 375, 375, 375], 4], 'three' => [[375, 375, 375], 3], 'two' => [[375, 375], 2]]],
            'small phone' => [320, ['four' => [[320, 320, 320, 320], 4], 'three' => [[320, 320, 320], 3], 'two' => [[320, 320], 2]]],
        ];
    }

    /**
     * Screen widths with the space around and between columns.
     *
     * @return array<string, array{int, list<int>}>
     */
    public static function spaces(): array
    {
        return [
            'desktop' => [800, [16, 16, 8, 0, 0]],
            'phone' => [375, [16, 16, 8, 42, 0]],
        ];
    }

    /**
     * Modes with the background and text color of each grid.
     *
     * @return array<string, array{'light'|'dark', array<string, list<string>>}>
     */
    public static function colors(): array
    {
        return [
            'light mode' => ['light', [
                'four' => ['rgba(0, 0, 0, 0)', 'rgb(0, 0, 0)'],
                'three' => ['rgb(254, 243, 199)', 'rgb(0, 0, 0)'],
                'two' => ['rgb(255, 255, 255)', 'rgb(0, 0, 0)'],
            ]],
            'dark mode' => ['dark', [
                'four' => ['rgba(0, 0, 0, 0)', 'rgb(242, 242, 242)'],
                'three' => ['rgb(254, 243, 199)', 'rgb(0, 0, 0)'],
                'two' => ['rgb(30, 30, 30)', 'rgb(242, 242, 242)'],
            ]],
        ];
    }
}
