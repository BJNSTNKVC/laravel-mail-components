<?php

namespace Bjnstnkvc\MailComponents;

use Bjnstnkvc\MailComponents\Console\Commands\InstallsComponents;
use Bjnstnkvc\MailComponents\Console\Commands\PublishesComponents;
use Bjnstnkvc\MailComponents\Console\Commands\RestoresComponents;
use Bjnstnkvc\MailComponents\Helpers\MarkdownTheme;
use Bjnstnkvc\MailComponents\Helpers\NotificationMarkdown;
use Bjnstnkvc\MailComponents\Helpers\PlainTextPart;
use Illuminate\Mail\Events\MessageSending;
use Illuminate\Mail\Markdown;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class MailComponentsServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton(PlainTextPart::class);

        // Notifications switch to the components' template while the config says so.
        $this->app->extend(Markdown::class, NotificationMarkdown::from(...));

        if ($this->app->runningInConsole()) {
            $this->commands([
                InstallsComponents::class,
                PublishesComponents::class,
                RestoresComponents::class,
            ]);
        }
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $this->bootConfigs();
        $this->bootResources();
        $this->bootBladeComponents();
        $this->bootPlainText();
        $this->bootPublishing();
    }

    /**
     * Boot all config files.
     */
    private function bootConfigs(): void
    {
        $this->mergeConfigFrom(__DIR__.'/config/mail_components.php', 'mail_components');

        // Laravel merges only the first level, so a theme setting a few values would lose the rest.
        config(['mail_components.theme' => array_replace_recursive(
            $this->packageConfig()['theme'],
            config()->array('mail_components.theme'),
        )]);
    }

    /**
     * Boot the component views, translations and markdown theme.
     */
    private function bootResources(): void
    {
        $this->loadViewsFrom([
            __DIR__.'/resources/views',
            ...glob(__DIR__.'/Components/*/resources/views', GLOB_ONLYDIR) ?: [],
        ], 'mail-components');

        $this->loadTranslationsFrom(__DIR__.'/lang', 'mail-components');

        View::composer('mail::layout', MarkdownTheme::class);
    }

    /**
     * Boot all Blade components.
     */
    private function bootBladeComponents(): void
    {
        /** @var array<string, class-string> $components */
        $components = config('mail_components.components') ?: [];

        foreach ($components as $alias => $class) {
            Blade::component($class, $this->tagPrefix().$alias);
        }

        // Components use each other through these aliases, whatever the app configures.
        foreach ([...$this->packageConfig()['components'], ...$components] as $alias => $class) {
            Blade::component($class, 'mail-components::'.$alias);
        }
    }

    /**
     * Boot the plain-text version of sent emails.
     */
    private function bootPlainText(): void
    {
        View::composer('*', PlainTextPart::class);

        // The instance is looked up late, as Octane swaps the app behind the event dispatcher.
        Event::listen(MessageSending::class, fn (MessageSending $event) => app(PlainTextPart::class)->handle($event));
    }

    /**
     * Tag prefix, kept clear of Laravel's own mail components.
     */
    private function tagPrefix(): string
    {
        /** @var string|null $prefix */
        $prefix = config('mail_components.prefix');

        /** @var string|null $separator */
        $separator = config('mail_components.separator');

        return str_starts_with($prefix.$separator, 'mail::') ? 'email::' : $prefix.$separator;
    }

    /**
     * Config the package ships, without the app's changes.
     *
     * @return array{components: array<string, class-string>, theme: array<string, mixed>}
     */
    private function packageConfig(): array
    {
        /** @var array{components: array<string, class-string>, theme: array<string, mixed>} $config */
        $config = require __DIR__.'/config/mail_components.php';

        return $config;
    }

    /**
     * Boot all publishable files.
     */
    private function bootPublishing(): void
    {
        $this->publishes([
            __DIR__.'/config/mail_components.php' => config_path('mail_components.php'),
        ], 'mail-config');

        $this->publishes([
            __DIR__.'/lang' => $this->app->langPath('vendor/mail-components'),
        ], 'mail-lang');
    }
}
