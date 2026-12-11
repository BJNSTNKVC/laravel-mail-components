<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Components\Spacer\Tests\Feature;

use Bjnstnkvc\MailComponents\Tests\Concerns\ChecksEmailClientRules;
use Bjnstnkvc\MailComponents\Tests\Concerns\SendsEmails;
use Bjnstnkvc\MailComponents\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class SpacerTest extends TestCase
{
    use ChecksEmailClientRules;
    use SendsEmails;

    #[Test]
    public function it_renders_a_spacer(): void
    {
        $this->blade('<x-email::spacer />')
            ->assertSeeInOrder(['role="presentation"', 'height="16"', 'style="height: 16px; background-color: transparent;', '&nbsp;'], false)
            ->assertDontSee('bgcolor', false);
    }

    #[Test]
    public function it_gives_its_attributes_to_the_table(): void
    {
        $html = (string) $this->blade('<x-email::spacer id="space" class="custom" style="max-width: 480px;" />');

        $this->assertMatchesRegularExpression('/<table\s+style="width: 100%; max-width: 480px;" class="custom" id="space"/', $html);
        $this->assertFollowsEmailClientRules($html);
    }

    #[Test]
    public function it_is_silent_in_screen_readers(): void
    {
        $this->blade('<x-email::spacer />')->assertSee('aria-hidden="true"', false);
    }

    #[Test]
    public function it_takes_its_settings_from_the_config(): void
    {
        config(['mail_components.spacer' => ['height' => 24, 'background' => 'muted']]);

        $this->blade('<x-email::spacer />')
            ->assertSee('height="24"', false)
            ->assertSee('bgcolor="#eae9e9"', false);
    }

    #[Test]
    #[DataProvider('heights')]
    public function it_renders_a_custom_height(string $attribute, int $expected): void
    {
        $this->blade("<x-email::spacer $attribute />")
            ->assertSee(sprintf('height="%d"', $expected), false)
            ->assertSee(sprintf('style="height: %dpx;', $expected), false);
    }

    #[Test]
    public function it_keeps_its_height_in_classic_outlook(): void
    {
        // Outlook reads the rule only when it comes before the line height.
        $this->blade('<x-email::spacer height="2" />')
            ->assertSee('mso-line-height-rule: exactly; font-size: 2px; line-height: 2px;', false);
    }

    #[Test]
    public function it_renders_a_custom_background(): void
    {
        $this->blade('<x-email::spacer background="rgb(255, 255, 255)" />')
            ->assertSee('class="dark-keep"', false)
            ->assertSee('bgcolor="#ffffff"', false)
            ->assertSee('background-color: rgb(255, 255, 255);', false);
    }

    #[Test]
    public function it_turns_dark_with_the_theme(): void
    {
        $this->blade('<x-email::layout><x-email::spacer background="border" /></x-email::layout>')
            ->assertSee('class="dark-bg-border"', false)
            ->assertSee('.dark-bg-border { background-color: #404040 !important;', false);
    }

    #[Test]
    #[DataProvider('texts')]
    public function it_adds_an_empty_line_to_the_text(string $blade): void
    {
        $this->assertSame("Lorem\n\nIpsum", $this->text($blade));
    }

    /**
     * Heights as written in a template.
     *
     * @return array<string, array{string, int}>
     */
    public static function heights(): array
    {
        return [
            'text' => ['height="32"', 32],
            'number' => [':height="32"', 32],
            'zero' => ['height="0"', 0],
            'null' => [':height="null"', 16],
        ];
    }

    /**
     * Content around a Spacer, all reading the same.
     *
     * @return array<string, array{string}>
     */
    public static function texts(): array
    {
        return [
            'text' => ['Lorem <x-email::spacer /> Ipsum'],
            'paragraphs' => ['<p>Lorem</p><x-email::spacer /><p>Ipsum</p>'],
            'components' => ['<x-email::content>Lorem</x-email::content><x-email::spacer /><x-email::content>Ipsum</x-email::content>'],
            'more than one' => ['Lorem <x-email::spacer /><x-email::spacer height="64" /> Ipsum'],
            'a line between' => ['Lorem <x-email::spacer height="1" background="border" /> Ipsum'],
            'at the edges' => ['<x-email::spacer /> Lorem <x-email::spacer /> Ipsum <x-email::spacer />'],
        ];
    }
}
