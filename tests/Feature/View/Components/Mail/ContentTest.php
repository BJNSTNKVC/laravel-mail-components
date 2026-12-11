<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Tests\Feature\View\Components\Mail;

use Bjnstnkvc\MailComponents\Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class ContentTest extends TestCase
{
    #[Test]
    public function it_renders_the_content(): void
    {
        $this->blade('<x-mail::content>Lorem ipsum</x-mail::content>')
            ->assertSee('class="content"', false)
            ->assertSee('Lorem ipsum');
    }

    #[Test]
    public function it_renders_a_custom_background(): void
    {
        $this->blade('<x-mail::content background="#ffffff" />')
            ->assertSee('bgcolor="#ffffff"', false)
            ->assertSee('background-color: #ffffff', false);
    }
}
