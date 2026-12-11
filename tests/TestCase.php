<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Tests;

use Bjnstnkvc\MailComponents\Tests\Concerns\LoadsThePackage;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Lang;
use Orchestra\Testbench\TestCase as Testbench;

abstract class TestCase extends Testbench
{
    use LoadsThePackage;

    /**
     * Switch to a locale translating the given package lines.
     *
     * @param  array<string, string>  $lines
     */
    protected function translate(string $locale, array $lines): void
    {
        Lang::addLines($lines, $locale, 'mail-components');
        App::setLocale($locale);
    }
}
