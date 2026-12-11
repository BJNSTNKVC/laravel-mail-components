<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Components\Subcopy\Tests\Feature;

use Bjnstnkvc\MailComponents\Tests\Concerns\SendsEmails;
use Bjnstnkvc\MailComponents\Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class SubcopyTest extends TestCase
{
    use SendsEmails;

    #[Test]
    public function it_renders_a_subcopy(): void
    {
        $this->blade('<x-email::subcopy>Lorem ipsum</x-email::subcopy>')
            ->assertSee('class="subcopy"', false)
            ->assertSee('font-size: 12px;', false)
            ->assertSee('Lorem ipsum');
    }

    #[Test]
    public function it_renders_a_custom_background(): void
    {
        $this->blade('<x-email::subcopy background="#ffffff" />')
            ->assertSee('bgcolor="#ffffff"', false)
            ->assertSee('background-color: #ffffff', false)
            ->assertDontSee('url(', false);
    }

    #[Test]
    public function it_renders_its_slot_as_text(): void
    {
        $this->assertSame("Lorem\n\nIpsum", $this->text('<p>Lorem</p><x-email::subcopy>Ipsum</x-email::subcopy>'));
    }
}
