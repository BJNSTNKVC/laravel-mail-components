<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Components\Button\Tests\Feature;

use Bjnstnkvc\MailComponents\Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class ButtonTest extends TestCase
{
    #[Test]
    public function it_renders_a_button(): void
    {
        $this->blade('<x-email::button url="https://example.com">Open</x-email::button>')
            ->assertSee('href="https://example.com"', false)
            ->assertSee('class="button btn-black"', false)
            ->assertSee('width: 200px; height: 40px;', false)
            ->assertSee('Open');
    }

    #[Test]
    public function it_renders_the_title_without_a_slot(): void
    {
        $this->blade('<x-email::button url="https://example.com" title="Open" />')->assertSee('Open');
    }

    #[Test]
    public function it_renders_a_custom_size(): void
    {
        $this->blade('<x-email::button url="https://example.com" width="120" height="50" />')
            ->assertSee('width: 120px; height: 50px;', false);
    }

    #[Test]
    public function it_renders_a_custom_color(): void
    {
        $this->blade('<x-email::button url="https://example.com" color="red" />')
            ->assertSee('class="button btn-red"', false);
    }
}
