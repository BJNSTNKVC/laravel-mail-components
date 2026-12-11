<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Components\Content\Tests\Feature;

use Bjnstnkvc\MailComponents\Tests\Concerns\ChecksEmailClientRules;
use Bjnstnkvc\MailComponents\Tests\Concerns\SendsEmails;
use Bjnstnkvc\MailComponents\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class ContentTest extends TestCase
{
    use ChecksEmailClientRules;
    use SendsEmails;

    #[Test]
    public function it_renders_the_content(): void
    {
        $this->blade('<x-email::content><p>Lorem ipsum</p></x-email::content>')
            ->assertSeeInOrder(['class="content"', 'role="presentation"', 'align="center"', 'padding: 8px 16px;', '<p>Lorem ipsum</p>'], false)
            ->assertDontSee('bgcolor', false);
    }

    #[Test]
    public function it_escapes_text_but_not_its_slot(): void
    {
        $this->blade('<x-email::content>{{ $name }} <strong>Doe</strong></x-email::content>', ['name' => '<b>John</b>'])
            ->assertSee('&lt;b&gt;John&lt;/b&gt; <strong>Doe</strong>', false);
    }

    #[Test]
    public function it_gives_its_attributes_to_the_table(): void
    {
        $html = (string) $this->blade('<x-email::content id="intro" class="custom" style="font-size: 14px;">Lorem ipsum</x-email::content>');

        $this->assertMatchesRegularExpression('/<table\s+class="content custom" style="[^"]*font-size: 16px; font-size: 14px;" id="intro"/', $html);
        $this->assertFollowsEmailClientRules($html);
    }

    #[Test]
    public function it_breaks_words_too_long_for_the_screen(): void
    {
        $this->blade('<x-email::content>Lorem ipsum</x-email::content>')->assertSee('word-break: break-word;', false);
    }

    #[Test]
    public function it_uses_the_font_of_the_layout(): void
    {
        $this->blade('<x-email::layout font-family="Georgia"><x-email::content>Lorem ipsum</x-email::content></x-email::layout>')
            ->assertSee('padding: 8px 16px; font-family: Georgia, sans-serif;', false);
    }

    #[Test]
    public function it_takes_its_background_from_the_config(): void
    {
        config(['mail_components.content.background' => 'surface']);

        $this->blade('<x-email::content />')
            ->assertSee('bgcolor="#ffffff"', false)
            ->assertSee('background-color: #ffffff;', false);
    }

    #[Test]
    public function it_renders_a_custom_background(): void
    {
        $this->blade('<x-email::content background="rgb(254, 243, 199)" />')
            ->assertSee('class="content dark-keep"', false)
            ->assertSee('bgcolor="#fef3c7"', false)
            ->assertSee('background-color: rgb(254, 243, 199);', false)
            ->assertDontSee('url(', false);
    }

    #[Test]
    public function it_turns_dark_with_the_theme(): void
    {
        $this->blade('<x-email::layout><x-email::content background="surface" /></x-email::layout>')
            ->assertSee('class="content dark-bg-surface"', false)
            ->assertSee('.dark-bg-surface { background-color: #1e1e1e !important; color: #f2f2f2 !important;', false);
    }

    #[Test]
    #[DataProvider('texts')]
    public function it_renders_its_content_as_text(string $blade, string $expected): void
    {
        $this->assertSame($expected, $this->text($blade));
    }

    /**
     * Content with the text its reader gets.
     *
     * @return array<string, array{string, string}>
     */
    public static function texts(): array
    {
        return [
            'text' => ['<x-email::content>Lorem ipsum</x-email::content>', 'Lorem ipsum'],
            'a heading, a paragraph and a link' => [
                '<x-email::content background="surface"><h1>Lorem</h1><p>Ipsum <a href="https://example.com">dolor</a></p></x-email::content>',
                "Lorem\n\nIpsum dolor (https://example.com)",
            ],
            'one after another' => ['<x-email::content>Lorem</x-email::content><x-email::content>Ipsum</x-email::content>', "Lorem\n\nIpsum"],
            'one inside another' => ['<x-email::content>Lorem <x-email::content>Ipsum</x-email::content></x-email::content>', "Lorem\n\nIpsum"],
            'nothing' => ['<p>Lorem</p><x-email::content /><p>Ipsum</p>', "Lorem\n\nIpsum"],
        ];
    }
}
