<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Components\Button\Tests\Browser;

use Bjnstnkvc\MailComponents\Tests\Browser\TestCase;
use Laravel\Dusk\Browser;
use Override;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class ButtonTest extends TestCase
{
    /**
     * Email with buttons of every size, color and label.
     */
    #[Override]
    protected function mail(): string
    {
        return <<<'BLADE'
            <x-email::layout title="Welcome" font-family="Georgia">
                <x-email::content background="surface">
                    <x-email::button id="default" url="https://example.com" title="Open" />
                    <x-email::button id="outlined" url="https://example.com" title="Open" color="primary-t" />
                    <x-email::button id="blue" url="https://example.com" title="Open" color="blue" />
                    <x-email::button id="own" url="https://example.com" title="Open" color="#fde68a" text-color="#78350f" />
                    <x-email::button id="small" url="https://example.com" title="Open" width="80" height="24" radius="4" />
                    <x-email::button id="wide" url="https://example.com" title="Open" width="540" />
                    <x-email::button id="long" url="https://example.com" title="Lorem ipsum dolor sit amet" />
                    <x-email::button id="word" url="https://example.com" title="Loremipsumdolorsitametconsec" />
                    <div align="left"><x-email::button id="left" url="https://example.com" title="Open" /></div>
                </x-email::content>
            </x-email::layout>
            BLADE;
    }

    /**
     * @param  array<string, list<int>>  $expected
     */
    #[Test]
    #[DataProvider('widths')]
    public function it_keeps_its_size_and_fits_the_screen(int $width, array $expected): void
    {
        $this->browse(function (Browser $browser) use ($width, $expected): void {
            $this->scheme($this->viewport($browser, $width), 'light')->visit('/');

            $this->assertSame([$width, $expected], $browser->script(<<<'JS'
                const box = (id) => document.getElementById(id).closest('td').getBoundingClientRect();

                return [
                    document.documentElement.scrollWidth,
                    Object.fromEntries(['default', 'long', 'small', 'wide'].map((id) => [id, [box(id).width, box(id).height]])),
                ];
                JS)[0]);
        });
    }

    #[Test]
    public function it_opens_wherever_it_is_clicked(): void
    {
        $this->browse(function (Browser $browser): void {
            $this->scheme($this->viewport($browser, 800), 'light')->visit('/');

            $this->assertSame([[200, 40], [80, 24], [540, 40]], $browser->script(<<<'JS'
                return ['default', 'small', 'wide'].map((id) => {
                    const { width, height } = document.getElementById(id).getBoundingClientRect();

                    return [width, height];
                });
                JS)[0]);
        });
    }

    #[Test]
    public function it_grows_to_keep_a_long_word_in_one_piece(): void
    {
        $this->browse(function (Browser $browser): void {
            $this->scheme($this->viewport($browser, 375), 'light')->visit('/');

            $this->assertSame([true, 44, true], $browser->script(<<<'JS'
                const cell = document.getElementById('word').closest('td').getBoundingClientRect();

                return [cell.width > 204, cell.height, cell.right <= 375 - 16];
                JS)[0]);
        });
    }

    #[Test]
    public function it_is_centered_unless_placed_to_a_side(): void
    {
        $this->browse(function (Browser $browser): void {
            $this->scheme($this->viewport($browser, 600), 'light')->visit('/');

            $this->assertSame([198, 16], $browser->script(<<<'JS'
                return ['default', 'left'].map((id) => document.getElementById(id).closest('td').getBoundingClientRect().left);
                JS)[0]);
        });
    }

    #[Test]
    public function it_styles_its_label(): void
    {
        $this->browse(function (Browser $browser): void {
            $this->scheme($this->viewport($browser, 800), 'light')->visit('/');

            $this->assertSame(['Georgia, sans-serif', '16px', '700', 'center', 'none', '24px', '4px'], $browser->script(<<<'JS'
                const link = getComputedStyle(document.getElementById('default'));
                const radius = (id) => getComputedStyle(document.getElementById(id).closest('td')).borderTopLeftRadius;

                return [
                    link.fontFamily,
                    link.fontSize,
                    link.fontWeight,
                    link.textAlign.replace('-webkit-', ''),
                    link.textDecorationLine,
                    radius('default'),
                    radius('small'),
                ];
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
                return Object.fromEntries(['blue', 'default', 'outlined', 'own'].map((id) => {
                    const link = document.getElementById(id);
                    const { backgroundColor, borderTopColor } = getComputedStyle(link.closest('td'));

                    return [id, [backgroundColor, borderTopColor, getComputedStyle(link).color]];
                }));
                JS)[0]);
            $this->assertSame([], $this->unreadable($browser));
        });
    }

    /**
     * Screen widths with the size of each button.
     *
     * @return array<string, array{int, array<string, list<int>>}>
     */
    public static function widths(): array
    {
        $sizes = ['default' => [204, 44], 'long' => [204, 68], 'small' => [84, 28]];

        return [
            'desktop' => [800, [...$sizes, 'wide' => [544, 44]]],
            'width of the email' => [600, [...$sizes, 'wide' => [544, 44]]],
            'phone' => [375, [...$sizes, 'wide' => [343, 44]]],
            'small phone' => [320, [...$sizes, 'wide' => [288, 44]]],
        ];
    }

    /**
     * Modes with the background, border and text they show.
     *
     * @return array<string, array{'light'|'dark', array<string, list<string>>}>
     */
    public static function colors(): array
    {
        $blue = ['rgb(15, 123, 185)', 'rgb(15, 123, 185)', 'rgb(255, 255, 255)'];
        $own = ['rgb(253, 230, 138)', 'rgb(253, 230, 138)', 'rgb(120, 53, 15)'];

        return [
            'light mode' => ['light', [
                'blue' => $blue,
                'default' => ['rgb(0, 0, 0)', 'rgb(0, 0, 0)', 'rgb(255, 255, 255)'],
                'outlined' => ['rgb(255, 255, 255)', 'rgb(0, 0, 0)', 'rgb(0, 0, 0)'],
                'own' => $own,
            ]],
            'dark mode' => ['dark', [
                'blue' => $blue,
                'default' => ['rgb(255, 255, 255)', 'rgb(255, 255, 255)', 'rgb(0, 0, 0)'],
                'outlined' => ['rgb(30, 30, 30)', 'rgb(255, 255, 255)', 'rgb(255, 255, 255)'],
                'own' => $own,
            ]],
        ];
    }
}
