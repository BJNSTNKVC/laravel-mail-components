<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Tests\Feature\View\Components\Mail;

use Bjnstnkvc\MailComponents\Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class HeaderTest extends TestCase
{
    #[Test]
    public function it_renders_a_header(): void
    {
        $this->blade('<x-mail::header>Lorem ipsum</x-mail::header>')
            ->assertSee('class="header"', false)
            ->assertSee('Lorem ipsum');
    }

    #[Test]
    public function it_links_the_logo_to_the_app(): void
    {
        $this->blade('<x-mail::header app-url="https://example.com" />')
            ->assertSee('<a href="https://example.com">', false);
    }

    #[Test]
    public function it_renders_a_custom_logo(): void
    {
        config(['app.name' => 'Freddie']);

        $this->blade('<x-mail::header logo="https://example.com/logo.png" width="120" height="50" />')
            ->assertSee('src="https://example.com/logo.png" alt="Freddie logo" width="120" height="50"', false);
    }

    #[Test]
    public function it_hides_the_logo(): void
    {
        $this->blade('<x-mail::header show-logo="false">Lorem ipsum</x-mail::header>')
            ->assertDontSee('<img', false)
            ->assertSee('Lorem ipsum');
    }
}
