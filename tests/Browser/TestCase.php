<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Tests\Browser;

use Bjnstnkvc\MailComponents\Tests\Concerns\LoadsThePackage;
use Facebook\WebDriver\Chrome\ChromeDevToolsDriver;
use Illuminate\Mail\Mailable;
use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Blade;
use Laravel\Dusk\Browser;
use Orchestra\Testbench\Dusk\Options;
use Orchestra\Testbench\Dusk\TestCase as Testbench;
use Override;

abstract class TestCase extends Testbench
{
    use LoadsThePackage;

    /**
     * Drive Chrome over the W3C WebDriver protocol.
     */
    #[Override]
    public static function setUpBeforeClass(): void
    {
        Options::$w3cCompliant = true;

        parent::setUpBeforeClass();
    }

    /**
     * Markup of the email the tests open.
     */
    abstract protected function mail(): string;

    /**
     * Serve the email as a rendered mailable.
     *
     * @param  Router  $router
     */
    #[Override]
    protected function defineWebRoutes($router): void
    {
        $router->get('/', fn (): string => (new Mailable)
            ->html(Blade::render($this->mail(), deleteCachedView: true))
            ->render());
    }

    /**
     * Resize the page, also below Chrome's smallest window.
     */
    protected function viewport(Browser $browser, int $width, int $height = 1000): Browser
    {
        $chrome = new ChromeDevToolsDriver($browser->driver);

        $chrome->execute('Emulation.setScrollbarsHidden', ['hidden' => true]);
        $chrome->execute('Emulation.setDeviceMetricsOverride', [
            'width' => $width,
            'height' => $height,
            'deviceScaleFactor' => 1,
            'mobile' => false,
        ]);

        return $browser;
    }

    /**
     * Emulate a reader's light or dark mode.
     *
     * @param  'light'|'dark'  $scheme
     */
    protected function scheme(Browser $browser, string $scheme): Browser
    {
        (new ChromeDevToolsDriver($browser->driver))->execute('Emulation.setEmulatedMedia', [
            'features' => [['name' => 'prefers-color-scheme', 'value' => $scheme]],
        ]);

        return $browser;
    }

    /**
     * Texts without enough contrast to read.
     *
     * @return list<string>
     */
    protected function unreadable(Browser $browser): array
    {
        /** @var list<string> $texts */
        $texts = $browser->script(<<<'JS'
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

                    return [element.textContent.trim(), (light + 0.05) / (dark + 0.05)];
                })
                .filter(([, contrast]) => contrast < 4.5)
                .map(([text]) => text);
            JS)[0];

        return $texts;
    }
}
