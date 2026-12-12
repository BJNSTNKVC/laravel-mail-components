<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Components\Image\Tests\Feature;

use Bjnstnkvc\MailComponents\Tests\Concerns\ChecksEmailClientRules;
use Bjnstnkvc\MailComponents\Tests\Concerns\SendsEmails;
use Bjnstnkvc\MailComponents\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class ImageTest extends TestCase
{
    use ChecksEmailClientRules;
    use SendsEmails;

    #[Test]
    public function it_renders_an_image(): void
    {
        $html = (string) $this->blade('<x-email::image src="https://example.com/image.png" />');

        $this->assertMatchesRegularExpression('/class="content".*class="content__body"\s+align="center".*<img\s+class="img" style="display: block; width: 568px; max-width: 100%; height: auto; border: 0;"\s+src="https:\/\/example.com\/image.png"\s+alt=""\s+width="568"\s+border="0"\s*>/s', $html);
        $this->assertStringNotContainsString('height=', $html);
        $this->assertFollowsEmailClientRules($html);
    }

    #[Test]
    public function it_gives_its_attributes_to_the_image(): void
    {
        $html = (string) $this->blade('<x-email::image src="https://example.com/image.png" id="photo" class="custom" style="border-radius: 8px;" />');

        $this->assertMatchesRegularExpression('/<img\s+class="img custom" style="[^"]*border: 0; border-radius: 8px;" id="photo"/', $html);
        $this->assertSame(1, substr_count($html, 'id="photo"'));
        $this->assertFollowsEmailClientRules($html);
    }

    #[Test]
    public function it_escapes_its_address_once(): void
    {
        $this->blade('<x-email::image src="https://example.com/image.png?a=1&b=2" />')
            ->assertSee('src="https://example.com/image.png?a=1&amp;b=2"', false);

        $this->blade('<x-email::image src="{{ $src }}" />', ['src' => 'https://example.com/image.png?a="1"&b=2'])
            ->assertSee('src="https://example.com/image.png?a=&quot;1&quot;&amp;b=2"', false);
    }

    #[Test]
    public function it_describes_the_image(): void
    {
        $this->blade('<x-email::image src="https://example.com/image.png" alt="Freddie waving" />')
            ->assertSee('alt="Freddie waving"', false);
    }

    #[Test]
    public function it_escapes_its_description_once(): void
    {
        $this->blade('<x-email::image src="https://example.com/image.png" alt="{{ $alt }}" />', ['alt' => '"Freddie" & <b>co</b>'])
            ->assertSee('alt="&quot;Freddie&quot; &amp; &lt;b&gt;co&lt;/b&gt;"', false);
    }

    #[Test]
    public function it_renders_a_custom_size(): void
    {
        $html = (string) $this->blade('<x-email::image src="https://example.com/image.png" width="300" height="200" />');

        $this->assertMatchesRegularExpression('/width: 300px;.*width="300"\s+height="200"/s', $html);
        $this->assertFollowsEmailClientRules($html);
    }

    #[Test]
    #[DataProvider('wideImages')]
    public function it_shrinks_to_fit_the_email_in_classic_outlook(string $blade, string $expected): void
    {
        $html = (string) $this->blade($blade);

        $this->assertMatchesRegularExpression($expected, $html);
        $this->assertFollowsEmailClientRules($html);
    }

    #[Test]
    public function it_takes_its_width_from_the_config(): void
    {
        config(['mail_components.image.width' => 400]);

        $this->blade('<x-email::image src="https://example.com/image.png" />')
            ->assertSee('width: 400px;', false)
            ->assertSee('width="400"', false);
    }

    #[Test]
    public function it_renders_a_responsive_image(): void
    {
        $this->blade('<x-email::layout><x-email::image src="https://example.com/image.png" width="100" is-responsive="true" /></x-email::layout>')
            ->assertSee('class="img img--responsive"', false)
            ->assertSeeInOrder(['@media all and (max-width: 575px)', '.img--responsive {', 'width: 100% !important;', 'height: auto !important;'], false);
    }

    #[Test]
    public function it_takes_the_is_responsive_switch_from_the_config(): void
    {
        config(['mail_components.image.is_responsive' => true]);

        $this->blade('<x-email::image src="https://example.com/image.png" />')->assertSee('class="img img--responsive"', false);
        $this->blade('<x-email::image src="https://example.com/image.png" :is-responsive="false" />')->assertSee('class="img"', false);
    }

    #[Test]
    public function it_renders_only_the_image_outside_a_section(): void
    {
        $html = (string) $this->blade('<x-email::image src="https://example.com/image.png" as-section="false" />');

        $this->assertMatchesRegularExpression('/^\s*<img\s+class="img" style="display: block; width: 600px;[^"]*"\s+src="https:\/\/example.com\/image.png"\s+alt=""\s+width="600"\s+border="0"\s*>\s*$/', $html);
        $this->assertFollowsEmailClientRules($html);
    }

    #[Test]
    public function it_takes_the_as_section_switch_from_the_config(): void
    {
        config(['mail_components.image.as_section' => false]);

        $this->blade('<x-email::image src="https://example.com/image.png" />')->assertDontSee('class="content"', false);
        $this->blade('<x-email::image src="https://example.com/image.png" :as-section="true" />')->assertSee('class="content"', false);
    }

    #[Test]
    public function it_turns_the_section_off_when_bound_to_false(): void
    {
        $this->blade('<x-email::image src="https://example.com/image.png" :as-section="false" />')
            ->assertSee('<img', false)
            ->assertDontSee('class="content"', false);
    }

    #[Test]
    public function it_fits_inside_other_components(): void
    {
        $html = (string) $this->blade(<<<'BLADE'
            <x-email::content background="surface">
                <p>Lorem ipsum</p>
                <x-email::image src="https://example.com/image.png" alt="Freddie" width="100" height="100" as-section="false" />
            </x-email::content>
            BLADE);

        $this->assertSame(1, substr_count($html, '<table'));
        $this->assertMatchesRegularExpression('/<p>Lorem ipsum<\/p>\s*<img\s+class="img"/', $html);
        $this->assertFollowsEmailClientRules($html);
    }

    /**
     * @param  array<string, string>  $data
     */
    #[Test]
    #[DataProvider('texts')]
    public function it_renders_its_description_as_text(string $blade, array $data, string $expected): void
    {
        $this->assertSame($expected, $this->text($blade, $data));
    }

    #[Test]
    public function it_renders_its_description_inside_the_text_around_it(): void
    {
        config(['mail_components.image.as_section' => false]);

        $this->assertSame('Lorem Freddie ipsum', $this->text('Lorem <x-email::image src="https://example.com/image.png" alt="Freddie" /> ipsum'));
    }

    /**
     * Images too wide for the email with the size they get.
     *
     * @return array<string, array{string, string}>
     */
    public static function wideImages(): array
    {
        return [
            'in a section' => [
                '<x-email::image src="https://example.com/image.png" width="1200" height="400" />',
                '/width: 568px;.*width="568"\s+height="189"/s',
            ],
            'outside a section' => [
                '<x-email::image src="https://example.com/image.png" width="1200" height="400" as-section="false" />',
                '/width: 600px;.*width="600"\s+height="200"/s',
            ],
        ];
    }

    /**
     * Images with the text their reader gets.
     *
     * @return array<string, array{string, array<string, string>, string}>
     */
    public static function texts(): array
    {
        return [
            'a description' => ['Lorem <x-email::image src="https://example.com/image.png" alt="Freddie" /> ipsum', [], "Lorem\n\nFreddie\n\nipsum"],
            'an escaped description' => ['<x-email::image src="https://example.com/image.png" alt="{{ $alt }}" />', ['alt' => '"Freddie" & co'], '"Freddie" & co'],
            'no description' => ['<p>Lorem</p><x-email::image src="https://example.com/image.png" /><p>Ipsum</p>', [], "Lorem\n\nIpsum"],
        ];
    }
}
