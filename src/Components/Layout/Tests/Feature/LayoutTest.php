<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Components\Layout\Tests\Feature;

use Bjnstnkvc\MailComponents\Helpers\PlainText;
use Bjnstnkvc\MailComponents\Tests\Concerns\ReadsEmailsLikeOutlook;
use Bjnstnkvc\MailComponents\Tests\Concerns\SendsEmails;
use Bjnstnkvc\MailComponents\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class LayoutTest extends TestCase
{
    use ReadsEmailsLikeOutlook;
    use SendsEmails;

    #[Test]
    public function it_renders_a_layout(): void
    {
        $this->blade('<x-email::layout title="Welcome">Lorem ipsum</x-email::layout>')
            ->assertSee('<title>Welcome</title>', false)
            ->assertSee('Lorem ipsum');
    }

    #[Test]
    public function it_gives_its_attributes_to_the_column(): void
    {
        $html = (string) $this->blade('<x-email::layout id="email" class="custom" style="max-width: 480px;" />');

        $this->assertMatchesRegularExpression('/<table\s+class="wrapper custom" style="[^"]*table-layout: fixed; max-width: 480px;" id="email"/', $html);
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
    public function it_keeps_its_width_in_classic_outlook(): void
    {
        $html = (string) $this->blade('<x-email::layout>Lorem ipsum</x-email::layout>');

        $this->assertMatchesRegularExpression('/<table[^>]*align="center"\s+width="600"[^>]*>\s*<tr>\s*<td>\s*<table\s+class="wrapper"/', $this->outlook($html));
        $this->assertStringContainsString('<o:PixelsPerInch>96</o:PixelsPerInch>', $this->outlook($html));
        $this->assertSame(2, substr_count($this->others($html), '<table'));
    }

    #[Test]
    public function it_turns_dark_with_the_theme(): void
    {
        config(['mail_components.theme.dark.background' => '#0f0e24', 'mail_components.theme.dark.text' => '#e0e7ff']);

        $this->blade('<x-email::layout />')
            ->assertSee('<meta name="color-scheme" content="light dark">', false)
            ->assertSee('@media (prefers-color-scheme: dark)', false)
            ->assertSee('.dark-bg-background { background-color: #0f0e24 !important; color: #e0e7ff !important; color-scheme: dark; }', false)
            ->assertSee('[data-ogsb] .dark-bg-background { background-color: #0f0e24 !important; }', false)
            ->assertSee('[data-ogsc] .dark-text-text { color: #e0e7ff !important; }', false);
    }

    #[Test]
    public function it_prints_only_the_dark_colors_in_use(): void
    {
        $this->blade('<x-email::layout><p class="dark-text-muted">Lorem ipsum</p></x-email::layout>')
            ->assertSee('.dark-text-muted {', false)
            ->assertDontSee('.dark-bg-muted', false)
            ->assertDontSee('.dark-bg-surface', false);
    }

    #[Test]
    public function it_pairs_a_dark_background_with_its_text_color(): void
    {
        $this->blade('<x-email::layout><x-email::content background="primary" /></x-email::layout>')
            ->assertSee('.dark-bg-primary { background-color: #ffffff !important; color: #000000 !important;', false);
    }

    #[Test]
    public function it_stays_under_the_style_limit_of_gmail(): void
    {
        $html = (string) $this->blade(<<<'BLADE'
            <x-email::layout>
                <x-email::content background="surface">Lorem ipsum</x-email::content>
                <x-email::table headers="Name" rows="1:John,2:Jane" />
                <x-email::button url="https://example.com" />
                <x-email::button url="https://example.com" color="primary-t" />
                <x-email::button url="https://example.com" color="black" />
                <x-email::button url="https://example.com" color="black-t" />
                <x-email::button url="https://example.com" color="disabled" />
            </x-email::layout>
            BLADE);

        $this->assertLessThan(8192, strlen((string) strstr((string) strstr($html, '<style'), '</style>', true)));
    }

    #[Test]
    public function it_keeps_component_styles_out_of_the_head(): void
    {
        $html = $this->others((string) $this->blade('<x-email::layout />'));

        $this->assertStringContainsString('@media', $html);
        $this->assertStringNotContainsString('.button', $html);
        $this->assertStringNotContainsString('font-family', strstr($html, '<body', true) ?: $html);
    }

    #[Test]
    public function it_renders_a_custom_background(): void
    {
        $html = (string) $this->blade('<x-email::layout background="#ffffff" />');

        $this->assertSame(2, substr_count($html, 'bgcolor="#ffffff"'));
        $this->assertSame(2, substr_count($html, 'background-color: #ffffff;'));
    }

    #[Test]
    #[DataProvider('imageBackgrounds')]
    public function it_keeps_the_text_of_an_image_readable_until_it_loads(string $background, string $expected): void
    {
        $this->blade('<x-email::layout :background="$background" />', ['background' => $background])
            ->assertSee(sprintf(' .hero--image { background-color: %s !important; }', $expected), false);
    }

    #[Test]
    public function it_renders_a_custom_text_color(): void
    {
        $html = (string) $this->blade('<x-email::layout color="#333333" />');

        $this->assertSame(2, substr_count($html, '; color: #333333;'));
    }

    #[Test]
    public function it_keeps_the_theme_text_color_without_a_setting_of_its_own(): void
    {
        config(['mail_components.layout' => ['background' => '#ffffff']]);

        $this->blade('<x-email::layout />')->assertSee('color: #000000;', false);
    }

    #[Test]
    public function it_gives_nested_tables_its_text_color_in_classic_outlook(): void
    {
        $html = (string) $this->blade('<x-email::layout color="rgb(51, 51, 51)" />');

        $this->assertMatchesRegularExpression('/table \{[^}]*font-size: 16px;\s+color: #333333;/', $this->outlook($html));
        $this->assertMatchesRegularExpression('/\.notification__link \{\s+color: #333333 !important;/', $this->outlook($html));
        $this->assertStringNotContainsString('.footer__link', $this->others($html));
    }

    #[Test]
    #[DataProvider('darkTexts')]
    public function it_keeps_text_readable_on_its_background(string $attributes, string $expected): void
    {
        $html = (string) $this->blade('<x-email::layout '.$attributes.' />');

        $this->assertMatchesRegularExpression(sprintf('/<td\s+class="%s"\s+align="center"/', $expected), $html);
    }

    #[Test]
    public function it_names_the_email_after_its_title(): void
    {
        $this->blade('<x-email::layout title="John & Jane" />')
            ->assertSeeInOrder(['<body', 'role="article"', 'aria-label="John &amp; Jane"'], false);
    }

    #[Test]
    public function it_starts_with_its_preview_text(): void
    {
        $html = (string) $this->blade('<x-email::layout title="Welcome" preview="Lorem ipsum">Dolor</x-email::layout>');

        $this->assertMatchesRegularExpression('/<body[^>]*>\s*<div style="display: none;[^"]*mso-hide: all;">\s*Lorem ipsum &#847;/', $html);
        $this->assertSame(1, substr_count($html, 'Lorem ipsum'));
    }

    #[Test]
    #[DataProvider('missingPreviews')]
    public function it_renders_no_preview_text_unless_given(string $attributes): void
    {
        $this->blade('<x-email::layout '.$attributes.' />')
            ->assertDontSee('mso-hide', false)
            ->assertDontSee('&#847;', false)
            ->assertDontSee('preview', false);
    }

    #[Test]
    public function it_escapes_its_preview_text(): void
    {
        $this->blade('<x-email::layout :preview="$preview" />', ['preview' => 'John & <b>Jane</b>'])
            ->assertSee('John &amp; &lt;b&gt;Jane&lt;/b&gt;', false)
            ->assertDontSee('<b>', false);
    }

    #[Test]
    #[DataProvider('previews')]
    public function it_fills_a_short_preview_text(int $length, int $expected): void
    {
        $html = (string) $this->blade('<x-email::layout :preview="$preview" />', ['preview' => str_repeat('é', $length)]);

        $this->assertSame($expected, substr_count($html, ' &#847;&zwnj;&nbsp;'));
    }

    #[Test]
    public function it_leaves_its_preview_text_out_of_the_plain_text(): void
    {
        $blade = '<x-email::layout preview="Lorem ipsum"><p>Dolor</p></x-email::layout>';

        $this->assertSame('Dolor', $this->text($blade));
        $this->assertSame('Dolor', PlainText::from((string) $this->blade($blade)));
    }

    #[Test]
    public function it_links_a_font_only_when_given(): void
    {
        $this->blade('<x-email::layout />')->assertDontSee('<link', false);

        $this->blade('<x-email::layout font="https://example.com/font.css" />')
            ->assertSee('<link href="https://example.com/font.css" rel="stylesheet">', false);
    }

    #[Test]
    public function it_takes_a_font_as_a_link_tag(): void
    {
        $html = (string) $this->blade('<x-email::layout font="<link href=\'https://example.com/font.css?a=1&b=2\' rel=\'stylesheet\'>" />');

        $this->assertStringContainsString("<link href='https://example.com/font.css?a=1&b=2' rel='stylesheet'>", $this->others($html));
        $this->assertStringNotContainsString('&lt;link', $html);
        $this->assertStringNotContainsString('<link', $this->outlook($html));
    }

    #[Test]
    public function it_links_the_font_of_the_config(): void
    {
        config(['mail_components.layout.font_link' => 'https://example.com/font.css']);

        $this->blade('<x-email::layout />')->assertSee('<link href="https://example.com/font.css" rel="stylesheet">', false);

        $this->blade('<x-email::layout :font="false" />')->assertDontSee('<link', false);
    }

    #[Test]
    public function it_links_no_font_in_classic_outlook(): void
    {
        $html = (string) $this->blade('<x-email::layout font="https://example.com/font.css" />');

        $this->assertStringContainsString('<link', $this->others($html));
        $this->assertStringNotContainsString('<link', $this->outlook($html));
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
    #[DataProvider('outlookFonts')]
    public function it_replaces_only_fonts_classic_outlook_cannot_show(string $family, string $expected, bool $replaced): void
    {
        $html = $this->outlook((string) $this->blade('<x-email::layout :font-family="$family" />', ['family' => $family]));

        $this->assertStringContainsString(sprintf('font-family: %s, sans-serif;', $expected), $html);
        $this->assertSame($replaced, str_contains($html, sprintf('font-family: %s, sans-serif !important;', $expected)));
    }

    #[Test]
    public function it_adds_the_head_slot_to_the_head(): void
    {
        $this->blade(<<<'BLADE'
            <x-email::layout>
                <x-slot:head><meta name="x-example" content="Lorem"></x-slot:head>
                Ipsum
            </x-email::layout>
            BLADE)
            ->assertSeeInOrder(['<meta name="x-example" content="Lorem">', '</head>', 'Ipsum'], false);
    }

    #[Test]
    public function it_escapes_a_head_given_as_text(): void
    {
        $this->blade('<x-email::layout :head="$head" />', ['head' => '<script>'])
            ->assertSee('&lt;script&gt;', false)
            ->assertDontSee('<script>', false);
    }

    #[Test]
    public function it_is_written_in_the_language_of_the_app(): void
    {
        app()->setLocale('pt_BR');

        $html = (string) $this->blade('<x-email::layout />');

        $this->assertSame(2, substr_count($html, ' lang="pt-BR"'));
        $this->assertSame(2, substr_count($html, ' dir="ltr"'));
    }

    #[Test]
    #[DataProvider('languages')]
    public function it_is_read_in_the_direction_of_its_language(string $lang, string $expected): void
    {
        $html = (string) $this->blade('<x-email::layout :lang="$lang" />', ['lang' => $lang]);

        $this->assertSame(2, substr_count($html, sprintf(' dir="%s"', $expected)));
    }

    #[Test]
    public function it_renders_a_custom_direction(): void
    {
        $html = (string) $this->blade('<x-email::layout lang="ar" dir="ltr" />');

        $this->assertSame(2, substr_count($html, ' lang="ar"'));
        $this->assertSame(2, substr_count($html, ' dir="ltr"'));
    }

    #[Test]
    public function it_renders_only_its_slot_as_text(): void
    {
        $this->assertSame("Lorem\n\nIpsum", $this->text('Lorem <p>Ipsum</p>'));
    }

    /**
     * Layout colors and the class of its text.
     *
     * @return array<string, array{string, string}>
     */
    public static function darkTexts(): array
    {
        return [
            'theme colors' => ['', 'dark-text-text'],
            'theme text color' => ['color="primary"', 'dark-text-primary'],
            'text color of its own' => ['color="#333333"', 'dark-text-text'],
            'background of its own' => ['background="#fef3c7"', 'dark-keep'],
            'transparent background' => ['background="transparent"', 'dark-text-text'],
        ];
    }

    /**
     * Attributes that give no preview text.
     *
     * @return array<string, array{string}>
     */
    public static function missingPreviews(): array
    {
        return [
            'none' => [''],
            'empty' => ['preview=""'],
            'null' => [':preview="null"'],
        ];
    }

    /**
     * Lengths of a preview text and the characters filling it.
     *
     * @return array<string, array{int, int}>
     */
    public static function previews(): array
    {
        return [
            'short' => [50, 100],
            'as long as inboxes show' => [150, 0],
            'longer' => [200, 0],
        ];
    }

    /**
     * Font families, their Outlook font and whether it replaces them.
     *
     * @return array<string, array{string, string, bool}>
     */
    public static function outlookFonts(): array
    {
        return [
            'windows font' => ['Georgia', 'Georgia', false],
            'web font' => ['Roboto, Verdana', 'Verdana', true],
        ];
    }

    /**
     * Languages and the direction they are read in.
     *
     * @return array<string, array{string, string}>
     */
    public static function languages(): array
    {
        return [
            'left to right' => ['es', 'ltr'],
            'right to left' => ['ar', 'rtl'],
            'with a region' => ['he_IL', 'rtl'],
            'upper case' => ['FA', 'rtl'],
            'script read from right to left' => ['az-Arab', 'rtl'],
            'script read from left to right' => ['ks-Deva-IN', 'ltr'],
        ];
    }

    /**
     * Layout backgrounds and the color behind images in dark mode.
     *
     * @return array<string, array{string, string}>
     */
    public static function imageBackgrounds(): array
    {
        return [
            'theme color' => ['background', '#f2f2f2'],
            'transparent' => ['transparent', '#ffffff'],
        ];
    }
}
