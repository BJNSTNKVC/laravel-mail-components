<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Helpers;

use Illuminate\Contracts\Filesystem\FileNotFoundException;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Str;

class Publisher
{
    /**
     * Namespace holding one folder per component.
     */
    private const string PACKAGE = 'Bjnstnkvc\MailComponents\Components';

    /**
     * Namespace of the copied components.
     */
    private const string APP = 'App\View\Components\Mail';

    /**
     * Create a new class instance.
     */
    public function __construct(private readonly Filesystem $filesystem) {}

    /**
     * View names of the components the package ships.
     *
     * @return list<string>
     */
    public function components(): array
    {
        /** @var list<string> $folders */
        $folders = $this->filesystem->directories(__DIR__.'/../Components');

        return array_map(fn (string $folder): string => Str::kebab(basename($folder)), $folders);
    }

    /**
     * Components the app's config lists.
     *
     * @return list<string>
     */
    public function listed(): array
    {
        /** @var array<string, class-string> $classes */
        $classes = config('mail_components.components') ?: [];

        return array_values(array_filter($this->components(), fn (string $view): bool => array_intersect(
            [$this->original($view), $this->copy($view)],
            $classes,
        ) !== []));
    }

    /**
     * Components with a copy in the app.
     *
     * @return list<string>
     */
    public function copied(): array
    {
        return array_values(array_filter($this->components(), fn (string $view): bool => $this->uses($view)
            || array_filter(array_keys($this->files($view)), $this->filesystem->exists(...)) !== []));
    }

    /**
     * Class name of a copied component.
     */
    public function copy(string $view): string
    {
        return self::APP.'\\'.Str::studly($view);
    }

    /**
     * Files of a component in the package, by their copy.
     *
     * @return array<string, string>
     */
    public function files(string $view): array
    {
        $class = Str::studly($view);
        $folder = __DIR__.'/../Components/'.$class;

        return [
            app_path("View/Components/Mail/$class.php") => "$folder/View/Components/$class.php",
            resource_path("views/components/mail/$view.blade.php") => "$folder/resources/views/$view.blade.php",
            resource_path("views/components/mail/text/$view.blade.php") => "$folder/resources/views/text/$view.blade.php",
        ];
    }

    /**
     * Publish the config, unless the app has one.
     */
    public function publishConfig(): bool
    {
        if ($this->filesystem->exists($this->config())) {
            return false;
        }

        $this->filesystem->ensureDirectoryExists(dirname($this->config()));

        return $this->filesystem->copy(__DIR__.'/../config/mail_components.php', $this->config());
    }

    /**
     * Copy a component, returning the existing files it kept.
     *
     * @return list<string>
     *
     * @throws FileNotFoundException
     */
    public function publish(string $view, bool $force = false): array
    {
        $kept = [];

        foreach ($this->files($view) as $copy => $file) {
            if (! $force && $this->filesystem->exists($copy)) {
                $kept[] = $copy;

                continue;
            }

            $this->filesystem->ensureDirectoryExists(dirname($copy));
            $this->filesystem->put($copy, str_replace(
                ['namespace '.Str::beforeLast($this->original($view), '\\').';', "view('mail-components::$view')"],
                ['namespace '.self::APP.';', "view('components.mail.$view')"],
                $this->filesystem->get($file),
            ));
        }

        $this->swap($this->original($view), $this->copy($view));

        return $kept;
    }

    /**
     * Switch back to the component of the package.
     *
     * @throws FileNotFoundException
     */
    public function restore(string $view, bool $delete = false): void
    {
        $this->swap($this->copy($view), $this->original($view));

        if ($delete) {
            $this->filesystem->delete(array_keys($this->files($view)));
        }
    }

    /**
     * Whether the app's config names the copy of a component.
     */
    public function uses(string $view): bool
    {
        return $this->filesystem->exists($this->config())
            && preg_match($this->pattern($this->copy($view)), $this->filesystem->get($this->config())) === 1;
    }

    /**
     * Path of the app's config.
     */
    public function config(): string
    {
        return config_path('mail_components.php');
    }

    /**
     * Class name of a component in the package.
     */
    private function original(string $view): string
    {
        $class = Str::studly($view);

        return self::PACKAGE."\\$class\\View\\Components\\$class";
    }

    /**
     * Replace a class the app's config names.
     *
     * @throws FileNotFoundException
     */
    private function swap(string $from, string $to): void
    {
        if (! $this->filesystem->exists($this->config())) {
            return;
        }

        $config = $this->filesystem->get($this->config());
        $swapped = (string) preg_replace_callback($this->pattern($from), fn (): string => $to, $config);

        if ($swapped !== $config) {
            $this->filesystem->put($this->config(), $swapped);
        }
    }

    /**
     * Pattern finding a class, but not longer names.
     */
    private function pattern(string $class): string
    {
        return '/(?<!\w)'.preg_quote($class, '/').'(?![\w\\\\])/';
    }
}
