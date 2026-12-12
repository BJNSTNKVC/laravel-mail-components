<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Components\Image\Tests\Browser;

use Bjnstnkvc\MailComponents\Tests\Browser\TestCase;
use Laravel\Dusk\Browser;
use Override;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class ImageTest extends TestCase
{
    /**
     * Email with an image of each size and kind.
     */
    #[Override]
    protected function mail(): string
    {
        return <<<'BLADE'
            @php($photo = 'data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%221200%22 height=%22600%22%3E%3C/svg%3E')
            @php($icon = 'data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22100%22 height=%2250%22%3E%3C/svg%3E')

            <x-email::layout title="Welcome">
                <x-email::image id="wide" :src="$photo" alt="Lorem ipsum" />
                <x-email::image id="small" :src="$icon" alt="Freddie" width="100" height="50" />
                <x-email::image id="responsive" :src="$icon" alt="Dolor sit" width="100" height="50" is-responsive="true" />
                <x-email::image id="huge" :src="$photo" alt="Amet" width="1200" height="600" as-section="false" />
                <x-email::content background="surface">
                    <p id="text" style="margin: 0;">Lorem ipsum</p>
                    <x-email::image id="inline" :src="$icon" alt="Consectetur" width="100" height="50" as-section="false" />
                </x-email::content>
            </x-email::layout>
            BLADE;
    }

    /**
     * @param  array<string, list<int>>  $expected
     */
    #[Test]
    #[DataProvider('widths')]
    public function it_fits_the_screen_and_keeps_its_proportions(int $width, array $expected): void
    {
        $this->browse(function (Browser $browser) use ($width, $expected): void {
            $this->scheme($this->viewport($browser, $width), 'light')->visit('/');

            $this->assertSame([$width, $expected], $browser->script(<<<'JS'
                const size = (id) => {
                    const { width, height } = document.getElementById(id).getBoundingClientRect();

                    return [Math.round(width), Math.round(height)];
                };

                return [
                    document.documentElement.scrollWidth,
                    Object.fromEntries(['huge', 'inline', 'responsive', 'small', 'wide'].map((id) => [id, size(id)])),
                ];
                JS)[0]);
        });
    }

    #[Test]
    public function it_keeps_space_around_the_image_in_a_section(): void
    {
        $this->browse(function (Browser $browser): void {
            $this->scheme($this->viewport($browser, 800), 'light')->visit('/');

            $this->assertSame([[8, 8], [8, 8], true], $browser->script(<<<'JS'
                const box = (element) => element.getBoundingClientRect();
                const gaps = (id) => {
                    const image = document.getElementById(id);
                    const section = image.closest('table');

                    return [Math.round(box(image).top - box(section).top), Math.round(box(section).bottom - box(image).bottom)];
                };
                const section = (id) => box(document.getElementById(id).closest('table'));

                return [gaps('wide'), gaps('small'), section('small').top === section('wide').bottom];
                JS)[0]);
        });
    }

    #[Test]
    public function it_centers_the_image(): void
    {
        $this->browse(function (Browser $browser): void {
            $this->scheme($this->viewport($browser, 800), 'light')->visit('/');

            $this->assertSame([400, 400, 400, 400, 400], $browser->script(<<<'JS'
                return ['wide', 'small', 'responsive', 'huge', 'inline'].map((id) => {
                    const { left, right } = document.getElementById(id).getBoundingClientRect();

                    return Math.round((left + right) / 2);
                });
                JS)[0]);
        });
    }

    #[Test]
    public function it_follows_the_text_inside_other_components(): void
    {
        $this->browse(function (Browser $browser): void {
            $this->scheme($this->viewport($browser, 800), 'light')->visit('/');

            $this->assertSame([0, 'block'], $browser->script(<<<'JS'
                const text = document.getElementById('text').getBoundingClientRect();
                const image = document.getElementById('inline');

                return [Math.round(image.getBoundingClientRect().top - text.bottom), getComputedStyle(image).display];
                JS)[0]);
        });
    }

    /**
     * @param  'light'|'dark'  $scheme
     * @param  array<string, list<string>>  $expected
     */
    #[Test]
    #[DataProvider('colors')]
    public function it_stays_the_same_in_dark_mode(string $scheme, array $expected): void
    {
        $this->browse(function (Browser $browser) use ($scheme, $expected): void {
            $this->scheme($this->viewport($browser, 800), $scheme)->visit('/');

            $this->assertSame($expected, $browser->script(<<<'JS'
                return Object.fromEntries(['inline', 'wide'].map((id) => {
                    const image = document.getElementById(id);
                    const { filter, opacity } = getComputedStyle(image);

                    return [id, [getComputedStyle(image.closest('table')).backgroundColor, filter, opacity]];
                }));
                JS)[0]);
            $this->assertSame([], $this->unreadable($browser));
        });
    }

    /**
     * Screen widths with the width and height of each image.
     *
     * @return array<string, array{int, array<string, list<int>>}>
     */
    public static function widths(): array
    {
        return [
            'desktop' => [800, ['huge' => [600, 300], 'inline' => [100, 50], 'responsive' => [100, 50], 'small' => [100, 50], 'wide' => [568, 284]]],
            'width of the email' => [600, ['huge' => [600, 300], 'inline' => [100, 50], 'responsive' => [100, 50], 'small' => [100, 50], 'wide' => [568, 284]]],
            'phone' => [375, ['huge' => [375, 188], 'inline' => [100, 50], 'responsive' => [343, 172], 'small' => [100, 50], 'wide' => [343, 172]]],
            'small phone' => [320, ['huge' => [320, 160], 'inline' => [100, 50], 'responsive' => [288, 144], 'small' => [100, 50], 'wide' => [288, 144]]],
        ];
    }

    /**
     * Modes with the background, filter and opacity of each image.
     *
     * @return array<string, array{'light'|'dark', array<string, list<string>>}>
     */
    public static function colors(): array
    {
        return [
            'light mode' => ['light', [
                'inline' => ['rgb(255, 255, 255)', 'none', '1'],
                'wide' => ['rgba(0, 0, 0, 0)', 'none', '1'],
            ]],
            'dark mode' => ['dark', [
                'inline' => ['rgb(30, 30, 30)', 'none', '1'],
                'wide' => ['rgba(0, 0, 0, 0)', 'none', '1'],
            ]],
        ];
    }
}
