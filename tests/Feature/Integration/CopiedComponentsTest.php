<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Tests\Feature\Integration;

use Bjnstnkvc\MailComponents\Components\Hero\View\Components\Hero;
use Bjnstnkvc\MailComponents\Components\Layout\View\Components\Layout;
use Bjnstnkvc\MailComponents\MailComponentsServiceProvider;
use Bjnstnkvc\MailComponents\Tests\Concerns\CompilesViewsApart;
use Bjnstnkvc\MailComponents\Tests\Concerns\SendsEmails;
use Bjnstnkvc\MailComponents\Tests\Fixtures\CopiedButton;
use Bjnstnkvc\MailComponents\Tests\TestCase;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\View;
use Orchestra\Testbench\Attributes\WithConfig;
use PHPUnit\Framework\Attributes\Test;

class CopiedComponentsTest extends TestCase
{
    use CompilesViewsApart;
    use SendsEmails;

    #[Test]
    #[WithConfig('mail_components.components', ['hero' => Hero::class, 'button' => CopiedButton::class], defer: false)]
    public function it_uses_a_copied_component_inside_other_components(): void
    {
        $this->blade('<x-email::hero button="Open" button-url="https://example.com" />')
            ->assertSee('Copied button: Open')
            ->assertDontSee('btn-', false);
    }

    #[Test]
    #[WithConfig('mail_components.components', ['layout' => Layout::class, 'hero' => Hero::class, 'button' => CopiedButton::class], defer: false)]
    public function it_reads_a_copied_component_in_the_plain_text_version(): void
    {
        $this->assertSame("Welcome\n\nCopied button: Open", $this->text('<x-email::hero title="Welcome" button="Open" button-url="https://example.com" />'));
    }

    #[Test]
    #[WithConfig('mail_components.components', ['hero' => Hero::class], defer: false)]
    public function it_uses_the_package_components_when_the_config_leaves_them_out(): void
    {
        $this->blade('<x-email::hero button="Open" button-url="https://example.com" />')->assertSee('btn-primary', false);
    }

    #[Test]
    public function it_sends_the_same_email_from_unchanged_copies(): void
    {
        $package = $this->deliver($this->email('fixtures::mail', ['name' => 'John Doe']));

        $this->publish();

        $copied = $this->deliver($this->email('fixtures::mail', ['name' => 'John Doe']));

        $this->assertSame('App\View\Components\Mail\Button', Blade::getClassComponentAliases()['mail-components::button']);
        $this->assertSame($package->getHtmlBody(), $copied->getHtmlBody());
        $this->assertSame($package->getTextBody(), $copied->getTextBody());
    }

    #[Test]
    public function it_reads_the_html_of_a_copy_without_a_text_view(): void
    {
        $this->publish();

        File::put(resource_path('views/components/mail/button.blade.php'), '<p>Changed: {{ $title }}</p>');

        $this->assertSame('Open: https://example.com', $this->text('<x-email::button title="Open" url="https://example.com" />'));

        File::delete(resource_path('views/components/mail/text/button.blade.php'));

        $this->assertSame('Changed: Open', $this->text('<x-email::button title="Open" url="https://example.com" />'));
    }

    /**
     * Copy every component into the app and load it again.
     */
    private function publish(): void
    {
        $this->app?->setBasePath($this->directory.'/app');
        $this->artisan('mail-components:publish');

        // Apps load their classes through Composer.
        foreach (File::files(app_path('View/Components/Mail')) as $file) {
            if (! class_exists('App\View\Components\Mail\\'.$file->getBasename('.php'), false)) {
                require $file->getPathname();
            }
        }

        View::addLocation(resource_path('views'));

        config(['mail_components' => require config_path('mail_components.php')]);

        (new MailComponentsServiceProvider(app()))->boot();
    }
}
