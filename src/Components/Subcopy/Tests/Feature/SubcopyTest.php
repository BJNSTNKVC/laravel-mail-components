<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Components\Subcopy\Tests\Feature;

use Bjnstnkvc\MailComponents\Tests\Concerns\ChecksEmailClientRules;
use Bjnstnkvc\MailComponents\Tests\Concerns\SendsEmails;
use Bjnstnkvc\MailComponents\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class SubcopyTest extends TestCase
{
    use ChecksEmailClientRules;
    use SendsEmails;

    #[Test]
    public function it_renders_a_subcopy(): void
    {
        $this->blade('<x-email::subcopy><p>Lorem ipsum</p></x-email::subcopy>')
            ->assertSeeInOrder(['class="subcopy"', 'font-size: 12px;', 'role="presentation"', 'height="16"', 'class="subcopy__content"', 'align="center"', 'padding: 8px 16px;', '<p>Lorem ipsum</p>', 'height="16"'], false)
            ->assertDontSee('bgcolor', false);
    }

    #[Test]
    public function it_escapes_text_but_not_its_slot(): void
    {
        $this->blade('<x-email::subcopy>{{ $name }} <strong>Doe</strong></x-email::subcopy>', ['name' => '<b>John</b>'])
            ->assertSee('&lt;b&gt;John&lt;/b&gt; <strong>Doe</strong>', false);
    }

    #[Test]
    public function it_gives_its_attributes_to_the_table(): void
    {
        $html = (string) $this->blade('<x-email::subcopy id="help" class="custom" style="font-size: 14px;">Lorem ipsum</x-email::subcopy>');

        $this->assertMatchesRegularExpression('/<table\s+class="subcopy custom" style="[^"]*font-size: 12px; font-size: 14px;" id="help"/', $html);
        $this->assertFollowsEmailClientRules($html);
    }

    #[Test]
    public function it_breaks_words_too_long_for_the_screen(): void
    {
        $this->blade('<x-email::subcopy>Lorem ipsum</x-email::subcopy>')->assertSee('word-break: break-word;', false);
    }

    #[Test]
    public function it_uses_the_font_of_the_layout(): void
    {
        $this->blade('<x-email::layout font-family="Georgia"><x-email::subcopy>Lorem ipsum</x-email::subcopy></x-email::layout>')
            ->assertSee('padding: 8px 16px; font-family: Georgia, sans-serif;', false);
    }

    #[Test]
    public function it_takes_the_space_around_it_from_the_spacer(): void
    {
        config(['mail_components.spacer.height' => 24]);

        $this->assertSame(2, substr_count((string) $this->blade('<x-email::subcopy>Lorem ipsum</x-email::subcopy>'), 'height="24"'));
    }

    #[Test]
    public function it_takes_its_background_from_the_config(): void
    {
        config(['mail_components.subcopy.background' => 'surface']);

        $this->blade('<x-email::subcopy />')
            ->assertSee('bgcolor="#ffffff"', false)
            ->assertSee('background-color: #ffffff;', false);
    }

    #[Test]
    public function it_renders_a_custom_background(): void
    {
        $this->blade('<x-email::subcopy background="rgb(254, 243, 199)" />')
            ->assertSee('class="subcopy dark-keep"', false)
            ->assertSee('bgcolor="#fef3c7"', false)
            ->assertSee('background-color: rgb(254, 243, 199);', false)
            ->assertDontSee('url(', false)
            ->assertDontSee('background=', false);
    }

    #[Test]
    public function it_turns_dark_with_the_theme(): void
    {
        $this->blade('<x-email::layout><x-email::subcopy background="surface" /></x-email::layout>')
            ->assertSee('class="subcopy dark-bg-surface"', false)
            ->assertSee('.dark-bg-surface { background-color: #1e1e1e !important; color: #f2f2f2 !important;', false);
    }

    #[Test]
    #[DataProvider('texts')]
    public function it_renders_its_content_as_text(string $blade, string $expected): void
    {
        $this->assertSame($expected, $this->text($blade));
    }

    /**
     * Subcopies with the text their reader gets.
     *
     * @return array<string, array{string, string}>
     */
    public static function texts(): array
    {
        return [
            'text' => ['<p>Lorem</p><x-email::subcopy>Ipsum</x-email::subcopy>', "Lorem\n\nIpsum"],
            'a paragraph and a link' => [
                '<x-email::subcopy background="surface"><p>Lorem <a href="https://example.com/verify">https://example.com/verify</a></p></x-email::subcopy>',
                'Lorem https://example.com/verify',
            ],
            'two paragraphs' => ['<x-email::subcopy><p>Lorem</p><p>Ipsum</p></x-email::subcopy>', "Lorem\n\nIpsum"],
            'nothing' => ['<p>Lorem</p><x-email::subcopy /><p>Ipsum</p>', "Lorem\n\nIpsum"],
        ];
    }
}
