<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Components\Button\Tests\Feature;

use Bjnstnkvc\MailComponents\Tests\Concerns\ChecksEmailClientRules;
use Bjnstnkvc\MailComponents\Tests\Concerns\SendsEmails;
use Bjnstnkvc\MailComponents\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class ButtonTest extends TestCase
{
    use ChecksEmailClientRules;
    use SendsEmails;

    #[Test]
    public function it_renders_a_button(): void
    {
        $this->blade('<x-email::button url="https://example.com">Open</x-email::button>')
            ->assertSee('href="https://example.com"', false)
            ->assertSee('class="button btn-primary dark-text-primary-text"', false)
            ->assertSee('width: 200px; height: 40px; background-color: #000000;', false)
            ->assertSee('color: #ffffff; text-decoration: none;', false)
            ->assertSee('Open');
    }

    #[Test]
    public function it_renders_a_shape_in_classic_outlook(): void
    {
        $html = $this->outlook((string) $this->blade('<x-email::button url="https://example.com" color="red">Open</x-email::button>'));

        $this->assertStringContainsString('fillcolor="#d62d30"', $html);
        $this->assertStringContainsString('strokecolor="#d62d30"', $html);
        $this->assertStringContainsString('style="width: 202px; height: 42px;', $html);
        $this->assertStringContainsString('font-family: Segoe UI, sans-serif; font-size: 16px; font-weight: bold; color: #ffffff;', $html);
        $this->assertStringNotContainsString('<a', $html);
        $this->assertSame(1, substr_count($html, 'Open'));
    }

    #[Test]
    #[DataProvider('urls')]
    public function it_links_to_the_same_url_in_every_client(string $url, string $expected): void
    {
        $html = (string) $this->blade('<x-email::button :url="$url" title="Open" />', ['url' => $url]);

        $this->assertStringContainsString(sprintf('href="%s"', $expected), $this->others($html));
        $this->assertStringContainsString(sprintf('href="%s"', $expected), $this->outlook($html));
        $this->assertFollowsEmailClientRules($html);
    }

    #[Test]
    #[DataProvider('labels')]
    public function it_keeps_comments_in_the_label_from_showing_the_shape_elsewhere(string $label, string $expected): void
    {
        $html = (string) $this->blade('<x-email::button url="https://example.com">{!! $label !!}</x-email::button>', ['label' => $label]);

        $this->assertStringContainsString($expected, $this->outlook($html));
        $this->assertSame(1, substr_count($this->others($html), '<td'));
    }

    #[Test]
    #[DataProvider('slots')]
    public function it_renders_the_title_without_a_slot(string $slot, string $expected): void
    {
        $html = (string) $this->blade('<x-email::button url="https://example.com" title="Open">'.$slot.'</x-email::button>');

        $this->assertSame($expected, trim(strip_tags($this->others($html))));
        $this->assertSame($expected, trim(strip_tags($this->outlook($html))));
    }

    #[Test]
    #[DataProvider('titles')]
    public function it_escapes_the_title_but_not_its_slot(string $title, string $expected): void
    {
        $html = (string) $this->blade('<x-email::button url="https://example.com" :title="$title" />', ['title' => $title]);

        $this->assertStringContainsString($expected, $this->others($html));
        $this->assertStringContainsString($expected, $this->outlook($html));

        $this->blade('<x-email::button url="https://example.com"><em>Open</em></x-email::button>')->assertSee('<em>Open</em>', false);
    }

    #[Test]
    public function it_breaks_its_label_only_between_words(): void
    {
        $this->blade('<x-email::button url="https://example.com" title="Open" />')->assertSee('word-break: normal;', false);
    }

    #[Test]
    public function it_uses_the_font_of_the_layout(): void
    {
        $this->blade('<x-email::layout font-family="Georgia"><x-email::button url="https://example.com" title="Open" /></x-email::layout>')
            ->assertSee('font-family: Georgia, sans-serif; font-size: 16px; font-weight: bold;', false)
            ->assertSee('padding: 8px 10px; font-family: Georgia, sans-serif;', false);
    }

    #[Test]
    public function it_takes_its_settings_from_the_config(): void
    {
        config(['mail_components.button' => ['width' => 120, 'height' => 50, 'color' => 'red']]);

        $this->blade('<x-email::button url="https://example.com" title="Open" />')
            ->assertSee('width: 120px; height: 50px; background-color: #d62d30;', false);
    }

    #[Test]
    public function it_renders_a_custom_size(): void
    {
        $this->blade('<x-email::button url="https://example.com" width="120" height="50" />')
            ->assertSee('width="120"', false)
            ->assertSee('height="50"', false)
            ->assertSee('width: 120px; height: 50px;', false)
            ->assertSee('padding: 13px 10px;', false)
            ->assertSee('style="width: 122px; height: 52px;', false);
    }

    #[Test]
    #[DataProvider('colors')]
    public function it_renders_a_custom_color(string $color, string $text, string $background, string $border): void
    {
        $this->blade('<x-email::button url="https://example.com" :color="$color" />', ['color' => $color])
            ->assertSee(sprintf('class="button btn-%s', $color), false)
            ->assertSee(sprintf('bgcolor="%s"', $background), false)
            ->assertSee(sprintf('background-color: %s; border: 2px solid %s;', $background, $border), false)
            ->assertSee(sprintf('color: %s; text-decoration: none;', $text), false);
    }

    #[Test]
    public function it_renders_a_color_of_its_own(): void
    {
        $this->blade('<x-email::button url="https://example.com" color="#4f46e5" />')
            ->assertSee('class="button"', false)
            ->assertSee('background-color: #4f46e5; border: 2px solid #4f46e5;', false)
            ->assertSee('color: #ffffff; text-decoration: none;', false);
    }

    #[Test]
    #[DataProvider('paleColors')]
    public function it_keeps_the_text_of_a_pale_color_readable(string $color, string $text): void
    {
        config([
            'mail_components.theme.buttons.accent' => ['background' => '#fde68a'],
            'mail_components.theme.buttons.faint' => ['background' => '#fde68a', 'text' => '#fef3c7'],
        ]);

        $this->blade('<x-email::button url="https://example.com" :color="$color" />', ['color' => $color])
            ->assertSee(sprintf('color: %s; text-decoration: none;', $text), false);
    }

    #[Test]
    public function it_renders_a_color_function_as_hex_in_classic_outlook(): void
    {
        $this->blade('<x-email::button url="https://example.com" color="hsl(210, 50%, 40%)" text-color="rgb(255, 255, 0)" />')
            ->assertSee('fillcolor="#336699"', false)
            ->assertSee('font-weight: bold; color: #ffff00;', false);
    }

    #[Test]
    public function it_leaves_a_transparent_shape_empty_in_classic_outlook(): void
    {
        config(['mail_components.theme.buttons.clear' => ['background' => 'transparent', 'text' => 'text']]);

        $this->blade('<x-email::button url="https://example.com" color="clear" />')
            ->assertSee('filled="false"', false)
            ->assertSee('stroked="false"', false)
            ->assertDontSee('fillcolor', false)
            ->assertDontSee('strokecolor', false);
    }

    #[Test]
    public function it_follows_the_theme(): void
    {
        config([
            'mail_components.theme.primary' => '#4f46e5',
            'mail_components.theme.primary_text' => '#eef2ff',
            'mail_components.theme.radius' => 8,
        ]);

        $this->blade('<x-email::button url="https://example.com" />')
            ->assertSee('background-color: #4f46e5; border: 2px solid #4f46e5; border-radius: 8px;', false)
            ->assertSee('color: #eef2ff; text-decoration: none;', false);
    }

    #[Test]
    public function it_renders_a_color_added_to_the_theme(): void
    {
        config([
            'mail_components.theme.surface' => '#fafafa',
            'mail_components.theme.buttons.accent' => ['background' => '#be185d'],
        ]);

        $this->blade('<x-email::button url="https://example.com" color="accent" />')
            ->assertSee('background-color: #be185d;', false)
            ->assertSee('color: #ffffff; text-decoration: none;', false);

        $this->blade('<x-email::button url="https://example.com" color="accent-t" />')
            ->assertSee('background-color: #fafafa; border: 2px solid #be185d;', false)
            ->assertSee('color: #be185d; text-decoration: none;', false);
    }

    #[Test]
    #[DataProvider('textColors')]
    public function it_renders_a_custom_text_color(string $color, string $expected): void
    {
        $this->blade('<x-email::button url="https://example.com" :text-color="$color" />', ['color' => $color])
            ->assertSee(sprintf('color: %s; text-decoration: none;', $expected), false);
    }

    #[Test]
    #[DataProvider('darkButtons')]
    public function it_turns_dark_with_readable_text(string $attributes, string $cell, string $link): void
    {
        config([
            'mail_components.theme.dark.buttons.brown' => ['background' => '#d4b04a'],
            'mail_components.theme.buttons.accent' => ['background' => 'primary', 'text' => '#fde68a'],
            'mail_components.theme.buttons.quiet' => ['background' => 'muted', 'text' => '#333333'],
        ]);

        $this->blade('<x-email::button url="https://example.com" '.$attributes.' />')
            ->assertSee(sprintf('class="%s"', $cell), false)
            ->assertSee(sprintf('class="%s"', $link), false);
    }

    #[Test]
    #[DataProvider('unchangedButtons')]
    public function it_keeps_every_color_without_a_dark_version(string $attributes): void
    {
        $this->blade('<x-email::button url="https://example.com" '.$attributes.' />')->assertDontSee('dark-', false);
    }

    #[Test]
    #[DataProvider('radii')]
    public function it_renders_a_custom_radius(int|string $radius, string $expected, string $arc): void
    {
        $this->blade('<x-email::button url="https://example.com" :radius="$radius" />', ['radius' => $radius])
            ->assertSee(sprintf('border-radius: %s;', $expected), false)
            ->assertSee(sprintf('arcsize="%s"', $arc), false);
    }

    #[Test]
    public function it_renders_the_attributes_on_the_link(): void
    {
        $this->blade('<x-email::button url="https://example.com" id="open" style="letter-spacing: 1px" />')
            ->assertSeeInOrder(['<a', 'word-break: normal; letter-spacing: 1px;"', 'id="open"', 'href="https://example.com"'], false);
    }

    #[Test]
    public function it_opens_in_a_new_tab_unless_told_otherwise(): void
    {
        $this->blade('<x-email::button url="https://example.com" title="Open" />')->assertSee('rel="noopener" target="_blank"', false);

        $html = (string) $this->blade('<x-email::button url="https://example.com" title="Open" rel="nofollow" target="_self" />');

        $this->assertStringContainsString('rel="nofollow" target="_self"', $html);
        $this->assertFollowsEmailClientRules($html);
    }

    #[Test]
    #[DataProvider('texts')]
    public function it_renders_its_label_and_url_as_text(string $blade, string $expected): void
    {
        $this->assertSame($expected, $this->text($blade));
    }

    /**
     * Addresses and how they end up in a link.
     *
     * @return array<string, array{string, string}>
     */
    public static function urls(): array
    {
        return [
            'plain' => ['https://example.com?a=1&b=2', 'https://example.com?a=1&amp;b=2'],
            'escaped' => ['https://example.com?a=1&amp;b=2', 'https://example.com?a=1&amp;b=2'],
            'quote' => ['https://example.com?a="><b>', 'https://example.com?a=&quot;&gt;&lt;b&gt;'],
        ];
    }

    /**
     * Slots and the label they give a button titled 'Open'.
     *
     * @return array<string, array{string, string}>
     */
    public static function slots(): array
    {
        return [
            'none' => ['', 'Open'],
            'spaces' => [' ', 'Open'],
            'only a comment' => ['<!-- Label -->', 'Open'],
            'text' => ['Read more', 'Read more'],
            'zero' => ['0', '0'],
        ];
    }

    /**
     * Titles and how they end up in a label.
     *
     * @return array<string, array{string, string}>
     */
    public static function titles(): array
    {
        return [
            'markup' => ['<em>Open</em>', '&lt;em&gt;Open&lt;/em&gt;'],
            'special character' => ['Terms & conditions', 'Terms &amp; conditions'],
            'escaped' => ['Terms &amp; conditions', 'Terms &amp; conditions'],
        ];
    }

    /**
     * Labels that could end a comment, and what Outlook shows.
     *
     * @return array<string, array{string, string}>
     */
    public static function labels(): array
    {
        return [
            'comment' => ['Open <!-- now -->', 'Open'],
            'arrow' => ['Next -->', 'Next --&gt;'],
            'conditional comment' => ['<!--[if mso]>Hidden<![endif]-->Open', 'Open'],
        ];
    }

    /**
     * Colors with their text, background and border.
     *
     * @return array<string, array{string, string, string, string}>
     */
    public static function colors(): array
    {
        return [
            'filled' => ['red', '#ffffff', '#d62d30', '#d62d30'],
            'outlined' => ['red-t', '#d62d30', '#ffffff', '#d62d30'],
            'disabled' => ['disabled', '#696564', '#eae9e9', '#eae9e9'],
            'outlined primary' => ['primary-t', '#000000', '#ffffff', '#000000'],
            'unknown' => ['unknown', '#ffffff', '#000000', '#000000'],
        ];
    }

    /**
     * Text colors and what they render as.
     *
     * @return array<string, array{string, string}>
     */
    public static function textColors(): array
    {
        return [
            'color' => ['#fde68a', '#fde68a'],
            'theme color' => ['muted', '#eae9e9'],
        ];
    }

    /**
     * Buttons with the dark classes of their cell and link.
     *
     * @return array<string, array{string, string, string}>
     */
    public static function darkButtons(): array
    {
        return [
            'primary' => ['', 'dark-bg-primary dark-border-primary', 'button btn-primary dark-text-primary-text'],
            'outlined primary' => ['color="primary-t"', 'dark-bg-surface dark-border-primary', 'button btn-primary-t dark-text-primary'],
            'named' => ['color="brown"', 'dark-bg-buttons-brown-background dark-border-buttons-brown-background', 'button btn-brown dark-text-buttons-brown-text'],
            'outlined named' => ['color="brown-t"', 'dark-bg-surface dark-border-buttons-brown-background', 'button btn-brown-t dark-text-buttons-brown-background'],
            'named after a theme color' => ['color="accent"', 'dark-bg-primary dark-border-primary', 'button btn-accent dark-text-primary-text'],
            'named after a theme color without a text color' => ['color="quiet"', 'dark-bg-muted dark-border-muted', 'button btn-quiet dark-text-text'],
            'theme text color' => ['text-color="muted"', 'dark-bg-primary dark-border-primary', 'button btn-primary dark-text-muted'],
            'outlined in a color too dark to read' => ['color="disabled-t"', 'dark-bg-surface dark-border-buttons-disabled-background', 'button btn-disabled-t dark-text-buttons-disabled-text'],
            'text color of its own' => ['text-color="#fde68a"', 'dark-bg-primary dark-border-primary', 'button btn-primary dark-text-primary-text'],
        ];
    }

    /**
     * Pale colors and the text that shows on them.
     *
     * @return array<string, array{string, string}>
     */
    public static function paleColors(): array
    {
        return [
            'color of its own' => ['#fde68a', '#000000'],
            'outlined color of its own' => ['#fde68a-t', '#000000'],
            'named without a text color' => ['accent', '#000000'],
            'named with a text color' => ['faint', '#fef3c7'],
            'outlined with a readable text color' => ['disabled-t', '#696564'],
            'outlined with a pale text color' => ['faint-t', '#000000'],
        ];
    }

    /**
     * Buttons that look the same in dark mode.
     *
     * @return array<string, array{string}>
     */
    public static function unchangedButtons(): array
    {
        return [
            'named' => ['color="blue"'],
            'outlined named' => ['color="blue-t"'],
            'color of its own' => ['color="#be185d"'],
            'theme text color' => ['color="#be185d" text-color="primary_text"'],
        ];
    }

    /**
     * Corner radii and what they render as.
     *
     * @return array<string, array{int|string, string, string}>
     */
    public static function radii(): array
    {
        return [
            'number' => [8, '8px', '17%'],
            'text' => ['8', '8px', '17%'],
            'squared' => [0, '0px', '0%'],
            'squared text' => ['0', '0px', '0%'],
            'round' => [100, '100px', '50%'],
        ];
    }

    /**
     * Buttons and the text they send.
     *
     * @return array<string, array{string, string}>
     */
    public static function texts(): array
    {
        return [
            'slot' => ['<x-email::button url="https://example.com">Open</x-email::button>', 'Open: https://example.com'],
            'title' => ['<x-email::button url="https://example.com" title="Open" />', 'Open: https://example.com'],
            'title with markup' => ['<x-email::button url="https://example.com" title="Less < <b>more</b>" />', 'Less < <b>more</b>: https://example.com'],
            'only a comment' => ['<x-email::button url="https://example.com" title="Open"><!-- Label --></x-email::button>', 'Open: https://example.com'],
            'markup' => ['<x-email::button url="https://example.com"><h1>Open</h1> <img src="a.png" alt="now"></x-email::button>', 'Open now: https://example.com'],
            'escaped url' => ['<x-email::button url="https://example.com?a=1&amp;b=2" title="Open" />', 'Open: https://example.com?a=1&b=2'],
            'unescaped url' => ['<x-email::button url="https://example.com?a=1&copy=2" title="Open" />', 'Open: https://example.com?a=1&copy=2'],
            'without a label' => ['<x-email::button url="https://example.com" />', 'https://example.com'],
        ];
    }
}
