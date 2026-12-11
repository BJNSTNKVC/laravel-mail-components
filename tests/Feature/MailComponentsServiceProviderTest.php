<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Tests\Feature;

use Bjnstnkvc\MailComponents\MailComponentsServiceProvider;
use Bjnstnkvc\MailComponents\Tests\TestCase;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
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
            $this->assertTrue(View::exists('mail-components::mail.'.$alias), sprintf('View [%s] was not found.', $alias));
        }
    }

    #[Test]
    public function it_registers_every_configured_component(): void
    {
        $aliases = Blade::getClassComponentAliases();

        foreach ($this->components() as $alias => $class) {
            $this->assertSame($class, $aliases['mail::'.$alias] ?? null);
        }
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
