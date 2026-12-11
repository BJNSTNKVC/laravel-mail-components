<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Tests\Concerns;

use Bjnstnkvc\MailComponents\MailComponentsServiceProvider;
use Illuminate\Foundation\Application;
use Illuminate\Support\ServiceProvider;
use Override;

trait LoadsThePackage
{
    /**
     * Load the package's service provider.
     *
     * @param  Application  $app
     * @return list<class-string<ServiceProvider>>
     */
    #[Override]
    protected function getPackageProviders($app): array
    {
        return [MailComponentsServiceProvider::class];
    }
}
