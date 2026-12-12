<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Components\Header\Tests\Feature;

use Bjnstnkvc\MailComponents\Tests\Concerns\ChecksEmailClientRules;
use Bjnstnkvc\MailComponents\Tests\Concerns\SendsEmails;
use Bjnstnkvc\MailComponents\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class HeaderTest extends TestCase
{
    use ChecksEmailClientRules;
    use SendsEmails;

    #[Test]
    public function it_renders_the_app_name(): void
    {
        config(['app.name' => 'Freddie', 'app.url' => 'https://example.com']);

        $html = (string) $this->blade('<x-email::header />');

        $this->assertMatchesRegularExpression('/class="header".*role="presentation".*class="header__link"\s+href="https:\/\/example.com"\s+style="[^"]*font-size: 20px; font-weight: 700;[^"]*"\s*>\s*Freddie\s*<\/a>/s', $html);
        $this->assertStringNotContainsString('<img', $html);
    }

    #[Test]
    public function it_gives_its_attributes_to_the_table(): void
    {
        $html = (string) $this->blade('<x-email::header id="top" class="custom" style="background-color: #ffffff;" />');

        $this->assertMatchesRegularExpression('/<table\s+class="header custom" style="width: 100%; table-layout: fixed; background-color: #ffffff;" id="top"/', $html);
        $this->assertFollowsEmailClientRules($html);
    }

    #[Test]
    public function it_renders_its_slot_below_the_app(): void
    {
        config(['app.name' => 'Freddie']);

        $this->blade('<x-email::header>{{ $name }} <strong>Doe</strong></x-email::header>', ['name' => '<b>John</b>'])
            ->assertSeeInOrder(['Freddie', '</a>', 'class="content"', '&lt;b&gt;John&lt;/b&gt; <strong>Doe</strong>'], false);
    }

    #[Test]
    public function it_links_to_the_app(): void
    {
        $this->blade('<x-email::header app-url="https://example.com/?a=1&b=2" />')
            ->assertSee('href="https://example.com/?a=1&amp;b=2"', false);
    }

    #[Test]
    public function it_escapes_the_app_url_once(): void
    {
        $this->blade('<x-email::header app-url="{{ $url }}" />', ['url' => 'https://example.com/?a="1"&b=2'])
            ->assertSee('href="https://example.com/?a=&quot;1&quot;&amp;b=2"', false);
    }

    #[Test]
    public function it_leaves_the_app_name_unlinked_without_an_app_url(): void
    {
        $this->blade('<x-email::header app-url="" />')
            ->assertSee('class="header__link"', false)
            ->assertDontSee('href=', false);
    }

    #[Test]
    public function it_renders_a_logo(): void
    {
        config(['app.name' => 'Freddie']);

        $html = (string) $this->blade('<x-email::header logo="https://example.com/logo.png" width="120" height="50" />');

        $this->assertStringContainsString('src="https://example.com/logo.png"', $html);
        $this->assertMatchesRegularExpression('/alt="Freddie logo"\s+width="120"\s+height="50"/', $html);
        $this->assertStringContainsString('width: 120px; max-width: 100%; height: auto;', $html);
        $this->assertDoesNotMatchRegularExpression('/>\s*Freddie\s*</', $html);
        $this->assertFollowsEmailClientRules($html);
    }

    #[Test]
    public function it_escapes_the_logo(): void
    {
        $this->blade('<x-email::header logo="{{ $logo }}" />', ['logo' => 'https://example.com/logo.png?a="1"&b=2'])
            ->assertSee('src="https://example.com/logo.png?a=&quot;1&quot;&amp;b=2"', false);
    }

    #[Test]
    public function it_takes_its_logo_from_the_config(): void
    {
        config(['mail_components.header' => ['logo' => 'https://example.com/logo.png', 'width' => 120, 'height' => 50]]);

        $this->blade('<x-email::header />')
            ->assertSeeInOrder(['src="https://example.com/logo.png"', 'width="120"', 'height="50"'], false);
    }

    #[Test]
    public function it_translates_the_logo_description(): void
    {
        config(['app.name' => 'Freddie']);

        $this->translate('es', ['header.logo' => 'Logotipo de :app']);

        $this->blade('<x-email::header logo="https://example.com/logo.png" />')->assertSee('alt="Logotipo de Freddie"', false);
    }

    #[Test]
    #[DataProvider('hidden')]
    public function it_hides_the_logo_and_app_name(string $blade): void
    {
        config(['app.name' => 'Freddie', 'mail_components.header.logo' => 'https://example.com/logo.png']);

        $this->blade($blade)
            ->assertDontSee('<img', false)
            ->assertDontSee('Freddie')
            ->assertSee('Lorem ipsum');
    }

    #[Test]
    public function it_gives_the_link_the_text_color_in_classic_outlook(): void
    {
        $this->blade('<x-email::layout><x-email::header /></x-email::layout>')
            ->assertSee('.header__link, .footer__link, .notification__link {', false);
    }

    #[Test]
    #[DataProvider('texts')]
    public function it_renders_the_header_as_text(string $blade, string $expected): void
    {
        config(['app.name' => 'Freddie', 'app.url' => 'https://example.com']);

        $this->assertSame($expected, $this->text($blade));
    }

    /**
     * Headers that leave out the logo and app name.
     *
     * @return array<string, array{string}>
     */
    public static function hidden(): array
    {
        return [
            'the text false' => ['<x-email::header show-logo="false">Lorem ipsum</x-email::header>'],
            'bound false' => ['<x-email::header :show-logo="false">Lorem ipsum</x-email::header>'],
        ];
    }

    /**
     * Headers with the text their reader gets.
     *
     * @return array<string, array{string, string}>
     */
    public static function texts(): array
    {
        return [
            'app name' => ['<x-email::header />', 'Freddie: https://example.com'],
            'logo' => ['<x-email::header logo="https://example.com/logo.png" />', 'Freddie: https://example.com'],
            'own address' => ['<x-email::header app-url="https://example.com/?a=1&b=2" />', 'Freddie: https://example.com/?a=1&b=2'],
            'no address' => ['<x-email::header app-url="" />', 'Freddie'],
            'slot' => ['<x-email::header><p>Lorem ipsum</p></x-email::header>', "Freddie: https://example.com\n\nLorem ipsum"],
            'hidden' => ['<x-email::header show-logo="false">Lorem ipsum</x-email::header>', 'Lorem ipsum'],
        ];
    }
}
