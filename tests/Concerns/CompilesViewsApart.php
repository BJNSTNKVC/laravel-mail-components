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
     * Temporary directory of a single test.
     */
    private string $directory;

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
        $this->directory = sys_get_temp_dir().'/mail-components-'.uniqid();
        $this->compiled = $this->directory.'/views';

        $app->make('config')->set('view.compiled', $this->compiled);
    }

    /**
     * Remove the temporary directory.
     */
    #[Override]
    protected function tearDown(): void
    {
        File::deleteDirectory($this->directory);

        parent::tearDown();
    }
}
