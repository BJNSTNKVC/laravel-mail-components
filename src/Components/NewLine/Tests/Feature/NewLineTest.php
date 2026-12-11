<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Components\NewLine\Tests\Feature;

use Bjnstnkvc\MailComponents\Tests\Concerns\SendsEmails;
use Bjnstnkvc\MailComponents\Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class NewLineTest extends TestCase
{
    use SendsEmails;

    #[Test]
    public function it_renders_a_new_line(): void
    {
        $this->blade('<x-email::new-line />')
            ->assertSee('height="16"', false)
            ->assertSee('mso-line-height-rule: exactly; font-size: 16px; line-height: 16px;', false);
    }

    #[Test]
    public function it_is_silent_in_screen_readers(): void
    {
        $this->blade('<x-email::new-line />')->assertSee('aria-hidden="true"', false);
    }

    #[Test]
    public function it_renders_a_custom_height(): void
    {
        $this->blade('<x-email::new-line height="32" />')
            ->assertSee('height="32"', false)
            ->assertSee('font-size: 32px; line-height: 32px;', false);
    }

    #[Test]
    public function it_renders_a_custom_background(): void
    {
        $this->blade('<x-email::new-line background="#ffffff" />')
            ->assertSee('bgcolor="#ffffff"', false)
            ->assertSee('background-color: #ffffff;', false);
    }

    #[Test]
    public function it_breaks_a_line_of_text(): void
    {
        $this->assertSame("Lorem\nipsum", $this->text('Lorem <x-email::new-line /> ipsum'));
    }
}
