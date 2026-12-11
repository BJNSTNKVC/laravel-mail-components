<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Tests\Feature\Helpers;

use Bjnstnkvc\MailComponents\Helpers\MarkdownTheme;
use Bjnstnkvc\MailComponents\Tests\Concerns\CompilesViewsApart;
use Bjnstnkvc\MailComponents\Tests\TestCase;
use Illuminate\Mail\Markdown;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use Illuminate\View\View;
use PHPUnit\Framework\Attributes\Test;

class MarkdownThemeTest extends TestCase
{
    use CompilesViewsApart;

    #[Test]
    public function it_adds_dark_mode_to_the_head(): void
    {
        $head = $this->markup();

        $this->assertStringContainsString('<meta name="color-scheme" content="light dark">', $head);
        $this->assertStringContainsString('.wrapper { background-color: #121212 !important; color: #f2f2f2 !important; color-scheme: dark !important; }', $head);
        $this->assertStringContainsString('[data-ogsb] .wrapper { background-color: #121212 !important; }', $head);
        $this->assertStringContainsString('[data-ogsc] .wrapper { color: #f2f2f2 !important; }', $head);
    }

    #[Test]
    public function it_keeps_what_an_email_adds_to_the_head(): void
    {
        $this->assertStringEndsWith('<meta name="robots" content="noindex">', $this->markup(['head' => new HtmlString('<meta name="robots" content="noindex">')]));
    }

    #[Test]
    public function it_leaves_dark_colors_out_with_dark_mode_off(): void
    {
        config(['mail_components.dark_mode' => false]);

        $this->assertSame('', $this->markup());
    }

    #[Test]
    public function it_loads_the_web_font_of_the_layout(): void
    {
        config(['mail_components.layout.font_link' => 'https://example.com/font.css?a=1&b=2']);

        $this->assertStringContainsString('<link href="https://example.com/font.css?a=1&amp;b=2" rel="stylesheet">', $this->markup());

        config(['mail_components.layout.font_link' => '<link href="https://example.com/font.css" rel="stylesheet">']);

        $this->assertSame(1, substr_count($this->markup(), '<link href="https://example.com/font.css" rel="stylesheet">'));
    }

    #[Test]
    public function it_gives_classic_outlook_a_font_it_has(): void
    {
        $this->assertStringNotContainsString('[if mso]', $this->markup());

        config(['mail_components.theme.font' => 'Roboto, Verdana']);

        $this->assertMatchesRegularExpression('/<!--\[if mso\]>.*font-family: Verdana, sans-serif !important;.*<!\[endif\]-->/s', $this->markup());
    }

    #[Test]
    public function it_leaves_other_themes_alone(): void
    {
        $view = view('mail-components::theme-head', ['dark' => []]);

        $this->assertInstanceOf(View::class, $view);

        $this->app?->make(Markdown::class)->theme('default');
        $this->app?->make(MarkdownTheme::class)->compose($view);

        $this->assertArrayNotHasKey('head', $view->getData());
    }

    #[Test]
    public function it_follows_the_button_colors(): void
    {
        config([
            'mail_components.button.color' => 'blue',
            'mail_components.theme.buttons.accent' => ['background' => '#be185d'],
        ]);

        $buttons = MarkdownTheme::buttons();

        $this->assertSame('#3fafef', $buttons['primary']->background);
        $this->assertSame('#76bd57', $buttons['success']->background);
        $this->assertSame('#d62d30', $buttons['error']->background);
        $this->assertSame('#be185d', $buttons['accent']->background);
        $this->assertSame('#be185d', $buttons['accent-t']->text);
    }

    #[Test]
    public function it_uses_button_colors_named_like_the_ones_of_laravel(): void
    {
        config(['mail_components.theme.buttons.success' => ['background' => '#166534']]);

        $this->assertSame('#166534', MarkdownTheme::buttons()['success']->background);
    }

    #[Test]
    public function it_gives_only_the_buttons_in_use_dark_colors(): void
    {
        $dark = MarkdownTheme::dark('<a class="button button-primary"><a class="button button-success">');

        $this->assertSame(['background-color' => '#ffffff', 'color' => '#000000', 'color-scheme' => 'dark', 'border-color' => '#ffffff'], $dark['.button-primary']);
        $this->assertArrayNotHasKey('.button-success', $dark);
        $this->assertArrayNotHasKey('.button-black', $dark);
    }

    #[Test]
    public function it_gives_components_inside_the_email_their_dark_colors(): void
    {
        $dark = MarkdownTheme::dark('<table class="content dark-bg-surface"><table class="content dark-keep">');

        $this->assertSame('#1e1e1e', $dark['.dark-bg-surface']['background-color']);
        $this->assertSame('#000000', $dark['.dark-keep']['color']);
        $this->assertArrayNotHasKey('.dark-keep', MarkdownTheme::dark(''));
    }

    #[Test]
    public function it_keeps_text_readable_on_a_background_without_a_dark_color(): void
    {
        config(['mail_components.content.background' => '#fef3c7']);

        $this->assertSame(['color' => '#000000', 'color-scheme' => 'light'], MarkdownTheme::dark('')['.inner-body']);
        $this->assertStringNotContainsString('[data-ogsc] .inner-body {', $this->markup());
    }

    /**
     * Markup added to the head of Laravel's layout.
     *
     * @param  array<string, mixed>  $data
     */
    private function markup(array $data = []): string
    {
        $view = view('mail-components::theme-head', $data);

        $this->assertInstanceOf(View::class, $view);

        $this->app?->make(Markdown::class)->theme(MarkdownTheme::NAME);
        $this->app?->make(MarkdownTheme::class)->compose($view);

        $head = $view->getData()['head'];

        $this->assertInstanceOf(HtmlString::class, $head);

        return Str::squish($head->toHtml());
    }
}
