<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Tests\Feature\Console\Commands;

use Bjnstnkvc\MailComponents\Components\Button\View\Components\Button;
use Orchestra\Testbench\Attributes\WithConfig;
use PHPUnit\Framework\Attributes\Test;

class PublishesComponentsTest extends TestCase
{
    #[Test]
    public function it_publishes_the_config_when_the_app_has_none(): void
    {
        $config = $this->package('config/mail_components.php');

        $this->command('mail-components:publish', ['component' => ['Button']])
            ->expectsOutput('Published the config to config/mail_components.php.')
            ->expectsOutput('Successfully published Button component!')
            ->assertSuccessful();

        $this->assertStringContainsString('use App\View\Components\Mail\Button;', $this->read('config/mail_components.php'));
        $this->assertSame($config, $this->package('config/mail_components.php'));
    }

    #[Test]
    public function it_publishes_every_component(): void
    {
        $this->command('mail-components:publish')->assertSuccessful();

        /** @var array<string, class-string> $components */
        $components = config('mail_components.components');

        foreach ($components as $view => $class) {
            $name = class_basename($class);

            $this->assertContains("app/View/Components/Mail/$name.php", $this->files());
            $this->assertContains("resources/views/components/mail/$view.blade.php", $this->files());
            $this->assertContains("resources/views/components/mail/text/$view.blade.php", $this->files());
            $this->assertStringContainsString("use App\View\Components\Mail\\$name;", $this->read('config/mail_components.php'));
        }

        $this->assertCount(count($components) * 3 + 1, $this->files());
        $this->assertStringNotContainsString('Bjnstnkvc', $this->read('config/mail_components.php'));
    }

    #[Test]
    #[WithConfig('mail_components.components', ['button' => Button::class], defer: false)]
    public function it_publishes_only_the_components_the_config_lists(): void
    {
        $this->command('mail-components:publish')->assertSuccessful();

        $this->assertContains('app/View/Components/Mail/Button.php', $this->files());
        $this->assertNotContains('app/View/Components/Mail/Table.php', $this->files());
    }

    #[Test]
    public function it_publishes_only_the_given_components(): void
    {
        $this->command('mail-components:publish', ['component' => ['Header', 'NewLine', 'new-line']])
            ->expectsOutput('Successfully published Header component!')
            ->expectsOutput('Successfully published NewLine component!')
            ->doesntExpectOutputToContain('Kept')
            ->assertSuccessful();

        $this->assertEqualsCanonicalizing([
            'app/View/Components/Mail/Header.php',
            'app/View/Components/Mail/NewLine.php',
            'config/mail_components.php',
            'resources/views/components/mail/header.blade.php',
            'resources/views/components/mail/new-line.blade.php',
            'resources/views/components/mail/text/header.blade.php',
            'resources/views/components/mail/text/new-line.blade.php',
        ], $this->files());

        $this->assertStringContainsString('use Bjnstnkvc\MailComponents\Components\Footer\View\Components\Footer;', $this->read('config/mail_components.php'));
    }

    #[Test]
    public function it_publishes_nothing_when_a_name_is_unknown(): void
    {
        $this->command('mail-components:publish', ['component' => ['Button', 'Lorem']])
            ->expectsOutput('There is no component named Lorem.')
            ->assertExitCode(2);

        $this->assertSame([], $this->files());
    }

    #[Test]
    public function it_points_the_copied_class_at_the_copied_view(): void
    {
        $this->command('mail-components:publish', ['component' => ['Button']])->assertSuccessful();

        $class = $this->read('app/View/Components/Mail/Button.php');

        $this->assertStringContainsString('namespace App\View\Components\Mail;', $class);
        $this->assertStringContainsString("view('components.mail.button')", $class);
        $this->assertSame($this->package('Components/Button/resources/views/button.blade.php'), $this->read('resources/views/components/mail/button.blade.php'));
        $this->assertSame($this->package('Components/Button/resources/views/text/button.blade.php'), $this->read('resources/views/components/mail/text/button.blade.php'));
    }

    #[Test]
    public function it_leaves_the_copies_of_other_packages_alone(): void
    {
        $this->write('app/View/Components/Form/Button.php', 'form');
        $this->write('resources/views/components/form/button.blade.php', 'form');

        $this->command('mail-components:publish', ['component' => ['Button'], '--force' => true])->assertSuccessful();

        $this->assertSame('form', $this->read('app/View/Components/Form/Button.php'));
        $this->assertSame('form', $this->read('resources/views/components/form/button.blade.php'));
    }

    #[Test]
    public function it_keeps_the_copies_an_app_already_has(): void
    {
        $this->write('app/View/Components/Mail/Button.php', 'customised');

        $this->command('mail-components:publish', ['component' => ['Button']])
            ->expectsOutput('Kept app/View/Components/Mail/Button.php. Use --force to overwrite it.')
            ->doesntExpectOutputToContain('button.blade.php')
            ->expectsOutput('Successfully published Button component!')
            ->assertSuccessful();

        $this->assertSame('customised', $this->read('app/View/Components/Mail/Button.php'));
        $this->assertContains('resources/views/components/mail/button.blade.php', $this->files());
        $this->assertStringContainsString('use App\View\Components\Mail\Button;', $this->read('config/mail_components.php'));
    }

    #[Test]
    public function it_overwrites_the_copies_when_forced(): void
    {
        $this->write('app/View/Components/Mail/Button.php', 'customised');
        $this->write('resources/views/components/mail/button.blade.php', 'customised');

        $this->command('mail-components:publish', ['component' => ['Button'], '--force' => true])
            ->doesntExpectOutputToContain('Kept')
            ->assertSuccessful();

        $this->assertStringContainsString('namespace App\View\Components\Mail;', $this->read('app/View/Components/Mail/Button.php'));
        $this->assertSame($this->package('Components/Button/resources/views/button.blade.php'), $this->read('resources/views/components/mail/button.blade.php'));
    }

    #[Test]
    public function it_says_how_to_use_a_copy_the_config_leaves_out(): void
    {
        $this->write('config/mail_components.php', '<?php return [];');

        $this->command('mail-components:publish', ['component' => ['Button']])
            ->expectsOutput('To use the copy, add App\View\Components\Mail\Button to the components in config/mail_components.php.')
            ->doesntExpectOutput('Successfully published Button component!')
            ->assertSuccessful();

        $this->assertSame('<?php return [];', $this->read('config/mail_components.php'));
    }

    #[Test]
    public function it_clears_the_emails_compiled_before(): void
    {
        $this->blade('<x-email::hero button="Open" button-url="https://example.com" />');
        $this->assertNotSame(0, $this->compiled());

        $this->command('mail-components:publish', ['component' => ['Button']])->assertSuccessful();

        $this->assertSame(0, $this->compiled());
    }
}
