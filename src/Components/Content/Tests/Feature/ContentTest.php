<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Components\Content\Tests\Feature;

use Bjnstnkvc\MailComponents\Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class ContentTest extends TestCase
{
    #[Test]
    public function it_renders_the_content(): void
    {
        $this->blade('<x-email::content>Lorem ipsum</x-email::content>')
            ->assertSee('class="content"', false)
            ->assertSee('Lorem ipsum');
    }

    #[Test]
    public function it_renders_a_custom_background(): void
    {
        $this->blade('<x-email::content background="#ffffff" />')
            ->assertSee('bgcolor="#ffffff"', false)
            ->assertSee('background-color: #ffffff', false);
    }
}
