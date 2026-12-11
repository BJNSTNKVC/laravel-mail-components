<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Tests\Feature\View\Components\Mail;

use Bjnstnkvc\MailComponents\Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class SubcopyTest extends TestCase
{
    #[Test]
    public function it_renders_a_subcopy(): void
    {
        $this->blade('<x-mail::subcopy>Lorem ipsum</x-mail::subcopy>')
            ->assertSee('class="subcopy"', false)
            ->assertSee('Lorem ipsum');
    }

    #[Test]
    public function it_renders_a_custom_background(): void
    {
        $this->blade('<x-mail::subcopy background="#ffffff" />')
            ->assertSee('bgcolor="#ffffff"', false)
            ->assertSee('background-color: #ffffff', false);
    }
}
