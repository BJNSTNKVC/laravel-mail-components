<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Console\Commands;

use Bjnstnkvc\MailComponents\Helpers\Publisher;
use Illuminate\Contracts\Filesystem\FileNotFoundException;
use Illuminate\Support\Str;
use Override;

class RestoresComponents extends ComponentsCommand
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'mail-components:restore
        { component?* : Components to restore, or every copied one when left out }
        { --delete : Delete the copies from the app }';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Switch copied mail components back to the package ones';

    /**
     * Components to restore when none are given.
     */
    #[Override]
    protected function components(Publisher $publisher): array
    {
        return $publisher->copied();
    }

    /**
     * Switch the config back and delete the copies when asked.
     *
     * @throws FileNotFoundException
     */
    #[Override]
    protected function change(Publisher $publisher, array $components): void
    {
        $copied = $publisher->copied();

        if ($components === []) {
            $this->info('There are no copied components to restore.');
        }

        foreach ($components as $view) {
            if (! in_array($view, $copied, true)) {
                $this->warn('The '.Str::studly($view).' component has no copy to restore.');

                continue;
            }

            $publisher->restore($view, (bool) $this->option('delete'));

            $this->info('Successfully restored '.Str::studly($view).' component!');
        }
    }
}
