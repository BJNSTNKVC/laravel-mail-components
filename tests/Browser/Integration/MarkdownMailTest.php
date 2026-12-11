<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Tests\Browser\Integration;

use Bjnstnkvc\MailComponents\Tests\Browser\TestCase;
use Illuminate\Foundation\Application;
use Illuminate\Mail\Mailable;
use Illuminate\Routing\Router;
use Illuminate\Support\Facades\View;
use Laravel\Dusk\Browser;
use Override;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class MarkdownMailTest extends TestCase
{
    /**
     * Use the package's markdown theme.
     *
     * @param  Application  $app
     */
    #[Override]
    protected function defineEnvironment($app): void
    {
        $app->make('config')->set('mail.markdown.theme', 'mail-components::theme');
    }

    /**
     * Serve the markdown email next to the one built from components.
     *
     * @param  Router  $router
     */
    #[Override]
    protected function defineWebRoutes($router): void
    {
        parent::defineWebRoutes($router);

        View::addNamespace('fixtures', __DIR__.'/../../Fixtures/views');

        /** @var view-string $view */
        $view = 'fixtures::markdown';

        $router->get('/markdown', fn (): string => (new Mailable)->markdown($view)->render());
    }

    /**
     * Components a markdown email should look like.
     */
    #[Override]
    protected function mail(): string
    {
        return <<<'BLADE'
            <x-email::layout title="Welcome">
                <x-email::header logo="data:image/gif;base64,R0lGODlhAQABAAAAACw="><span id="header">Laravel</span></x-email::header>
                <x-email::content id="content">
                    <h1>Welcome</h1>
                    <p>Hello John Doe</p>
                    <x-email::button id="primary" url="https://example.com" title="Open" />
                    <x-email::button id="success" url="https://example.com" title="Success" color="green" />
                    <x-email::button id="outlined" url="https://example.com" title="Outlined" color="blue-t" />
                </x-email::content>
                <x-email::table headers="Name" columns="1:John" />
                <x-email::subcopy>Lorem ipsum</x-email::subcopy>
                <x-email::footer><span id="footer">Lorem ipsum</span></x-email::footer>
            </x-email::layout>
            BLADE;
    }

    /**
     * @param  'light'|'dark'  $scheme
     */
    #[Test]
    #[DataProvider('schemes')]
    public function it_looks_like_the_components(string $scheme): void
    {
        $this->browse(function (Browser $browser) use ($scheme): void {
            $this->scheme($this->viewport($browser, 800), $scheme)->visit('/');

            $components = $this->styles($browser, [
                'body' => 'body',
                'page' => '.wrapper td',
                'header' => '#header',
                'heading' => 'h1',
                'text' => '#content p',
                'head cell' => '.table th',
                'cell' => '.table td',
                'subcopy' => '.subcopy__content',
                'footer' => '#footer',
            ], ['primary' => '#primary', 'success' => '#success', 'outlined' => '#outlined'], 'td');

            $browser->visit('/markdown');

            $this->assertSame($components, $this->styles($browser, [
                'body' => 'body',
                'page' => '.inner-body td',
                'header' => '.header a',
                'heading' => 'h1',
                'text' => '.inner-body p',
                'head cell' => '.table th',
                'cell' => '.table td',
                'subcopy' => '.subcopy td',
                'footer' => '.footer p',
            ], ['primary' => '.button-primary', 'success' => '.button-success', 'outlined' => '.button-blue-t'], 'a'));
        });
    }

    /**
     * @param  'light'|'dark'  $scheme
     */
    #[Test]
    #[DataProvider('schemes')]
    public function it_keeps_all_text_readable(string $scheme): void
    {
        $this->browse(function (Browser $browser) use ($scheme): void {
            $this->scheme($this->viewport($browser, 800), $scheme)->visit('/markdown');

            $this->assertSame([], array_values(array_filter(
                $this->unreadable($browser),
                fn (string $text): bool => ! in_array($text, ['Success', 'Outlined'], true),
            )));
        });
    }

    #[Test]
    public function it_shows_the_dark_palette_in_outlook_on_the_web(): void
    {
        $this->browse(function (Browser $browser): void {
            $this->scheme($this->viewport($browser, 800), 'light')->visit('/markdown');

            $browser->script('document.body.dataset.ogsc = ""; document.body.dataset.ogsb = "";');

            $this->assertSame([
                'button' => ['rgb(255, 255, 255)', 'rgb(0, 0, 0)'],
                'component' => ['rgb(30, 30, 30)', 'rgb(242, 242, 242)'],
                'page' => ['rgb(18, 18, 18)', 'rgb(242, 242, 242)'],
                'panel' => ['rgb(30, 30, 30)', 'rgb(242, 242, 242)'],
            ], $browser->script(<<<'JS'
                const colors = (selector) => {
                    const { backgroundColor, color } = getComputedStyle(document.querySelector(selector));

                    return [backgroundColor, color];
                };

                return {
                    button: colors('.button-primary'),
                    component: colors('.dark-bg-surface'),
                    page: colors('.wrapper'),
                    panel: colors('.panel-content'),
                };
                JS)[0]);
        });
    }

    #[Test]
    #[DataProvider('widths')]
    public function it_fits_the_screen(int $width, int $column): void
    {
        $this->browse(function (Browser $browser) use ($width, $column): void {
            $this->scheme($this->viewport($browser, $width), 'light')->visit('/markdown');

            $this->assertSame(['button' => 204, 'column' => $column, 'footer' => $column, 'page' => $width], $browser->script(<<<'JS'
                const width = (selector) => document.querySelector(selector).getBoundingClientRect().width;

                return {
                    button: width('.button-primary'),
                    column: width('.inner-body'),
                    footer: width('.footer'),
                    page: document.documentElement.scrollWidth,
                };
                JS)[0]);
        });
    }

    /**
     * Light and dark mode.
     *
     * @return array<string, array{'light'|'dark'}>
     */
    public static function schemes(): array
    {
        return [
            'light mode' => ['light'],
            'dark mode' => ['dark'],
        ];
    }

    /**
     * Screen widths and the width of the email's column.
     *
     * @return array<string, array{int, int}>
     */
    public static function widths(): array
    {
        return [
            'desktop' => [800, 600],
            'phone' => [320, 320],
        ];
    }

    /**
     * Styles the elements and buttons of an email show.
     *
     * @param  array<string, string>  $elements
     * @param  array<string, string>  $buttons
     * @return array<string, mixed>
     */
    private function styles(Browser $browser, array $elements, array $buttons, string $box): array
    {
        /** @var array<string, mixed> $styles */
        $styles = $browser->script(sprintf(<<<'JS'
            const background = (element) => {
                const color = getComputedStyle(element).backgroundColor;

                return color === 'rgba(0, 0, 0, 0)' && element.parentElement ? background(element.parentElement) : color;
            };
            const text = (element) => {
                const { color, fontFamily, fontSize, fontWeight, lineHeight, textAlign } = getComputedStyle(element);

                return [color, fontFamily, fontSize, fontWeight, lineHeight, textAlign.replace('-webkit-', '')];
            };
            const styles = {};

            for (const [name, selector] of Object.entries(%s)) {
                const element = document.querySelector(selector);

                styles[name] = [background(element), ...text(element)];

                if (name.endsWith('cell')) {
                    const { padding, borderBottom } = getComputedStyle(element);

                    styles[name].push(padding, borderBottom);
                }
            }

            for (const [name, selector] of Object.entries(%s)) {
                const element = document.querySelector(selector);
                const box = element.closest('%s');
                const { width, height } = box.getBoundingClientRect();
                const { borderColor, borderRadius } = getComputedStyle(box);

                styles[name] = [background(element), ...text(element), width, height, borderColor, borderRadius];
            }

            return styles;
            JS, json_encode($elements), json_encode($buttons), $box))[0];

        return $styles;
    }
}
