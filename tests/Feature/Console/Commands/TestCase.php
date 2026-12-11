<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Tests\Feature\Console\Commands;

use Bjnstnkvc\MailComponents\Tests\Concerns\CompilesViewsApart;
use Bjnstnkvc\MailComponents\Tests\TestCase as BaseTestCase;
use Illuminate\Support\Facades\File;
use Illuminate\Testing\PendingCommand;
use Override;
use Symfony\Component\Finder\SplFileInfo;

abstract class TestCase extends BaseTestCase
{
    use CompilesViewsApart;

    /**
     * Temporary app the components are copied into.
     */
    protected string $root;

    /**
     * Copy components into a temporary app.
     */
    #[Override]
    protected function setUp(): void
    {
        parent::setUp();

        $this->root = $this->directory.'/app';

        $this->app?->setBasePath($this->root);
    }

    /**
     * Run an Artisan command with its output mocked.
     *
     * @param  array<string, mixed>  $parameters
     */
    protected function command(string $command, array $parameters = []): PendingCommand
    {
        $pending = $this->artisan($command, $parameters);

        $this->assertInstanceOf(PendingCommand::class, $pending);

        return $pending;
    }

    /**
     * Write a file of the temporary app.
     */
    protected function write(string $path, string $contents): void
    {
        File::ensureDirectoryExists(dirname($this->root.'/'.$path));
        File::put($this->root.'/'.$path, $contents);
    }

    /**
     * Contents of a file in the temporary app.
     */
    protected function read(string $path): string
    {
        return File::get($this->root.'/'.$path);
    }

    /**
     * Files in the temporary app.
     *
     * @return list<string>
     */
    protected function files(): array
    {
        return array_map(
            fn (SplFileInfo $file): string => str_replace($this->root.'/', '', $file->getPathname()),
            array_values(File::isDirectory($this->root) ? File::allFiles($this->root) : []),
        );
    }

    /**
     * Number of emails and components compiled so far.
     */
    protected function compiled(): int
    {
        return count(glob($this->compiled.'/*.php') ?: []);
    }

    /**
     * Contents of a file in the package.
     */
    protected function package(string $path): string
    {
        return File::get(dirname(__DIR__, 4).'/src/'.$path);
    }
}
