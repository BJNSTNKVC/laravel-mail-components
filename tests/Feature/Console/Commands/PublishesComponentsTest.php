<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Tests\Feature\Console\Commands;

use Illuminate\Support\Facades\File;
use PHPUnit\Framework\Attributes\Test;

class PublishesComponentsTest extends TestCase
{
    #[Test]
    public function it_publishes_every_component(): void
    {
        $this->command('components:publish')
            ->expectsOutput('Successfully published Button component class!')
            ->assertSuccessful();

        /** @var array<string, class-string> $components */
        $components = config('mail_components.components');

        foreach ($components as $view => $class) {
            $name = class_basename($class);

            $this->assertFileExists($this->publisher->publishClass($name));
            $this->assertFileExists($this->publisher->publishView($view));
            $this->assertStringContainsString('use App\View\Components\Form\\'.$name.';', $this->publishedConfig());
        }

        $this->assertStringNotContainsString('Bjnstnkvc\MailComponents\Components', $this->publishedConfig());
    }

    #[Test]
    public function it_publishes_only_the_given_components(): void
    {
        $this->command('components:publish', ['component' => ['Header', 'NewLine']])
            ->expectsOutput('Successfully published Header component class!')
            ->expectsOutput('Successfully published NewLine component class!')
            ->assertSuccessful();

        $this->assertFileExists($this->publisher->publishClass('Header'));
        $this->assertFileExists($this->publisher->publishView('new-line'));
        $this->assertFileDoesNotExist($this->publisher->publishClass('Footer'));
        $this->assertStringContainsString('use App\View\Components\Form\NewLine;', $this->publishedConfig());
        $this->assertStringContainsString('use Bjnstnkvc\MailComponents\Components\Footer\View\Components\Footer;', $this->publishedConfig());
    }

    #[Test]
    public function it_points_the_published_class_at_the_published_view(): void
    {
        $this->command('components:publish', ['component' => ['Button']])->assertSuccessful();

        $class = File::get($this->publisher->publishClass('Button'));

        $this->assertStringContainsString('namespace App\View\Components\Form;', $class);
        $this->assertStringContainsString("view('components.mail.button')", $class);
        $this->assertFileEquals($this->publisher->getView('button'), $this->publisher->publishView('button'));
    }

    #[Test]
    public function it_keeps_an_already_published_component(): void
    {
        $this->command('components:publish', ['component' => ['Button']])->assertSuccessful();

        File::put($this->publisher->publishClass('Button'), 'customised');

        $this->command('components:publish', ['component' => ['Button']])
            ->expectsOutput('File Button.php already exists!')
            ->doesntExpectOutput('Successfully published Button component class!')
            ->assertSuccessful();

        $this->assertStringEqualsFile($this->publisher->publishClass('Button'), 'customised');
    }

    #[Test]
    public function it_overwrites_an_already_published_component_when_forced(): void
    {
        $this->command('components:publish', ['component' => ['Button']])->assertSuccessful();

        File::put($this->publisher->publishClass('Button'), 'customised');
        File::put($this->publisher->publishView('button'), 'customised');

        $this->command('components:publish', ['component' => ['Button'], '--force' => true])
            ->expectsOutput('Successfully published Button component class!')
            ->assertSuccessful();

        $this->assertStringContainsString('namespace App\View\Components\Form;', File::get($this->publisher->publishClass('Button')));
        $this->assertFileEquals($this->publisher->getView('button'), $this->publisher->publishView('button'));
    }
}
