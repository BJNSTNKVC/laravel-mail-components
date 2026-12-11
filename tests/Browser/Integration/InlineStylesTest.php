<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Tests\Browser\Integration;

use Bjnstnkvc\MailComponents\Tests\Browser\TestCase;
use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Blade;
use Laravel\Dusk\Browser;
use Override;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class InlineStylesTest extends TestCase
{
    /**
     * Email using every component.
     */
    #[Override]
    protected function mail(): string
    {
        return <<<'BLADE'
            <x-email::layout
                title="Welcome"
                font="data:text/css,"
            >
                <x-email::header logo="data:image/gif;base64,R0lGODlhAQABAAAAACw=" />
                <span id="between">Lorem ipsum</span>
                <x-email::hero
                    title="Welcome"
                    subtitle="Lorem ipsum"
                    button="Open"
                    button-url="https://example.com"
                />
                <x-email::content
                    id="content"
                    background="#ffffff"
                >
                    <h2>Hello John Doe</h2>
                    <p>Lorem ipsum dolor sit amet.</p>
                    <x-email::button
                        id="button"
                        url="https://example.com"
                        color="blue"
                    >
                        Open
                    </x-email::button>
                </x-email::content>
                <x-email::new-line />
                <x-email::grid columns="4">
                    <x-slot:one id="one">First</x-slot:one>
                    <x-slot:two id="two">Second</x-slot:two>
                    <x-slot:three id="three">Third</x-slot:three>
                    <x-slot:four id="four">Fourth</x-slot:four>
                </x-email::grid>
                <x-email::table
                    headers="First name, Last name, Email, Job, City, Country"
                    columns="1:John|Doe|john@example.com|Lorem|Rome|Italy, 2:Jane|Doe|jane@example.com|Ipsum|Madrid|Spain"
                />
                <x-email::image
                    src="data:image/gif;base64,R0lGODlhAQABAAAAACw="
                    alt="Lorem ipsum"
                    width="1200"
                    height="100"
                />
                <x-email::subcopy>https://example.com/a-long-address/that-does-not-fit/on-the-screen/of-a-phone/in-one-line</x-email::subcopy>
                <x-email::footer email="john@example.com" city="Rome" phone="+1 555 0100" />
            </x-email::layout>
            BLADE;
    }

    /**
     * Serve the email without its style tag too.
     *
     * @param  Router  $router
     */
    #[Override]
    protected function defineWebRoutes($router): void
    {
        parent::defineWebRoutes($router);

        $router->get('/stripped', fn (): ?string => preg_replace('/<style.*?<\/style>/s', '', Blade::render($this->mail(), deleteCachedView: true)));
    }

    #[Test]
    public function it_looks_the_same_in_clients_that_strip_the_style_tag(): void
    {
        $this->browse(function (Browser $browser): void {
            $complete = $this->appearance($this->viewport($browser, 800)->visit('/'));
            $stripped = $this->appearance($browser->visit('/stripped'));

            $this->assertGreaterThan(50, count($complete));
            $this->assertSame($complete, $stripped);
        });
    }

    #[Test]
    public function it_styles_a_button_inline(): void
    {
        $this->browse(function (Browser $browser): void {
            $this->viewport($browser, 800)->visit('/stripped');

            $this->assertSame(['rgb(255, 255, 255)', 'none', 'rgb(15, 123, 185)', 204, 44], $browser->script(<<<'JS'
                const link = document.querySelector('#button');
                const cell = link.closest('td');

                return [
                    getComputedStyle(link).color,
                    getComputedStyle(link).textDecorationLine,
                    getComputedStyle(cell).backgroundColor,
                    cell.offsetWidth,
                    cell.offsetHeight,
                ];
                JS)[0]);
        });
    }

    #[Test]
    public function it_keeps_content_between_components_in_place(): void
    {
        $this->browse(function (Browser $browser): void {
            $this->viewport($browser, 800)->visit('/');

            $this->assertTrue($browser->script(<<<'JS'
                const bottom = document.querySelector('.header').getBoundingClientRect().bottom;
                const between = document.querySelector('#between').getBoundingClientRect();
                const top = document.querySelector('.hero').getBoundingClientRect().top;

                return between.top >= bottom && between.bottom <= top;
                JS)[0]);
        });
    }

    #[Test]
    #[DataProvider('widths')]
    public function it_fits_the_screen(int $width, int $expected): void
    {
        $this->browse(function (Browser $browser) use ($width, $expected): void {
            foreach (['/', '/stripped'] as $url) {
                $this->viewport($browser, $width)->visit($url);

                $this->assertSame([$width, $expected], $browser->script(
                    'return [document.documentElement.scrollWidth, document.querySelector("#content").offsetWidth];',
                )[0]);
            }
        });
    }

    #[Test]
    public function it_shows_four_columns_in_pairs_on_a_large_phone(): void
    {
        $this->browse(function (Browser $browser): void {
            $this->viewport($browser, 430)->visit('/');

            $this->assertSame([true, true, true], $browser->script(<<<'JS'
                const top = (id) => document.getElementById(id).getBoundingClientRect().top;

                return [top('one') === top('two'), top('three') > top('one'), top('three') === top('four')];
                JS)[0]);
        });
    }

    /**
     * Screen widths and the width the email takes.
     *
     * @return array<string, array{int, int}>
     */
    public static function widths(): array
    {
        return [
            'desktop' => [800, 600],
            'large phone' => [430, 430],
            'small phone' => [320, 320],
        ];
    }

    /**
     * Position and main styles of every element.
     *
     * @return array<mixed>
     */
    private function appearance(Browser $browser): array
    {
        $appearance = $browser->script(<<<'JS'
            return [...document.body.querySelectorAll('*')].map((element) => {
                const { x, y, width, height } = element.getBoundingClientRect();
                const style = getComputedStyle(element);

                return [
                    element.tagName, x, y, width, height,
                    style.color, style.backgroundColor, style.fontFamily, style.fontSize, style.fontWeight, style.textDecorationLine,
                ].join(' ');
            });
            JS)[0];

        $this->assertIsArray($appearance);

        return $appearance;
    }
}
