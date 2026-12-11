<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Tests\Feature\Console\Commands;

use PHPUnit\Framework\Attributes\Test;

class RestoresComponentsTest extends TestCase
{
    #[Test]
    public function it_restores_every_copied_component(): void
    {
        $this->command('mail-components:publish', ['component' => ['Button', 'NewLine']])->assertSuccessful();

        $this->command('mail-components:restore')
            ->expectsOutput('Successfully restored Button component!')
            ->expectsOutput('Successfully restored NewLine component!')
            ->doesntExpectOutput('Successfully restored Table component!')
            ->assertSuccessful();

        $this->assertSame($this->package('config/mail_components.php'), $this->read('config/mail_components.php'));
        $this->assertCount(7, $this->files());
    }

    #[Test]
    public function it_restores_a_component_whose_copy_was_deleted_by_hand(): void
    {
        $this->command('mail-components:publish', ['component' => ['Button']])->assertSuccessful();

        unlink($this->root.'/app/View/Components/Mail/Button.php');
        unlink($this->root.'/resources/views/components/mail/button.blade.php');
        unlink($this->root.'/resources/views/components/mail/text/button.blade.php');

        $this->command('mail-components:restore')
            ->expectsOutput('Successfully restored Button component!')
            ->assertSuccessful();

        $this->assertSame($this->package('config/mail_components.php'), $this->read('config/mail_components.php'));
    }

    #[Test]
    public function it_has_nothing_to_restore_without_copies(): void
    {
        $this->command('mail-components:restore')
            ->expectsOutput('There are no copied components to restore.')
            ->assertSuccessful();

        $this->assertSame([], $this->files());
    }

    #[Test]
    public function it_restores_only_the_given_components(): void
    {
        $this->command('mail-components:publish', ['component' => ['Header', 'Footer']])->assertSuccessful();

        $this->command('mail-components:restore', ['component' => ['Header', 'Table']])
            ->expectsOutput('Successfully restored Header component!')
            ->expectsOutput('The Table component has no copy to restore.')
            ->doesntExpectOutput('Successfully restored Footer component!')
            ->assertSuccessful();

        $this->assertStringContainsString('use Bjnstnkvc\MailComponents\Components\Header\View\Components\Header;', $this->read('config/mail_components.php'));
        $this->assertStringContainsString('use App\View\Components\Mail\Footer;', $this->read('config/mail_components.php'));
    }

    #[Test]
    public function it_restores_nothing_when_a_name_is_unknown(): void
    {
        $this->command('mail-components:publish', ['component' => ['Button']])->assertSuccessful();

        $this->command('mail-components:restore', ['component' => ['Button', 'Lorem', 'Ipsum']])
            ->expectsOutput('There is no component named Lorem, Ipsum.')
            ->assertExitCode(2);

        $this->assertStringContainsString('use App\View\Components\Mail\Button;', $this->read('config/mail_components.php'));
    }

    #[Test]
    public function it_deletes_the_copies_when_asked(): void
    {
        $this->command('mail-components:publish', ['component' => ['Button']])->assertSuccessful();

        $this->command('mail-components:restore', ['--delete' => true])
            ->expectsOutput('Successfully restored Button component!')
            ->assertSuccessful();

        $this->assertSame(['config/mail_components.php'], $this->files());
        $this->assertSame($this->package('config/mail_components.php'), $this->read('config/mail_components.php'));
    }

    #[Test]
    public function it_deletes_copies_restored_before(): void
    {
        $this->command('mail-components:publish', ['component' => ['Button']])->assertSuccessful();
        $this->command('mail-components:restore')->assertSuccessful();
        $this->command('mail-components:restore', ['--delete' => true])->assertSuccessful();

        $this->assertSame(['config/mail_components.php'], $this->files());
    }

    #[Test]
    public function it_deletes_the_copies_of_an_app_without_a_config(): void
    {
        $this->write('app/View/Components/Mail/Button.php', 'customised');

        $this->command('mail-components:restore', ['--delete' => true])
            ->expectsOutput('Successfully restored Button component!')
            ->assertSuccessful();

        $this->assertSame([], $this->files());
    }

    #[Test]
    public function it_clears_the_emails_compiled_before(): void
    {
        $this->command('mail-components:publish', ['component' => ['Button']])->assertSuccessful();

        $this->blade('<x-email::hero button="Open" button-url="https://example.com" />');
        $this->assertNotSame(0, $this->compiled());

        $this->command('mail-components:restore')->assertSuccessful();

        $this->assertSame(0, $this->compiled());
    }
}
