<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Tests\Feature\Integration;

use Bjnstnkvc\MailComponents\Tests\Concerns\ChecksEmailClientRules;
use Bjnstnkvc\MailComponents\Tests\Concerns\SendsEmails;
use Bjnstnkvc\MailComponents\Tests\TestCase;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class EmailClientRulesTest extends TestCase
{
    use ChecksEmailClientRules;
    use SendsEmails;

    #[Test]
    #[DataProvider('components')]
    public function it_renders_a_component_every_email_client_can_show(string ...$blades): void
    {
        foreach ($blades as $blade) {
            $html = (string) $this->blade($blade);

            $this->assertStringContainsString('<table', $html);
            $this->assertFollowsEmailClientRules($html);
        }
    }

    #[Test]
    public function it_checks_every_component(): void
    {
        $components = [];

        /** @var string $directory */
        foreach (File::directories(__DIR__.'/../../../src/Components') as $directory) {
            $components[] = Str::kebab(basename($directory));
        }

        $this->assertEqualsCanonicalizing($components, array_keys(self::components()));

        foreach (self::components() as $name => $blades) {
            foreach ($blades as $blade) {
                $this->assertStringContainsString("<x-email::$name", $blade);
            }
        }
    }

    #[Test]
    public function it_sends_an_email_every_email_client_can_show(): void
    {
        $html = (string) $this->deliver($this->email('fixtures::mail', ['name' => 'John Doe']))->getHtmlBody();

        $this->assertFollowsEmailClientRules($html);
    }

    #[Test]
    public function it_keeps_a_branded_email_within_the_rules(): void
    {
        config([
            'mail_components.theme.primary' => 'rgb(79, 70, 229)',
            'mail_components.theme.background' => 'hsl(226, 100%, 94%)',
            'mail_components.theme.surface' => '#fff',
            'mail_components.theme.muted' => 'rgb(199 210 254)',
            'mail_components.theme.font' => "'Open Sans', Georgia",
            'mail_components.layout.font_link' => 'https://example.com/font.css',
            'mail_components.content.background' => 'background',
            'mail_components.grid.background' => 'muted',
            'mail_components.hero.background' => 'primary',
            'mail_components.spacer.background' => 'muted',
            'mail_components.subcopy.background' => 'background',
            'mail_components.table.background' => 'background',
        ]);

        $html = (string) $this->deliver($this->email('fixtures::mail', ['name' => 'John Doe']))->getHtmlBody();

        $this->assertStringContainsString('bgcolor="#4f46e5"', $html);
        $this->assertFollowsEmailClientRules($html);
    }

    #[Test]
    #[DataProvider('mistakes')]
    public function it_notices_what_email_clients_do_not_support(string $html, string $rule): void
    {
        $this->assertSame([$rule], $this->brokenRules($html));
    }

    #[Test]
    #[DataProvider('mistakes')]
    public function it_notices_mistakes_only_classic_outlook_reads(string $html, string $rule): void
    {
        $this->assertSame([$rule], $this->brokenRules("<!--[if mso]>$html<![endif]-->"));
    }

    #[Test]
    public function it_allows_shapes_only_in_classic_outlook(): void
    {
        $shape = '<v:rect fill="true" style="width: 600px; v-text-anchor: middle;"></v:rect>';

        $this->assertFollowsEmailClientRules("<!--[if mso]>$shape<![endif]-->");
        $this->assertSame(['<v:rect> is not supported.'], $this->brokenRules($shape));
    }

    /**
     * Components with the settings that change their markup.
     *
     * @return array<string, non-empty-list<string>>
     */
    public static function components(): array
    {
        return [
            'button' => [
                '<x-email::button url="https://example.com/?a=1&amp;b=2" title="Open" />',
                '<x-email::button url="https://example.com" color="blue-t" title="Open" />',
                '<x-email::button url="https://example.com" color="rgb(79, 70, 229)" radius="8" title="Open" />',
                '<x-email::button url="https://example.com" color="transparent" title="Open" />',
                '<x-email::button url="https://example.com" width="120" height="50" text-color="text" target="_self"><strong>Open</strong></x-email::button>',
            ],
            'content' => [
                '<x-email::content>Lorem ipsum</x-email::content>',
                '<x-email::content background="surface" style="font-size: 14px;">Lorem ipsum</x-email::content>',
            ],
            'footer' => [
                '<x-email::footer />',
                '<x-email::footer email="john@example.com" address="123 Main Street" city="Rome" phone="+1 555 0100">Lorem ipsum</x-email::footer>',
                '<x-email::footer address="123 Main Street" city="Rome" zip="00100" state="Lazio" country="Italy" show-copyright="false" id="bottom" />',
            ],
            'grid' => [
                '<x-email::grid>Lorem ipsum</x-email::grid>',
                '<x-email::grid background="surface" columns="3"><x-slot:one style="color: #000000;">One</x-slot:one><x-slot:two>Two</x-slot:two><x-slot:three>Three</x-slot:three></x-email::grid>',
                '<x-email::grid columns="4" spacing="none" one="Lorem & ipsum" two="Dolor" three="Sit" four="Amet" />',
                '<x-email::grid columns="2" background="#fef3c7" spacing="top" id="features" style="font-size: 14px;"><x-slot:one align="left" valign="middle">Lorem</x-slot:one><x-slot:two>Ipsum</x-slot:two></x-email::grid>',
            ],
            'header' => [
                '<x-email::header />',
                '<x-email::header logo="https://example.com/logo.png" />',
                '<x-email::header app-url="" logo="https://example.com/logo.png" width="120" height="50" id="top">Lorem ipsum</x-email::header>',
                '<x-email::header show-logo="false">Lorem ipsum</x-email::header>',
            ],
            'hero' => [
                '<x-email::hero background="surface" title="Welcome" subtitle="Lorem ipsum" button="Open" button-url="https://example.com" />',
                '<x-email::hero background="https://example.com/hero.png" title="Welcome" button="Open" button-url="https://example.com" />',
                '<x-email::hero background="#1e3a8a" height="0" id="welcome" style="font-size: 18px;" title="Lorem & ipsum" subtitle="Dolor" />',
                '<x-email::hero background="primary"><x-slot:title><h2>Welcome</h2></x-slot:title> <x-slot:button><x-email::button url="https://example.com" color="white">Open</x-email::button></x-slot:button> </x-email::hero>',
            ],
            'image' => [
                '<x-email::image src="https://example.com/image.png" width="300" />',
                '<x-email::image src="https://example.com/image.png" alt="Lorem ipsum" width="600" height="200" is-responsive="true" />',
                '<x-email::image src="https://example.com/image.png" />',
                '<x-email::content><p>Lorem</p><x-email::image src="https://example.com/image.png?a=1&b=2" alt="Lorem & ipsum" width="1200" height="400" as-section="false" id="photo" style="border-radius: 8px;" /></x-email::content>',
            ],
            'layout' => [
                '<x-email::layout>Lorem ipsum</x-email::layout>',
                '<x-email::layout preview="Lorem & ipsum">Lorem ipsum</x-email::layout>',
                '<x-email::layout background="transparent" font="https://example.com/font.css" lang="ar">Lorem ipsum</x-email::layout>',
                '<x-email::layout background="rgb(254, 243, 199)" color="primary" font="<link href=\'https://example.com/font.css\' rel=\'stylesheet\'>" font-family="Roboto, Verdana">Lorem ipsum</x-email::layout>',
            ],
            'spacer' => [
                '<x-email::spacer />',
                '<x-email::spacer height="2" background="border" />',
            ],
            'subcopy' => [
                '<x-email::subcopy>Lorem ipsum</x-email::subcopy>',
                '<x-email::subcopy background="surface">Lorem ipsum</x-email::subcopy>',
                '<x-email::subcopy background="#fef3c7" id="help" style="font-size: 14px;"><p>Lorem <a href="https://example.com">ipsum</a></p></x-email::subcopy>',
            ],
            'table' => [
                '<x-email::table headers="First name, Last name" rows="1:John|Doe, 2:Jane|Doe" row-index="true" />',
                '<x-email::table background="transparent" header-background="transparent" headers="Name" rows="1:John" />',
                '<x-email::table background="#1e3a8a" header-background="primary" id="orders" style="font-size: 18px;" headers="Time, Link" rows="1:10:30|https://example.com, 2:Lorem &amp; ipsum" />',
                '<x-email::table :model="[[\'first_name\' => \'John\', \'email\' => \'john@example.com\']]" row-index="true" />',
                '<x-email::table rows="John|Doe, Jane|Doe" />',
            ],
        ];
    }

    /**
     * Markup that breaks in an inbox, with the rule it breaks.
     *
     * @return array<string, array{string, string}>
     */
    public static function mistakes(): array
    {
        return [
            'email Gmail cuts off' => [str_repeat('Lorem ipsum ', 9000), 'Gmail cuts off emails over 102 KB.'],
            'style block Gmail drops' => ['<style>'.str_repeat('p { margin: 0; } ', 500).'</style>', 'Gmail drops style blocks over 8192 characters.'],
            'imported stylesheet' => ['<style>@import url("https://example.com/font.css");</style>', '@import is not supported.'],
            'script' => ['<script></script>', '<script> is not supported.'],
            'form' => ['<form></form>', '<form> is not supported.'],
            'vector image' => ['<svg></svg>', '<svg> is not supported.'],
            'tag left open' => ['<p title="Lorem>ipsum</p>', 'A tag is not closed.'],
            'unescaped quote' => ['<p title="Lorem "ipsum" dolor">Lorem</p>', '<p> has an unescaped quote.'],
            'repeated attribute' => ['<p style="margin: 0;" style="color: #000000;">Lorem</p>', '<p> has more than one style.'],
            'event handler' => ['<p onclick="open()">Lorem</p>', '<p onclick="open()"> is not supported.'],
            'relative link' => ['<a href="/docs">Lorem</a>', '<a href="/docs"> is not a full address.'],
            'link without an address' => ['<a href="">Lorem</a>', '<a href=""> is not a full address.'],
            'link running a script' => ['<a href="javascript:open()">Lorem</a>', '<a href="javascript:open()"> is not a full address.'],
            'embedded image data' => ['<img src="data:image/gif;base64,R0lGODlhAQABAAAAACw=" alt="" width="1">', '<img src="data:image/gif;base64,R0lGODlhAQABAAAAACw="> is not a full address.'],
            'color as an image' => ['<td background="#ffffff"></td>', '<td background="#ffffff"> is not a full address.'],
            'color name as an image' => ['<td style="background-image: url(transparent);"></td>', 'CSS url(transparent) is not a full address.'],
            'automatic size' => ['<table height="auto"></table>', '<table height="auto"> is not a size.'],
            'background attribute other than hex' => ['<td bgcolor="transparent"></td>', '<td bgcolor="transparent"> is not a hex color.'],
            'image without a description' => ['<img src="https://example.com/image.png" width="100">', '<img> has no alt.'],
            'image without a width' => ['<img src="https://example.com/image.png" alt="">', '<img> has no width in pixels that fits the email.'],
            'image wider than the email' => ['<img src="https://example.com/image.png" alt="" width="601">', '<img> has no width in pixels that fits the email.'],
            'variable' => ['<p style="color: var(--text);">Lorem</p>', 'CSS has a variable.'],
            'variable in a style block' => ['<style>p { color: var(--text); }</style>', 'CSS has a variable.'],
            'calculation' => ['<p style="width: calc(100% - 16px);">Lorem</p>', 'CSS has a calculation.'],
            'gradient' => ['<p style="background-image: linear-gradient(#000000, #ffffff);">Lorem</p>', 'CSS has a gradient.'],
            'see-through color' => ['<p style="color: rgba(0, 0, 0, 0.5);">Lorem</p>', 'CSS has a see-through color.'],
            'see-through hex color' => ['<p style="color: #00000080;">Lorem</p>', 'CSS has a see-through color.'],
            'modern color' => ['<p style="color: oklch(0.5 0.2 270);">Lorem</p>', 'CSS has a modern color.'],
            'relative unit' => ['<p style="font-size: 1.5rem;">Lorem</p>', 'CSS has a unit classic Outlook ignores.'],
            'font escaped twice' => ['<p style="font-family: &amp;#039;Open Sans&amp;#039;">Lorem</p>', 'CSS has twice escaped text.'],
            'flexbox' => ['<div style="display: flex;"></div>', 'CSS value display: flex is not supported.'],
            'grid in a media query' => ['<style>@media (max-width: 575px) { div { display: inline-grid !important; } }</style>', 'CSS value display: inline-grid !important is not supported.'],
            'negative margin' => ['<p style="margin: 0 -8px;">Lorem</p>', 'CSS value margin: 0 -8px is not supported.'],
            'property without a value' => ['<p style="color: ;">Lorem</p>', 'CSS value color:  is not supported.'],
            'positioned element' => ['<div style="position: absolute;"></div>', 'CSS property position is not supported.'],
            'shadow' => ['<div style="box-shadow: 0 0 4px #000000;"></div>', 'CSS property box-shadow is not supported.'],
            'color scheme outside a style block' => ['<div style="color-scheme: dark;"></div>', 'CSS property color-scheme is not supported.'],
        ];
    }
}
