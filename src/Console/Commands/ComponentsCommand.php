<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Console\Commands;

use Bjnstnkvc\MailComponents\Helpers\Publisher;
use Illuminate\Console\Command;
use Illuminate\Contracts\Filesystem\FileNotFoundException;
use Illuminate\Support\Str;

abstract class ComponentsCommand extends Command
{
    /**
     * Execute the console command.
     *
     * @throws FileNotFoundException
     */
    public function handle(Publisher $publisher): int
    {
        /** @var list<string> $arguments */
        $arguments = $this->argument('component');

        $names = array_map(fn (string $name): string => Str::slug(Str::snake($name)), $arguments);
        $unknown = array_diff($names, $publisher->components());

        if ($unknown !== []) {
            $this->error('There is no component named '.implode(', ', array_intersect_key($arguments, $unknown)).'.');

            return self::INVALID;
        }

        $this->change($publisher, $names === [] ? $this->components($publisher) : array_values(array_unique($names)));

        // Emails compiled before keep using the component they were compiled with.
        $this->callSilently('view:clear');

        return self::SUCCESS;
    }

    /**
     * Components to change when none are given.
     *
     * @return list<string>
     */
    abstract protected function components(Publisher $publisher): array;

    /**
     * Change the given components.
     *
     * @param  list<string>  $components
     *
     * @throws FileNotFoundException
     */
    abstract protected function change(Publisher $publisher, array $components): void;

    /**
     * Path of a file relative to the app.
     */
    protected function path(string $file): string
    {
        return str_replace('\\', '/', Str::after($file, base_path().DIRECTORY_SEPARATOR));
    }
}
