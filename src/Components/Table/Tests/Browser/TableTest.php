<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Components\Table\Tests\Browser;

use Bjnstnkvc\MailComponents\Tests\Browser\TestCase;
use Laravel\Dusk\Browser;
use Override;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class TableTest extends TestCase
{
    /**
     * Email with a plain, a wide and two colored tables.
     */
    #[Override]
    protected function mail(): string
    {
        return <<<'BLADE'
            <x-email::layout title="Orders" font-family="Georgia">
                <x-email::table id="plain" row-index="true" headers="First name, Last name" rows="1:John|Doe, 2:Jane|Doe" />
                <x-email::table
                    id="wide"
                    headers="First name, Last name, Email, City"
                    rows="1:John|Doe|john@example.com|Rome, 2:Jane|Doe|jane@example.com|Madrid"
                />
                <x-email::table id="primary" background="primary" headers="Time" rows="1:10:30" />
                <x-email::table id="own" background="#fef3c7" header-background="#1e3a8a" headers="Name" rows="1:John" />
            </x-email::layout>
            BLADE;
    }

    /**
     * @param  array<string, list<int|bool>>  $expected
     */
    #[Test]
    #[DataProvider('widths')]
    public function it_fits_the_email_and_scrolls_when_wider(int $width, array $expected): void
    {
        $this->browse(function (Browser $browser) use ($width, $expected): void {
            $this->scheme($this->viewport($browser, $width), 'light')->visit('/');

            $this->assertSame([$width, $expected], $browser->script(<<<'JS'
                const table = (id) => {
                    const box = document.getElementById(id).getBoundingClientRect();
                    const scroller = document.querySelector(`#${id} .table__body > div`);

                    return [Math.round(box.width), scroller.scrollWidth > scroller.clientWidth];
                };

                return [document.documentElement.scrollWidth, Object.fromEntries(['own', 'plain', 'primary', 'wide'].map((id) => [id, table(id)]))];
                JS)[0]);
        });
    }

    #[Test]
    #[DataProvider('phones')]
    public function it_centers_its_rows(int $width): void
    {
        $this->browse(function (Browser $browser) use ($width): void {
            $this->scheme($this->viewport($browser, $width), 'light')->visit('/');

            $this->assertTrue($browser->script(<<<'JS'
                const box = document.getElementById('plain').getBoundingClientRect();
                const data = document.querySelector('#plain .table__data').getBoundingClientRect();

                return Math.abs((data.left - box.left) - (box.right - data.right)) <= 1;
                JS)[0]);
        });
    }

    #[Test]
    public function it_keeps_space_around_its_rows(): void
    {
        $this->browse(function (Browser $browser): void {
            $this->scheme($this->viewport($browser, 800), 'light')->visit('/');

            $this->assertSame([24, 24, 38, 37], $browser->script(<<<'JS'
                const box = (selector) => document.querySelector(`#plain ${selector}`).getBoundingClientRect();

                return [
                    Math.round(box('.table__data').top - box('').top),
                    Math.round(box('').bottom - box('.table__data').bottom),
                    Math.round(box('th').height),
                    Math.round(box('.table__data td').height),
                ];
                JS)[0]);
        });
    }

    #[Test]
    public function it_styles_its_cells(): void
    {
        $this->browse(function (Browser $browser): void {
            $this->scheme($this->viewport($browser, 800), 'light')->visit('/');

            $this->assertSame([
                ['Georgia, sans-serif', '14px', '700', '20px', 'center', '8px 16px', 'nowrap'],
                ['Georgia, sans-serif', '14px', '400', '20px', 'left', '8px 16px', 'nowrap'],
            ], $browser->script(<<<'JS'
                return ['#plain th', '#plain .table__data td'].map((selector) => {
                    const { fontFamily, fontSize, fontWeight, lineHeight, textAlign, padding, whiteSpace } = getComputedStyle(document.querySelector(selector));

                    return [fontFamily, fontSize, fontWeight, lineHeight, textAlign.replace('-webkit-', ''), padding, whiteSpace];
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
    public function it_shows_its_colors_with_readable_text(string $scheme, array $expected): void
    {
        $this->browse(function (Browser $browser) use ($scheme, $expected): void {
            $this->scheme($this->viewport($browser, 800), $scheme)->visit('/');

            $this->assertSame($expected, $browser->script(<<<'JS'
                return Object.fromEntries(['own', 'plain', 'primary'].map((id) => {
                    const style = (selector) => getComputedStyle(document.querySelector(`#${id} ${selector}`));

                    return [id, [
                        style('.table__data').backgroundColor,
                        style('th').backgroundColor,
                        style('th').color,
                        style('.table__data td').color,
                        style('.table__data td').borderBottomColor,
                    ]];
                }));
                JS)[0]);
            $this->assertSame([], $this->unreadable($browser));
        });
    }

    /**
     * Screen widths with the width of each table and whether it scrolls.
     *
     * @return array<string, array{int, array<string, list<int|bool>>}>
     */
    public static function widths(): array
    {
        return [
            'desktop' => [800, ['own' => [600, false], 'plain' => [600, false], 'primary' => [600, false], 'wide' => [600, false]]],
            'width of the email' => [600, ['own' => [600, false], 'plain' => [600, false], 'primary' => [600, false], 'wide' => [600, false]]],
            'phone' => [375, ['own' => [375, false], 'plain' => [375, false], 'primary' => [375, false], 'wide' => [375, true]]],
            'small phone' => [320, ['own' => [320, false], 'plain' => [320, false], 'primary' => [320, false], 'wide' => [320, true]]],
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
     * Modes with the colors of each table.
     *
     * @return array<string, array{'light'|'dark', array<string, list<string>>}>
     */
    public static function colors(): array
    {
        return [
            'light mode' => ['light', [
                'own' => ['rgb(254, 243, 199)', 'rgb(30, 58, 138)', 'rgb(255, 255, 255)', 'rgb(0, 0, 0)', 'rgb(220, 219, 219)'],
                'plain' => ['rgb(255, 255, 255)', 'rgb(234, 233, 233)', 'rgb(0, 0, 0)', 'rgb(0, 0, 0)', 'rgb(220, 219, 219)'],
                'primary' => ['rgb(0, 0, 0)', 'rgb(234, 233, 233)', 'rgb(0, 0, 0)', 'rgb(255, 255, 255)', 'rgb(220, 219, 219)'],
            ]],
            'dark mode' => ['dark', [
                'own' => ['rgb(254, 243, 199)', 'rgb(30, 58, 138)', 'rgb(255, 255, 255)', 'rgb(0, 0, 0)', 'rgb(64, 64, 64)'],
                'plain' => ['rgb(30, 30, 30)', 'rgb(45, 45, 45)', 'rgb(242, 242, 242)', 'rgb(242, 242, 242)', 'rgb(64, 64, 64)'],
                'primary' => ['rgb(255, 255, 255)', 'rgb(45, 45, 45)', 'rgb(242, 242, 242)', 'rgb(0, 0, 0)', 'rgb(64, 64, 64)'],
            ]],
        ];
    }
}
