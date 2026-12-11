<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Console\Commands;

use Bjnstnkvc\MailComponents\Helpers\Publisher;
use Illuminate\Contracts\Filesystem\FileNotFoundException;
use Illuminate\Support\Str;
use Override;

class PublishesComponents extends ComponentsCommand
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'mail-components:publish
        { component?* : Components to copy, or every one when left out }
        { --force : Overwrite the copies the app already has }';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Copy mail components into the app to change them freely';

    /**
     * Components to copy when none are given.
     */
    #[Override]
    protected function components(Publisher $publisher): array
    {
        return $publisher->listed();
    }

    /**
     * Copy the components and switch the config to them.
     *
     * @throws FileNotFoundException
     */
    #[Override]
    protected function change(Publisher $publisher, array $components): void
    {
        $config = $this->path($publisher->config());
        $listed = $publisher->listed();

        if ($publisher->publishConfig()) {
            $this->info("Published the config to $config.");
        }

        foreach ($components as $view) {
            foreach ($publisher->publish($view, (bool) $this->option('force')) as $file) {
                $this->warn("Kept {$this->path($file)}. Use --force to overwrite it.");
            }

            if (! in_array($view, $listed, true) || ! $publisher->uses($view)) {
                $this->warn("To use the copy, add {$publisher->copy($view)} to the components in $config.");

                continue;
            }

            $this->info('Successfully published '.Str::studly($view).' component!');
        }
    }
}
