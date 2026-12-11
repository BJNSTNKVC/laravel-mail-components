<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Components\Content\Tests\Feature;

use Bjnstnkvc\MailComponents\Tests\Concerns\SendsEmails;
use Bjnstnkvc\MailComponents\Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class ContentTest extends TestCase
{
    use SendsEmails;

    #[Test]
    public function it_renders_the_content(): void
    {
        $this->blade('<x-email::content>Lorem ipsum</x-email::content>')
            ->assertSee('class="content"', false)
            ->assertSee('Lorem ipsum')
            ->assertDontSee('bgcolor', false);
    }

    #[Test]
    public function it_renders_a_custom_background(): void
    {
        $this->blade('<x-email::content background="#ffffff" />')
            ->assertSee('bgcolor="#ffffff"', false)
            ->assertSee('background-color: #ffffff', false)
            ->assertDontSee('url(', false);
    }

    #[Test]
    public function it_lets_a_style_attribute_override_its_own(): void
    {
        $this->blade('<x-email::content style="font-size: 14px" />')->assertSee('font-size: 16px; font-size: 14px;', false);
    }

    #[Test]
    public function it_renders_its_slot_as_text(): void
    {
        $this->assertSame("Lorem\n\nIpsum", $this->text('<x-email::content>Lorem</x-email::content><x-email::content>Ipsum</x-email::content>'));
    }
}
