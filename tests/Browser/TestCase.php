<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Tests\Browser;

use Bjnstnkvc\MailComponents\Tests\Concerns\LoadsThePackage;
use Illuminate\Mail\Mailable;
use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Blade;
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
}
