<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Components\Layout\Tests\Feature;

use Bjnstnkvc\MailComponents\Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class LayoutTest extends TestCase
{
    #[Test]
    public function it_renders_a_layout(): void
    {
        $this->blade('<x-email::layout title="Welcome">Lorem ipsum</x-email::layout>')
            ->assertSee('<title>Welcome</title>', false)
            ->assertSee('Lorem ipsum');
    }

    #[Test]
    public function it_renders_a_custom_background(): void
    {
        $html = (string) $this->blade('<x-email::layout background="#ffffff" />');

        $this->assertSame(2, substr_count($html, 'bgcolor="#ffffff"'));
        $this->assertSame(2, substr_count($html, 'background-color: #ffffff;'));
    }

    #[Test]
    public function it_shares_its_font_family_with_the_components_inside(): void
    {
        $this->blade(<<<'BLADE'
            <x-email::layout font-family="Georgia">
                <x-email::content>Lorem ipsum</x-email::content>
                <x-email::footer />
            </x-email::layout>
            BLADE)
            ->assertSee('font-family: Georgia, sans-serif;', false)
            ->assertDontSee('font-family: Roboto', false);
    }

    #[Test]
    public function it_keeps_component_styles_out_of_the_head(): void
    {
        $html = (string) $this->blade('<x-email::layout />');

        $this->assertStringContainsString('@media', $html);
        $this->assertStringNotContainsString('.button', $html);
        $this->assertStringNotContainsString('font-family', strstr($html, '<body', true) ?: $html);
    }
}
