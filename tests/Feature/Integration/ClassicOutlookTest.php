<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Tests\Feature\Integration;

use Bjnstnkvc\MailComponents\Tests\Concerns\ReadsEmailsLikeOutlook;
use Bjnstnkvc\MailComponents\Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class ClassicOutlookTest extends TestCase
{
    use ReadsEmailsLikeOutlook;

    #[Test]
    public function it_closes_every_element_in_classic_outlook(): void
    {
        $this->assertNested($this->outlook($this->mail()));
    }

    #[Test]
    public function it_closes_every_element_everywhere_else(): void
    {
        $this->assertNested($this->others($this->mail()));
    }

    #[Test]
    public function it_hides_the_markup_for_classic_outlook_everywhere_else(): void
    {
        $body = (string) strstr($this->others($this->mail()), '<body');

        $this->assertDoesNotMatchRegularExpression('/<[vow]:|<center|\[if|endif|-->/', $body);
    }

    #[Test]
    public function it_shows_the_same_text_in_every_client(): void
    {
        $this->assertSame($this->text($this->others($this->mail())), $this->text($this->outlook($this->mail())));
    }

    #[Test]
    public function it_shows_buttons_and_hero_images_as_shapes(): void
    {
        $html = $this->outlook($this->mail());

        $this->assertSame(2, substr_count($html, '<v:roundrect'));
        $this->assertSame(1, substr_count($html, '<v:rect'));
    }

    #[Test]
    public function it_never_puts_a_shape_inside_another(): void
    {
        preg_match_all('/<v:rect.*?<\/v:rect>/s', $this->outlook($this->mail()), $shapes);

        $this->assertCount(1, $shapes[0]);
        $this->assertStringContainsString('href="https://example.com/image"', $shapes[0][0]);
        $this->assertStringNotContainsString('<v:roundrect', $shapes[0][0]);
    }

    /**
     * Email with everything classic Outlook needs help with.
     */
    private function mail(): string
    {
        return (string) $this->blade(<<<'BLADE'
            <x-email::layout title="Welcome" font="https://example.com/font.css">
                <x-email::header logo="https://example.com/logo.png">Lorem ipsum</x-email::header>
                <x-email::hero title="Welcome" button="Open" button-url="https://example.com/plain" />
                <x-email::hero background="https://example.com/hero.png" title="Hello">
                    <x-slot:button>
                        <x-email::button url="https://example.com/image">Read more</x-email::button>
                    </x-slot:button>
                </x-email::hero>
                <x-email::content>
                    <x-email::button url="https://example.com"><!-- Label --> Next</x-email::button>
                </x-email::content>
                <x-email::grid columns="2">
                    <x-slot:one>First</x-slot:one>
                    <x-slot:two>Second</x-slot:two>
                </x-email::grid>
                <x-email::table headers="Name" columns="1:John,2:Jane" />
                <x-email::subcopy>Lorem ipsum</x-email::subcopy>
                <x-email::footer email="john@example.com" />
            </x-email::layout>
            BLADE);
    }

    /**
     * Text a reader sees.
     */
    private function text(string $html): string
    {
        return trim((string) preg_replace('/\s+/', ' ', strip_tags((string) strstr($html, '<body'))));
    }

    /**
     * Check that elements close in the order they open.
     */
    private function assertNested(string $html): void
    {
        $open = [];

        preg_match_all('/<(\/?)([a-z][\w:]*)[^>]*?(\/?)>/i', $html, $tags, PREG_SET_ORDER);

        foreach ($tags as [, $closing, $tag, $empty]) {
            if ($empty !== '' || in_array($tag, ['meta', 'link', 'img', 'br'], true)) {
                continue;
            }

            if ($closing === '') {
                $open[] = $tag;

                continue;
            }

            $this->assertSame(array_pop($open), $tag);
        }

        $this->assertSame([], $open);
    }
}
