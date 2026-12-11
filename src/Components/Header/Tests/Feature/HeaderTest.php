<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Components\Header\Tests\Feature;

use Bjnstnkvc\MailComponents\Tests\Concerns\SendsEmails;
use Bjnstnkvc\MailComponents\Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class HeaderTest extends TestCase
{
    use SendsEmails;

    #[Test]
    public function it_renders_a_header(): void
    {
        $this->blade('<x-email::header>Lorem ipsum</x-email::header>')
            ->assertSee('class="header"', false)
            ->assertSee('Lorem ipsum');
    }

    #[Test]
    public function it_links_the_logo_to_the_app(): void
    {
        $this->blade('<x-email::header app-url="https://example.com" />')
            ->assertSee('href="https://example.com"', false);
    }

    #[Test]
    public function it_renders_a_custom_logo(): void
    {
        config(['app.name' => 'Freddie']);

        $this->blade('<x-email::header logo="https://example.com/logo.png" width="120" height="50" />')
            ->assertSeeInOrder(['src="https://example.com/logo.png"', 'alt="Freddie logo"', 'width="120"', 'height="50"'], false);
    }

    #[Test]
    public function it_translates_the_logo_description(): void
    {
        config(['app.name' => 'Freddie']);

        $this->translate('es', ['header.logo' => 'Logotipo de :app']);

        $this->blade('<x-email::header logo="https://example.com/logo.png" />')->assertSee('alt="Logotipo de Freddie"', false);
    }

    #[Test]
    public function it_hides_the_logo(): void
    {
        $this->blade('<x-email::header show-logo="false">Lorem ipsum</x-email::header>')
            ->assertDontSee('<img', false)
            ->assertSee('Lorem ipsum');
    }

    #[Test]
    public function it_renders_the_app_as_text(): void
    {
        config(['app.name' => 'Freddie']);

        $this->assertSame("Freddie: https://example.com\n\nLorem ipsum", $this->text('<x-email::header app-url="https://example.com">Lorem ipsum</x-email::header>'));
        $this->assertSame('Lorem ipsum', $this->text('<x-email::header show-logo="false">Lorem ipsum</x-email::header>'));
    }
}
