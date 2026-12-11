<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Tests\Feature;

use Bjnstnkvc\MailComponents\Components\Button\View\Components\Button;
use Bjnstnkvc\MailComponents\MailComponentsServiceProvider;
use Bjnstnkvc\MailComponents\Tests\TestCase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\View;
use Orchestra\Testbench\Attributes\WithConfig;
use PHPUnit\Framework\Attributes\Test;

class MailComponentsServiceProviderTest extends TestCase
{
    #[Test]
    public function it_registers_the_service_provider(): void
    {
        $this->assertNotNull($this->app);
        $this->assertArrayHasKey(MailComponentsServiceProvider::class, $this->app->getLoadedProviders());
    }

    #[Test]
    public function it_loads_every_component_view(): void
    {
        foreach (array_keys($this->components()) as $alias) {
            $this->assertTrue(View::exists('mail-components::'.$alias), sprintf('View [%s] was not found.', $alias));
        }
    }

    #[Test]
    public function it_loads_the_component_translations(): void
    {
        $this->assertSame(':app logo', __('mail-components::header.logo'));
    }

    #[Test]
    public function it_publishes_the_component_translations(): void
    {
        $this->beforeApplicationDestroyed(function (): void {
            File::deleteDirectory(lang_path('vendor/mail-components'));
        });

        Artisan::call('vendor:publish', ['--tag' => 'mail-lang']);

        foreach (['footer', 'header'] as $file) {
            $this->assertFileEquals(__DIR__."/../../src/lang/en/$file.php", lang_path("vendor/mail-components/en/$file.php"));
        }
    }

    #[Test]
    public function it_registers_every_configured_component(): void
    {
        $aliases = Blade::getClassComponentAliases();

        foreach ($this->components() as $alias => $class) {
            $this->assertSame($class, $aliases['email::'.$alias] ?? null);
            $this->assertSame($class, $aliases['mail-components::'.$alias] ?? null);
        }
    }

    #[Test]
    #[WithConfig('mail_components.prefix', 'acme', defer: false)]
    #[WithConfig('mail_components.separator', '-', defer: false)]
    public function it_registers_components_with_the_configured_prefix_and_separator(): void
    {
        $aliases = Blade::getClassComponentAliases();

        $this->assertSame(Button::class, $aliases['acme-button'] ?? null);
        $this->assertSame(Button::class, $aliases['mail-components::button'] ?? null);
        $this->assertArrayNotHasKey('email::button', $aliases);
    }

    #[Test]
    #[WithConfig('mail_components.prefix', 'mail', defer: false)]
    public function it_keeps_the_tags_of_laravel_free(): void
    {
        $aliases = Blade::getClassComponentAliases();

        $this->assertSame(Button::class, $aliases['email::button'] ?? null);
        $this->assertSame([], array_filter(array_keys($aliases), fn (int|string $alias): bool => str_starts_with((string) $alias, 'mail::')));
    }

    #[Test]
    #[WithConfig('mail_components.theme', ['primary' => '#4f46e5', 'dark' => ['primary' => '#818cf8'], 'buttons' => ['accent' => ['background' => '#be185d']]], defer: false)]
    public function it_keeps_the_theme_values_an_app_leaves_out(): void
    {
        $this->assertSame('#4f46e5', config('mail_components.theme.primary'));
        $this->assertSame('#ffffff', config('mail_components.theme.surface'));
        $this->assertSame('#be185d', config('mail_components.theme.buttons.accent.background'));
        $this->assertSame('#0f7bb9', config('mail_components.theme.buttons.blue.background'));
        $this->assertSame('#818cf8', config('mail_components.theme.dark.primary'));
        $this->assertSame('#1e1e1e', config('mail_components.theme.dark.surface'));
    }

    /**
     * Components listed in the package configuration.
     *
     * @return array<string, class-string>
     */
    private function components(): array
    {
        /** @var array<string, class-string> $components */
        $components = config('mail_components.components');

        $this->assertNotEmpty($components);

        return $components;
    }
}
