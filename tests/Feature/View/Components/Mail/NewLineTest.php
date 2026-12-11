<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Tests\Feature\View\Components\Mail;

use Bjnstnkvc\MailComponents\Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class NewLineTest extends TestCase
{
    #[Test]
    public function it_renders_a_new_line(): void
    {
        $this->blade('<x-mail::new-line />')
            ->assertSee('height="16"', false)
            ->assertSee('font-size:16px; line-height:16px;', false)
            ->assertDontSee('<table>', false);
    }

    #[Test]
    public function it_renders_a_custom_height(): void
    {
        $this->blade('<x-mail::new-line height="32" />')
            ->assertSee('height="32"', false)
            ->assertSee('font-size:32px; line-height:32px;', false);
    }

    #[Test]
    public function it_renders_as_a_table(): void
    {
        $this->blade('<x-mail::new-line as-table="true" />')->assertSeeInOrder(['<table>', '<tr>', '</tr>', '</table>'], false);
    }

    #[Test]
    public function it_renders_a_custom_background(): void
    {
        $this->blade('<x-mail::new-line background="#ffffff" />')->assertSee('background-color:#ffffff;', false);
    }
}
