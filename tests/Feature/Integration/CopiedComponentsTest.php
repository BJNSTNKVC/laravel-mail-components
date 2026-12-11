<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Tests\Feature\Integration;

use Bjnstnkvc\MailComponents\Components\Hero\View\Components\Hero;
use Bjnstnkvc\MailComponents\Components\Layout\View\Components\Layout;
use Bjnstnkvc\MailComponents\Tests\Concerns\CompilesViewsApart;
use Bjnstnkvc\MailComponents\Tests\Concerns\SendsEmails;
use Bjnstnkvc\MailComponents\Tests\Fixtures\CopiedButton;
use Bjnstnkvc\MailComponents\Tests\TestCase;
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
}
