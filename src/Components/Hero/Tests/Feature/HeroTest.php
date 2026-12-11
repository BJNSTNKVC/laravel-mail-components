<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Components\Hero\Tests\Feature;

use Bjnstnkvc\MailComponents\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class HeroTest extends TestCase
{
    #[Test]
    public function it_renders_a_hero(): void
    {
        $this->blade('<x-email::hero />')
            ->assertSee('class="hero"', false)
            ->assertSee('height="400"', false)
            ->assertDontSee('hero__title', false)
            ->assertDontSee('hero__subtitle', false)
            ->assertDontSee('hero__button', false);
    }

    #[Test]
    public function it_renders_a_custom_background(): void
    {
        $this->blade('<x-email::hero background="#ffffff" />')
            ->assertSee('bgcolor="#ffffff"', false)
            ->assertSee('background-color: #ffffff;', false)
            ->assertDontSee('url(', false);
    }

    #[Test]
    #[DataProvider('images')]
    public function it_renders_a_background_image(string $image): void
    {
        $this->blade('<x-email::hero :background="$image" />', ['image' => $image])
            ->assertSee(sprintf('background="%s"', $image), false)
            ->assertSee('class="hero hero--image dark-keep"', false)
            ->assertSee(sprintf("background-image: url('%s');", $image), false)
            ->assertDontSee('background-color: '.$image, false)
            ->assertDontSee('bgcolor="'.$image, false);
    }

    #[Test]
    public function it_renders_a_custom_height(): void
    {
        $this->blade('<x-email::hero height="300" />')->assertSee('height="300"', false);
    }

    #[Test]
    public function it_renders_text_as_a_heading_paragraph_and_button(): void
    {
        $this->blade('<x-email::hero title="Welcome" subtitle="Lorem ipsum" button="Open" button-url="https://example.com" />')
            ->assertSeeInOrder(['<h1', '>Welcome</h1>', '<p', '>Lorem ipsum</p>'], false)
            ->assertSee('href="https://example.com"', false)
            ->assertSee('Open');
    }

    #[Test]
    public function it_renders_slots_as_they_are(): void
    {
        $this->blade(<<<'BLADE'
            <x-email::hero>
                <x-slot:title><h2>Welcome</h2></x-slot:title>
                <x-slot:subtitle><em>Lorem ipsum</em></x-slot:subtitle>
                <x-slot:button><a href="https://example.com">Open</a></x-slot:button>
            </x-email::hero>
            BLADE)
            ->assertSee('<h2>Welcome</h2>', false)
            ->assertDontSee('<h1', false)
            ->assertSee('<em>Lorem ipsum</em>', false)
            ->assertDontSee('<p', false)
            ->assertSee('<a href="https://example.com">Open</a>', false);
    }

    /**
     * Ways to name a background image.
     *
     * @return array<string, array{string}>
     */
    public static function images(): array
    {
        return [
            'address' => ['https://example.com/hero.png'],
            'address without a scheme' => ['//example.com/hero.png'],
            'embedded image' => ['cid:hero'],
        ];
    }
}
