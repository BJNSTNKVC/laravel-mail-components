<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Tests\Feature\Console\Commands;

use PHPUnit\Framework\Attributes\Test;

class RestoresComponentsTest extends TestCase
{
    #[Test]
    public function it_restores_every_published_component(): void
    {
        $this->command('components:publish', ['component' => ['Button', 'NewLine']])->assertSuccessful();

        $this->command('components:restore')
            ->expectsOutput('Successfully restored Button component class!')
            ->expectsOutput('Successfully restored NewLine component class!')
            ->doesntExpectOutput('Successfully restored Table component class!')
            ->assertSuccessful();

        $this->assertFileEquals($this->packageConfigPath(), $this->publisher->configPath);
        $this->assertFileExists($this->publisher->publishClass('Button'));
        $this->assertFileExists($this->publisher->publishView('new-line'));
    }

    #[Test]
    public function it_restores_only_the_given_components(): void
    {
        $this->command('components:publish', ['component' => ['Header', 'Footer']])->assertSuccessful();

        $this->command('components:restore', ['component' => ['Header']])
            ->expectsOutput('Successfully restored Header component class!')
            ->doesntExpectOutput('Successfully restored Footer component class!')
            ->assertSuccessful();

        $this->assertStringContainsString('use Bjnstnkvc\MailComponents\Components\Header\View\Components\Header;', $this->publishedConfig());
        $this->assertStringContainsString('use App\View\Components\Form\Footer;', $this->publishedConfig());
    }

    #[Test]
    public function it_deletes_the_published_files_when_asked(): void
    {
        $this->command('components:publish', ['component' => ['Button']])->assertSuccessful();

        $this->command('components:restore', ['component' => ['Button'], '--delete' => true])
            ->expectsOutput('Successfully restored Button component class!')
            ->assertSuccessful();

        $this->assertFileDoesNotExist($this->publisher->publishClass('Button'));
        $this->assertFileDoesNotExist($this->publisher->publishView('button'));
        $this->assertFileEquals($this->packageConfigPath(), $this->publisher->configPath);
    }
}
