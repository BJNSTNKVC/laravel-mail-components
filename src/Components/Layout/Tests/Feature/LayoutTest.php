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
    public function it_renders_a_custom_text_color(): void
    {
        $html = (string) $this->blade('<x-email::layout color="#333333" />');

        $this->assertSame(2, substr_count($html, '; color: #333333;'));
    }

    #[Test]
    public function it_follows_the_theme(): void
    {
        config([
            'mail_components.theme.background' => '#eef2ff',
            'mail_components.theme.text' => '#1e1b4b',
            'mail_components.theme.font' => 'Georgia',
        ]);

        $this->blade('<x-email::layout />')
            ->assertSee('bgcolor="#eef2ff"', false)
            ->assertSee('font-family: Georgia, sans-serif; font-size: 16px; line-height: 1.6; color: #1e1b4b;', false);
    }

    #[Test]
    public function it_keeps_the_theme_text_color_without_a_setting_of_its_own(): void
    {
        config(['mail_components.layout' => ['background' => '#ffffff']]);

        $this->blade('<x-email::layout />')->assertSee('color: #000000;', false);
    }

    #[Test]
    public function it_links_a_font_only_when_given(): void
    {
        $this->blade('<x-email::layout />')->assertDontSee('<link', false);

        $this->blade('<x-email::layout font="https://example.com/font.css" />')
            ->assertSee('<link href="https://example.com/font.css" rel="stylesheet">', false);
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
            ->assertDontSee('BlinkMacSystemFont', false);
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
