<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Components\Hero\Tests\Feature;

use Bjnstnkvc\MailComponents\Tests\Concerns\ChecksEmailClientRules;
use Bjnstnkvc\MailComponents\Tests\Concerns\ReadsEmailsLikeOutlook;
use Bjnstnkvc\MailComponents\Tests\Concerns\SendsEmails;
use Bjnstnkvc\MailComponents\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class HeroTest extends TestCase
{
    use ChecksEmailClientRules;
    use ReadsEmailsLikeOutlook;
    use SendsEmails;

    #[Test]
    public function it_renders_a_hero(): void
    {
        $html = (string) $this->blade('<x-email::hero title="Welcome" />');

        $this->assertMatchesRegularExpression('/^\s*<table\s+class="hero" style="width: 100%; table-layout: fixed; height: 400px; background-color: transparent; font-size: 16px;"\s+role="presentation"\s+width="100%"\s+height="400"/', $html);
        $this->assertMatchesRegularExpression('/<td\s+align="center"\s+valign="middle"\s+height="400"\s*>/', $html);
        $this->assertMatchesRegularExpression('/<table\s+class="hero__container"\s+role="presentation"\s+width="75%"\s+cellpadding="0"\s+cellspacing="0"\s+border="0"\s+style="width: 75%;"\s*>/', $html);
        $this->assertSame(2, substr_count($html, 'height="16"'));
        $this->assertStringNotContainsString('bgcolor', $html);
        $this->assertStringNotContainsString('<v:rect', $html);
        $this->assertFollowsEmailClientRules($html);
    }

    #[Test]
    public function it_renders_nothing_but_space_without_text(): void
    {
        $this->blade('<x-email::hero />')
            ->assertSee('class="hero__container"', false)
            ->assertDontSee('hero__title', false)
            ->assertDontSee('hero__subtitle', false)
            ->assertDontSee('hero__button', false);
    }

    #[Test]
    public function it_gives_its_attributes_to_the_table(): void
    {
        $html = (string) $this->blade('<x-email::hero id="welcome" class="custom" style="font-size: 18px;" title="Welcome" />');

        $this->assertMatchesRegularExpression('/<table\s+class="hero custom" style="[^"]*font-size: 16px; font-size: 18px;" id="welcome"/', $html);
        $this->assertSame(1, substr_count($html, 'id="welcome"'));
        $this->assertFollowsEmailClientRules($html);
    }

    #[Test]
    public function it_takes_its_background_from_the_config(): void
    {
        config(['mail_components.hero.background' => 'surface']);

        $this->blade('<x-email::hero />')
            ->assertSee('bgcolor="#ffffff"', false)
            ->assertSee('background-color: #ffffff;', false);
    }

    #[Test]
    public function it_renders_a_custom_background(): void
    {
        $html = (string) $this->blade('<x-email::hero background="rgb(254, 243, 199)" title="Welcome" />');

        $this->assertStringContainsString('class="hero dark-keep"', $html);
        $this->assertStringContainsString('bgcolor="#fef3c7"', $html);
        $this->assertStringContainsString('background-color: rgb(254, 243, 199);', $html);
        $this->assertStringNotContainsString('url(', $html);
        $this->assertStringNotContainsString('background=', $html);
        $this->assertStringNotContainsString('<v:rect', $html);
        $this->assertFollowsEmailClientRules($html);
    }

    #[Test]
    #[DataProvider('colors')]
    public function it_gives_its_text_a_readable_color(string $background, string $expected, string $dark): void
    {
        $this->blade('<x-email::hero :background="$background" title="Welcome" />', ['background' => $background])
            ->assertSee(sprintf('class="%s"', trim("hero__container $dark")), false)
            ->assertSee(sprintf('style="width: 75%%; color: %s;"', $expected), false);
    }

    #[Test]
    public function it_turns_dark_with_the_theme(): void
    {
        $this->blade('<x-email::layout><x-email::hero background="primary" title="Welcome" /></x-email::layout>')
            ->assertSee('class="hero dark-bg-primary"', false)
            ->assertSee('class="hero__container dark-text-primary-text"', false)
            ->assertSee('.dark-bg-primary { background-color: #ffffff !important; color: #000000 !important;', false)
            ->assertSee('.dark-text-primary-text { color: #000000 !important; }', false);
    }

    #[Test]
    public function it_has_no_dark_classes_with_dark_mode_off(): void
    {
        config(['mail_components.dark_mode' => false]);

        $this->blade('<x-email::hero background="primary" title="Welcome" />')
            ->assertSee('class="hero"', false)
            ->assertSee('class="hero__container"', false)
            ->assertSee('style="width: 75%; color: #ffffff;"', false);
    }

    #[Test]
    #[DataProvider('images')]
    public function it_renders_a_background_image(string $image, string $expected): void
    {
        $html = (string) $this->blade('<x-email::hero :background="$image" title="Welcome" />', ['image' => $image]);

        $this->assertStringContainsString(sprintf('background="%s"', e($image)), $html);
        $this->assertStringContainsString('class="hero hero--image dark-keep"', $html);
        $this->assertStringContainsString(sprintf('background-image: url(%s); background-position: center; background-size: cover; background-repeat: no-repeat;', $expected), $html);
        $this->assertStringContainsString('style="width: 75%;"', $html);
        $this->assertStringNotContainsString('background-color', (string) strstr($html, '<tr>', true));
        $this->assertStringNotContainsString('bgcolor', $html);
        $this->assertFollowsEmailClientRules($html);
    }

    #[Test]
    public function it_escapes_its_background_image_once(): void
    {
        $this->blade('<x-email::hero background="{{ $image }}" />', ['image' => 'https://example.com/hero.png?a=1&b=2'])
            ->assertSee('background="https://example.com/hero.png?a=1&amp;b=2"', false)
            ->assertSee('url(https://example.com/hero.png?a=1&amp;b=2)', false)
            ->assertDontSee('&amp;amp;', false);
    }

    #[Test]
    public function it_renders_a_background_image_in_classic_outlook(): void
    {
        $html = $this->outlook((string) $this->blade('<x-email::hero background="https://example.com/hero.png?a=1&b=2" height="300" title="Welcome" />'));

        $this->assertStringContainsString('src="https://example.com/hero.png?a=1&amp;b=2"', $html);
        $this->assertStringContainsString('style="width: 600px; height: 300px;"', $html);
        $this->assertMatchesRegularExpression('/<v:textbox.*Welcome.*<\/v:textbox>/s', $html);
        $this->assertSame(1, substr_count($this->others((string) $this->blade('<x-email::hero background="https://example.com/hero.png" title="Welcome" />')), 'Welcome'));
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
    public function it_keeps_the_text_of_the_layout_over_an_image_in_dark_mode(): void
    {
        $this->blade('<x-email::layout><x-email::hero background="https://example.com/hero.png" title="Welcome" /></x-email::layout>')
            ->assertSee('.hero--image { background-color: #f2f2f2 !important; }', false)
            ->assertSee('.dark-keep { color: #000000 !important; color-scheme: light; }', false);
    }

    #[Test]
    public function it_renders_a_custom_height(): void
    {
        $html = (string) $this->blade('<x-email::hero height="300" />');

        $this->assertSame(2, substr_count($html, 'height="300"'));
        $this->assertStringContainsString('height: 300px;', $html);
    }

    #[Test]
    public function it_takes_its_height_from_the_config(): void
    {
        config(['mail_components.hero.height' => 250]);

        $this->blade('<x-email::hero />')->assertSee('height="250"', false);
        $this->blade('<x-email::hero height="0" />')->assertSee('height="0"', false);
    }

    #[Test]
    public function it_renders_its_title_as_a_heading(): void
    {
        $html = (string) $this->blade('<x-email::hero title="Welcome" />');

        $this->assertMatchesRegularExpression('/<td\s+class="hero__title"\s+align="center"\s+style="padding: 0 16px; font-family: [^"]+, sans-serif; line-height: 1.6; word-break: break-word;"\s*>\s*<h1 style="margin: 0; font-size: 32px; font-weight: 700; line-height: 1.25;">Welcome<\/h1>/', $html);
        $this->assertSame(2, substr_count($html, 'height="16"'));
    }

    #[Test]
    #[DataProvider('texts')]
    public function it_escapes_its_text_once(string $attribute, string $tag): void
    {
        $this->blade(sprintf('<x-email::hero %s="Lorem & ipsum" />', $attribute))->assertSee(sprintf('>Lorem &amp; ipsum</%s>', $tag), false);

        $this->blade(sprintf('<x-email::hero %s="{{ $text }}" />', $attribute), ['text' => '"Lorem" & <b>ipsum</b>'])
            ->assertSee(sprintf('>&quot;Lorem&quot; &amp; &lt;b&gt;ipsum&lt;/b&gt;</%s>', $tag), false)
            ->assertDontSee('<b>', false);
    }

    #[Test]
    public function it_renders_its_subtitle_as_a_paragraph(): void
    {
        $html = (string) $this->blade('<x-email::hero subtitle="Lorem ipsum" />');

        $this->assertMatchesRegularExpression('/<td\s+class="hero__subtitle"[^>]*>\s*<p style="margin: 0;">Lorem ipsum<\/p>/', $html);
        $this->assertSame(2, substr_count($html, 'height="16"'));
    }

    #[Test]
    public function it_keeps_space_between_its_title_subtitle_and_button(): void
    {
        $html = (string) $this->blade('<x-email::hero title="Welcome" subtitle="Lorem ipsum" button="Open" button-url="https://example.com" />');

        $this->assertMatchesRegularExpression('/<\/h1>.*height="16".*<p.*<\/p>.*height="16".*class="hero__button"/s', $html);
        $this->assertSame(4, substr_count($html, 'height="16"'));
        $this->assertFollowsEmailClientRules($html);
    }

    #[Test]
    public function it_renders_its_button(): void
    {
        $html = (string) $this->blade('<x-email::hero button="Open & go" button-url="https://example.com?a=1&b=2" />');

        $this->assertMatchesRegularExpression('/<td\s+class="hero__button"\s+align="center"\s+style="padding: 0 16px; font-family: [^"]+, sans-serif; line-height: 1.6;"\s*>/', $html);
        $this->assertStringContainsString('href="https://example.com?a=1&amp;b=2"', $html);
        $this->assertMatchesRegularExpression('/>\s*Open &amp; go\s*<\/a>/', $html);
        $this->assertSame(2, substr_count($html, 'height="16"'));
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
        $html = (string) $this->blade(<<<'BLADE'
            <x-email::hero>
                <x-slot:title><h2>Welcome</h2></x-slot:title>
                <x-slot:subtitle><em>Lorem ipsum</em></x-slot:subtitle>
                <x-slot:button><a href="https://example.com">Open</a></x-slot:button>
            </x-email::hero>
            BLADE);

        $this->assertStringContainsString('<h2>Welcome</h2>', $html);
        $this->assertStringNotContainsString('<h1', $html);
        $this->assertStringContainsString('<em>Lorem ipsum</em>', $html);
        $this->assertStringNotContainsString('<p', $html);
        $this->assertStringContainsString('<a href="https://example.com">Open</a>', $html);
        $this->assertSame(4, substr_count($html, 'height="16"'));
    }

    #[Test]
    public function it_leaves_empty_slots_out(): void
    {
        $this->blade(<<<'BLADE'
            <x-email::hero>
                <x-slot:title> </x-slot:title>
                <x-slot:subtitle>Lorem ipsum</x-slot:subtitle>
            </x-email::hero>
            BLADE)
            ->assertDontSee('hero__title', false)
            ->assertSee('hero__subtitle', false);
    }

    #[Test]
    public function it_uses_the_font_of_the_layout(): void
    {
        $this->blade('<x-email::layout font-family="Georgia"><x-email::hero title="Welcome" /></x-email::layout>')
            ->assertSee('padding: 0 16px; font-family: Georgia, sans-serif;', false);
    }

    #[Test]
    public function it_fills_the_screen_on_phones(): void
    {
        $this->blade('<x-email::layout><x-email::hero title="Welcome" /></x-email::layout>')
            ->assertSeeInOrder(['@media all and (max-width: 575px)', '.hero__container {', 'width: 100% !important;'], false);
    }

    #[Test]
    #[DataProvider('plainTexts')]
    public function it_renders_its_text_as_text(string $blade, string $expected): void
    {
        $this->assertSame($expected, $this->text($blade));
    }

    /**
     * Backgrounds with their text color and its dark class.
     *
     * @return array<string, array{string, string, string}>
     */
    public static function colors(): array
    {
        return [
            'theme color with a text color' => ['primary', '#ffffff', 'dark-text-primary-text'],
            'theme color' => ['surface', '#000000', 'dark-text-text'],
            'light color of its own' => ['#fef3c7', '#000000', ''],
            'dark color of its own' => ['#1e3a8a', '#ffffff', ''],
        ];
    }

    /**
     * Ways to name a background image, and how CSS gets it.
     *
     * @return array<string, array{string, string}>
     */
    public static function images(): array
    {
        return [
            'address' => ['https://example.com/hero.png', 'https://example.com/hero.png'],
            'embedded image' => ['cid:hero', 'cid:hero'],
            'address with spaces and quotes' => ["https://example.com/John's hero (1).png", 'https://example.com/John%27s%20hero%20%281%29.png'],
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

    /**
     * Text attributes with the tag they render in.
     *
     * @return array<string, array{string, string}>
     */
    public static function texts(): array
    {
        return [
            'title' => ['title', 'h1'],
            'subtitle' => ['subtitle', 'p'],
        ];
    }

    /**
     * Heroes with the text their reader gets.
     *
     * @return array<string, array{string, string}>
     */
    public static function plainTexts(): array
    {
        return [
            'every text' => [
                '<x-email::hero title="Welcome" subtitle="Lorem ipsum" button="Open" button-url="https://example.com" />',
                "Welcome\n\nLorem ipsum\n\nOpen: https://example.com",
            ],
            'only the title' => ['<x-email::hero title="Welcome" />', 'Welcome'],
            'escaped text' => ['<x-email::hero title="Lorem & ipsum" subtitle="Dolor &amp; &lt;b&gt;sit&lt;/b&gt;" />', "Lorem & ipsum\n\nDolor & <b>sit</b>"],
            'slots' => [
                <<<'BLADE'
                    <x-email::hero>
                        <x-slot:title><h2>Welcome</h2></x-slot:title>
                        <x-slot:subtitle><ol><li>Lorem</li><li>Ipsum</li></ol></x-slot:subtitle>
                        <x-slot:button><x-email::button url="https://example.com">Open</x-email::button></x-slot:button>
                    </x-email::hero>
                    BLADE,
                "Welcome\n\n1. Lorem\n2. Ipsum\n\nOpen: https://example.com",
            ],
            'nothing' => ['<p>Lorem</p><x-email::hero /><p>Ipsum</p>', "Lorem\n\nIpsum"],
        ];
    }
}
