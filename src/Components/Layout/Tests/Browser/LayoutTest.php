<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Components\Layout\Tests\Browser;

use Bjnstnkvc\MailComponents\Tests\Browser\TestCase;
use Laravel\Dusk\Browser;
use Override;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class LayoutTest extends TestCase
{
    /**
     * Email with a web font and content in the Layout alone.
     */
    #[Override]
    protected function mail(): string
    {
        return <<<'BLADE'
            <x-email::layout
                id="column"
                title="Welcome"
                :preview="request('preview')"
                font="<link id='font' href='data:text/css,' rel='stylesheet'>"
                :background="request('background')"
                :lang="request('lang')"
            >
                <p id="text">Hello John Doe</p>
                <x-email::grid columns="2">
                    <x-slot:one id="one">Lorem ipsum</x-slot:one>
                    <x-slot:two id="two">Dolor sit amet</x-slot:two>
                </x-email::grid>
            </x-email::layout>
            BLADE;
    }

    /**
     * @param  list<int|bool>  $expected
     */
    #[Test]
    #[DataProvider('widths')]
    public function it_fits_its_column_to_the_screen(int $width, array $expected): void
    {
        $this->browse(function (Browser $browser) use ($width, $expected): void {
            $this->scheme($this->viewport($browser, $width), 'light')->visit('/');

            $this->assertSame($expected, $browser->script(<<<'JS'
                const box = (selector) => document.querySelector(selector).getBoundingClientRect();

                return [
                    document.documentElement.scrollWidth,
                    box('[role="article"] > table').width,
                    box('#column').left,
                    box('#column').width,
                    box('#two').top > box('#one').top,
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
    public function it_colors_the_email(string $scheme, string $background, array $expected): void
    {
        $this->browse(function (Browser $browser) use ($scheme, $background, $expected): void {
            $this->scheme($this->viewport($browser, 800), $scheme)->visit('/?background='.$background);

            $this->assertSame($expected, $this->shown($browser));
            $this->assertSame([], $this->unreadable($browser));
        });
    }

    #[Test]
    public function it_keeps_its_background_in_clients_that_drop_the_one_of_the_body(): void
    {
        $this->browse(function (Browser $browser): void {
            $this->scheme($this->viewport($browser, 800), 'light')->visit('/');

            $browser->script('["style", "bgcolor", "class"].forEach((name) => document.body.removeAttribute(name));');

            $this->assertSame(['rgba(0, 0, 0, 0)', 'rgb(242, 242, 242)', 'rgb(0, 0, 0)'], $this->shown($browser));
        });
    }

    /**
     * @param  'light'|'dark'  $scheme
     */
    #[Test]
    #[DataProvider('previews')]
    public function it_hides_its_preview_text_in_the_open_email(int $width, string $scheme): void
    {
        $this->browse(function (Browser $browser) use ($width, $scheme): void {
            $size = 'return [document.documentElement.scrollWidth, document.documentElement.scrollHeight, document.querySelector("#column").getBoundingClientRect().top];';

            $this->scheme($this->viewport($browser, $width), $scheme)->visit('/');

            $expected = $browser->script($size)[0];

            $browser->visit('/?preview=Consectetur')->assertSourceHas('Consectetur')->assertDontSee('Consectetur');

            $this->assertSame($expected, $browser->script($size)[0]);
        });
    }

    #[Test]
    public function it_loads_a_font_given_as_a_link_tag(): void
    {
        $this->browse(function (Browser $browser): void {
            $this->viewport($browser, 800)->visit('/')->assertDontSee('<link');

            $this->assertSame('HEAD', $browser->script('return document.querySelector("#font").parentElement.tagName;')[0]);
        });
    }

    #[Test]
    #[DataProvider('languages')]
    public function it_lays_out_in_the_direction_of_its_language(string $lang, bool $expected): void
    {
        $this->browse(function (Browser $browser) use ($lang, $expected): void {
            $this->viewport($browser, 800)->visit('/?lang='.$lang);

            $this->assertSame([$lang, $expected], $browser->script(<<<'JS'
                const left = (selector) => document.querySelector(selector).getBoundingClientRect().left;

                return [document.documentElement.lang, left('#one') < left('#two')];
                JS)[0]);
        });
    }

    /**
     * Screen widths with the page, background, column and stacking.
     *
     * @return array<string, array{int, list<int|bool>}>
     */
    public static function widths(): array
    {
        return [
            'desktop' => [800, [800, 800, 100, 600, false]],
            'width of the email' => [600, [600, 600, 0, 600, false]],
            'phone' => [375, [375, 375, 0, 375, true]],
        ];
    }

    /**
     * Modes and backgrounds with the colors they show.
     *
     * @return array<string, array{'light'|'dark', string, list<string>}>
     */
    public static function colors(): array
    {
        return [
            'light mode' => ['light', '', ['rgb(242, 242, 242)', 'rgb(242, 242, 242)', 'rgb(0, 0, 0)']],
            'dark mode' => ['dark', '', ['rgb(18, 18, 18)', 'rgb(18, 18, 18)', 'rgb(242, 242, 242)']],
            'light mode with a background of its own' => ['light', '%23fef3c7', ['rgb(254, 243, 199)', 'rgb(254, 243, 199)', 'rgb(0, 0, 0)']],
            'dark mode with a background of its own' => ['dark', '%23fef3c7', ['rgb(254, 243, 199)', 'rgb(254, 243, 199)', 'rgb(0, 0, 0)']],
        ];
    }

    /**
     * Screen widths and modes an email is read in.
     *
     * @return array<string, array{int, 'light'|'dark'}>
     */
    public static function previews(): array
    {
        return [
            'desktop in light mode' => [800, 'light'],
            'phone in dark mode' => [375, 'dark'],
        ];
    }

    /**
     * Languages and whether the first column is on the left.
     *
     * @return array<string, array{string, bool}>
     */
    public static function languages(): array
    {
        return [
            'left to right' => ['es', true],
            'right to left' => ['ar', false],
        ];
    }

    /**
     * Colors of the body, its content and the text.
     *
     * @return list<string>
     */
    private function shown(Browser $browser): array
    {
        /** @var list<string> $colors */
        $colors = $browser->script(<<<'JS'
            const style = (selector) => getComputedStyle(document.querySelector(selector));

            return [
                style('body').backgroundColor,
                style('[role="article"] > table').backgroundColor,
                style('#text').color,
            ];
            JS)[0];

        return $colors;
    }
}
