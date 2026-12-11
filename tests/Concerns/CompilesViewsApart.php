<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Tests\Concerns;

use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\File;
use Override;

/**
 * Blade resolves tags while compiling, so views compiled by other tests can't be reused.
 */
trait CompilesViewsApart
{
    /**
     * Directory the views are compiled into.
     */
    private string $compiled;

    /**
     * Compile views into a temporary directory.
     *
     * @param  Application  $app
     */
    #[Override]
    protected function defineEnvironment($app): void
    {
        $this->compiled = sys_get_temp_dir().'/mail-components-views-'.uniqid();

        $app->make('config')->set('view.compiled', $this->compiled);
    }

    /**
     * Remove the compiled views.
     */
    #[Override]
    protected function tearDown(): void
    {
        File::deleteDirectory($this->compiled);

        parent::tearDown();
    }
}
