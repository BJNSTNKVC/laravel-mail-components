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
}
