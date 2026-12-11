<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Components\Hero\Tests\Feature;

use Bjnstnkvc\MailComponents\Tests\Concerns\ReadsEmailsLikeOutlook;
use Bjnstnkvc\MailComponents\Tests\Concerns\SendsEmails;
use Bjnstnkvc\MailComponents\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class HeroTest extends TestCase
{
    use ReadsEmailsLikeOutlook;
    use SendsEmails;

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
            ->assertDontSee('url(', false)
            ->assertDontSee('<v:rect', false);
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
    public function it_renders_a_background_image_in_classic_outlook(): void
    {
        $html = $this->outlook((string) $this->blade('<x-email::hero background="https://example.com/hero.png?a=1&b=2" height="300" title="Welcome" />'));

        $this->assertStringContainsString('src="https://example.com/hero.png?a=1&amp;b=2"', $html);
        $this->assertStringContainsString('style="width: 600px; height: 300px;"', $html);
        $this->assertMatchesRegularExpression('/<v:textbox.*Welcome.*<\/v:textbox>/s', $html);
    }

    #[Test]
    #[DataProvider('colorsBehindImages')]
    public function it_shows_the_layout_color_until_the_image_loads_in_classic_outlook(string $background, string $expected): void
    {
        config(['mail_components.layout.background' => $background]);

        $this->blade('<x-email::hero background="https://example.com/hero.png" />')
            ->assertSee(sprintf('color="%s"', $expected), false);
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
    public function it_renders_its_button_without_a_shape_only_over_an_image(): void
    {
        $hero = '<x-email::hero background="%s" button="Open" button-url="https://example.com" />';

        $this->blade(sprintf($hero, 'https://example.com/hero.png'))->assertDontSee('<v:roundrect', false);
        $this->blade(sprintf($hero, 'surface'))->assertSee('<v:roundrect', false);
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

    #[Test]
    public function it_renders_its_text_and_button_as_text(): void
    {
        $this->assertSame(
            "Welcome\n\nLorem ipsum\n\nOpen: https://example.com",
            $this->text('<x-email::hero title="Welcome" subtitle="Lorem ipsum" button="Open" button-url="https://example.com" />'),
        );
        $this->assertSame('Welcome', $this->text('<x-email::hero title="Welcome" />'));
    }

    #[Test]
    public function it_renders_its_slots_as_text(): void
    {
        $this->assertSame("Welcome\n\n1. Lorem\n2. Ipsum\n\nOpen: https://example.com", $this->text(<<<'BLADE'
            <x-email::hero>
                <x-slot:title><h2>Welcome</h2></x-slot:title>
                <x-slot:subtitle><ol><li>Lorem</li><li>Ipsum</li></ol></x-slot:subtitle>
                <x-slot:button><x-email::button url="https://example.com">Open</x-email::button></x-slot:button>
            </x-email::hero>
            BLADE));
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

    /**
     * Layout backgrounds and the color they give an image.
     *
     * @return array<string, array{string, string}>
     */
    public static function colorsBehindImages(): array
    {
        return [
            'theme color' => ['background', '#f2f2f2'],
            'color function' => ['rgb(79, 70, 229)', '#4f46e5'],
            'transparent' => ['transparent', '#ffffff'],
        ];
    }
}
