<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Components\Spacer\Tests\Feature;

use Bjnstnkvc\MailComponents\Tests\Concerns\SendsEmails;
use Bjnstnkvc\MailComponents\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class SpacerTest extends TestCase
{
    use SendsEmails;

    #[Test]
    public function it_renders_a_spacer(): void
    {
        $this->blade('<x-email::spacer />')
            ->assertSee('height="16"', false)
            ->assertSee('mso-line-height-rule: exactly; font-size: 16px; line-height: 16px;', false);
    }

    #[Test]
    public function it_is_silent_in_screen_readers(): void
    {
        $this->blade('<x-email::spacer />')->assertSee('aria-hidden="true"', false);
    }

    #[Test]
    public function it_renders_a_custom_height(): void
    {
        $this->blade('<x-email::spacer height="32" />')
            ->assertSee('height="32"', false)
            ->assertSee('font-size: 32px; line-height: 32px;', false);
    }

    #[Test]
    public function it_renders_a_custom_background(): void
    {
        $this->blade('<x-email::spacer background="#ffffff" />')
            ->assertSee('bgcolor="#ffffff"', false)
            ->assertSee('background-color: #ffffff;', false);
    }

    #[Test]
    #[DataProvider('texts')]
    public function it_adds_an_empty_line_to_the_text(string $blade): void
    {
        $this->assertSame("Lorem\n\nIpsum", $this->text($blade));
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
