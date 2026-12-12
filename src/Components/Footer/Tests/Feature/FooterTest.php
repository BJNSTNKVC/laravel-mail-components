<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Components\Footer\Tests\Feature;

use Bjnstnkvc\MailComponents\Tests\Concerns\ChecksEmailClientRules;
use Bjnstnkvc\MailComponents\Tests\Concerns\SendsEmails;
use Bjnstnkvc\MailComponents\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class FooterTest extends TestCase
{
    use ChecksEmailClientRules;
    use SendsEmails;

    #[Test]
    public function it_renders_a_footer(): void
    {
        config(['app.name' => 'Freddie']);

        $html = (string) $this->blade('<x-email::footer />');

        $this->assertMatchesRegularExpression('/<table\s+class="footer" style="width: 100%; table-layout: fixed;"\s+role="presentation"/', $html);
        $this->assertStringContainsString(sprintf('Copyright © %s Freddie. All rights reserved.', date('Y')), $html);
        $this->assertStringNotContainsString('<a', $html);
        $this->assertFollowsEmailClientRules($html);
    }

    #[Test]
    public function it_gives_its_attributes_to_the_table(): void
    {
        $html = (string) $this->blade('<x-email::footer id="bottom" class="custom" style="background-color: #ffffff;" />');

        $this->assertMatchesRegularExpression('/<table\s+class="footer custom" style="width: 100%; table-layout: fixed; background-color: #ffffff;" id="bottom"/', $html);
        $this->assertFollowsEmailClientRules($html);
    }

    #[Test]
    public function it_renders_its_slot_above_the_details(): void
    {
        $this->blade('<x-email::footer email="john@example.com">{{ $name }} <strong>Doe</strong></x-email::footer>', ['name' => '<b>John</b>'])
            ->assertSeeInOrder(['class="content"', '&lt;b&gt;John&lt;/b&gt; <strong>Doe</strong>', 'mailto:john@example.com', 'Copyright'], false);
    }

    #[Test]
    public function it_links_the_email(): void
    {
        $this->blade('<x-email::footer email="john@example.com" />')
            ->assertSeeInOrder(['class="footer__link"', 'href="mailto:john@example.com"', '>john@example.com</a>'], false);
    }

    #[Test]
    public function it_escapes_the_email_once(): void
    {
        $this->blade('<x-email::footer email="{{ $email }}" />', ['email' => '"John & Jane" <john@example.com>'])
            ->assertSee('href="mailto:&quot;John &amp; Jane&quot; &lt;john@example.com&gt;"', false)
            ->assertSee('>&quot;John &amp; Jane&quot; &lt;john@example.com&gt;</a>', false);
    }

    #[Test]
    public function it_takes_its_details_from_the_config(): void
    {
        config(['mail_components.footer' => [
            'email' => 'john@example.com',
            'address' => '123 Main Street',
            'city' => 'Rome',
            'zip' => '00100',
            'state' => 'Lazio',
            'country' => 'Italy',
            'phone' => '+1 555 0100',
        ]]);

        $this->blade('<x-email::footer />')
            ->assertSeeInOrder(['>john@example.com</a>', '>123 Main Street, Rome, 00100, Lazio, Italy</a>', '>+1 555 0100</a>'], false);
    }

    #[Test]
    public function it_shows_the_country(): void
    {
        $this->blade('<x-email::footer city="Rome" country="Italy" />')
            ->assertSee('href="https://www.google.com/maps/search/?api=1&amp;query=Rome%2C%20Italy"', false)
            ->assertSee('>Rome, Italy</a>', false);
    }

    #[Test]
    public function it_links_the_full_address_to_a_map(): void
    {
        $html = (string) $this->blade('<x-email::footer state="Lazio" city="Rome" address="123 Main Street" zip="00100" />');

        $this->assertStringContainsString('href="https://www.google.com/maps/search/?api=1&amp;query=123%20Main%20Street%2C%20Rome%2C%2000100%2C%20Lazio"', $html);
        $this->assertStringContainsString('>123 Main Street, Rome, 00100, Lazio</a>', $html);
        $this->assertStringNotContainsString('tel:', $html);
        $this->assertStringNotContainsString('•', $html);
        $this->assertFollowsEmailClientRules($html);
    }

    #[Test]
    public function it_escapes_the_address_once(): void
    {
        $this->blade('<x-email::footer address="{{ $address }}" />', ['address' => 'Doe & Sons <Main Street>'])
            ->assertSee('query=Doe%20%26%20Sons%20%3CMain%20Street%3E"', false)
            ->assertSee('>Doe &amp; Sons &lt;Main Street&gt;</a>', false);
    }

    #[Test]
    public function it_links_the_phone(): void
    {
        $this->blade('<x-email::footer phone="+1 555 0100" />')
            ->assertSeeInOrder(['class="footer__link"', 'href="tel:+15550100"', 'dir="ltr"', '>+1 555 0100</a>'], false)
            ->assertDontSee('•');
    }

    #[Test]
    public function it_separates_the_phone_from_the_address(): void
    {
        $this->blade('<x-email::footer city="Rome" phone="+1 555 0100" />')
            ->assertSeeInOrder(['>Rome</a>', '<span aria-hidden="true">•</span>', '>+1 555 0100</a>'], false);
    }

    #[Test]
    #[DataProvider('hidden')]
    public function it_hides_the_footer(string $blade): void
    {
        $this->assertSame('', trim((string) $this->blade($blade)));
    }

    #[Test]
    public function it_translates_the_copyright(): void
    {
        config(['app.name' => 'John & Jane']);

        $this->translate('es', ['footer.copyright' => '© :app, :year. Todos los derechos reservados.']);

        $this->blade('<x-email::footer />')
            ->assertSee(sprintf('© John &amp; Jane, %s. Todos los derechos reservados.', date('Y')), false)
            ->assertDontSee('Copyright');
    }

    #[Test]
    #[DataProvider('withoutCopyright')]
    public function it_hides_the_copyright(string $blade): void
    {
        $this->blade($blade)
            ->assertDontSee('Copyright')
            ->assertSee('Lorem ipsum');
    }

    #[Test]
    #[DataProvider('spacing')]
    public function it_puts_one_spacer_between_its_parts(string $blade, int $spacers): void
    {
        $this->assertSame($spacers, preg_match_all('/role="presentation"\s+aria-hidden="true"/', (string) $this->blade($blade)));
    }

    #[Test]
    public function it_gives_the_links_the_text_color_in_classic_outlook(): void
    {
        $this->blade('<x-email::layout><x-email::footer email="john@example.com" /></x-email::layout>')
            ->assertSee('.header__link, .footer__link, .notification__link {', false);
    }

    #[Test]
    #[DataProvider('texts')]
    public function it_renders_the_footer_as_text(string $blade, string $expected): void
    {
        config(['app.name' => 'Freddie']);

        $this->assertSame(sprintf($expected, date('Y')), $this->text($blade));
    }

    /**
     * Footers that render nothing.
     *
     * @return array<string, array{string}>
     */
    public static function hidden(): array
    {
        return [
            'the text false' => ['<x-email::footer show="false" email="john@example.com">Lorem ipsum</x-email::footer>'],
            'bound false' => ['<x-email::footer :show="false" email="john@example.com">Lorem ipsum</x-email::footer>'],
        ];
    }

    /**
     * Footers that leave out the copyright line.
     *
     * @return array<string, array{string}>
     */
    public static function withoutCopyright(): array
    {
        return [
            'the text false' => ['<x-email::footer show-copyright="false">Lorem ipsum</x-email::footer>'],
            'bound false' => ['<x-email::footer :show-copyright="false">Lorem ipsum</x-email::footer>'],
        ];
    }

    /**
     * Footers with the number of spacers they render.
     *
     * @return array<string, array{string, int}>
     */
    public static function spacing(): array
    {
        return [
            'copyright' => ['<x-email::footer />', 2],
            'slot' => ['<x-email::footer show-copyright="false">Lorem ipsum</x-email::footer>', 2],
            'slot and copyright' => ['<x-email::footer>Lorem ipsum</x-email::footer>', 3],
            'details and copyright' => ['<x-email::footer email="john@example.com" />', 3],
            'every part' => ['<x-email::footer email="john@example.com">Lorem ipsum</x-email::footer>', 4],
            'phone and address' => ['<x-email::footer city="Rome" phone="+1 555 0100" show-copyright="false" />', 2],
        ];
    }

    /**
     * Footers with the text their reader gets.
     *
     * @return array<string, array{string, string}>
     */
    public static function texts(): array
    {
        return [
            'copyright' => ['<x-email::footer />', 'Copyright © %s Freddie. All rights reserved.'],
            'every part' => [
                '<x-email::footer email="john@example.com" address="123 Main Street" city="Rome" country="Italy" phone="+1 555 0100"><p>Lorem ipsum</p></x-email::footer>',
                "Lorem ipsum\n\njohn@example.com\n\n123 Main Street, Rome, Italy • +1 555 0100\n\nCopyright © %s Freddie. All rights reserved.",
            ],
            'escaped details' => ['<x-email::footer email="john&jane@example.com" address="Doe & Sons" show-copyright="false" />', "john&jane@example.com\n\nDoe & Sons"],
            'only the phone' => ['<x-email::footer phone="+1 555 0100" show-copyright="false" />', '+1 555 0100'],
            'hidden' => ['<x-email::footer show="false">Lorem ipsum</x-email::footer>', ''],
        ];
    }
}
