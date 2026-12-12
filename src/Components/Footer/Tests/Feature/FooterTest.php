<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Components\Footer\Tests\Feature;

use Bjnstnkvc\MailComponents\Tests\Concerns\SendsEmails;
use Bjnstnkvc\MailComponents\Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class FooterTest extends TestCase
{
    use SendsEmails;

    #[Test]
    public function it_renders_a_footer(): void
    {
        $this->blade('<x-email::footer>Lorem ipsum</x-email::footer>')
            ->assertSee('class="footer"', false)
            ->assertSee('Lorem ipsum');
    }

    #[Test]
    public function it_links_the_email(): void
    {
        $this->blade('<x-email::footer email="john@example.com" />')
            ->assertSeeInOrder(['href="mailto:john@example.com"', '>john@example.com</a>'], false);
    }

    #[Test]
    public function it_links_the_full_address_to_a_map(): void
    {
        $this->blade('<x-email::footer state="Lazio" city="Rome" address="123 Main Street" zip="00100" />')
            ->assertSee('href="https://www.google.com/maps/search/?api=1&amp;query=123%20Main%20Street%2C%20Rome%2C%2000100%2C%20Lazio"', false)
            ->assertSee('>123 Main Street, Rome, 00100, Lazio</a>', false)
            ->assertDontSee('tel:', false);
    }

    #[Test]
    public function it_links_the_phone(): void
    {
        $this->blade('<x-email::footer phone="+1 555 0100" />')
            ->assertSeeInOrder(['href="tel:+15550100"', 'dir="ltr"', '>+1 555 0100</a>'], false)
            ->assertDontSee('•');
    }

    #[Test]
    public function it_separates_the_phone_from_the_address(): void
    {
        $this->blade('<x-email::footer city="Rome" phone="+1 555 0100" />')->assertSee('<span aria-hidden="true">•</span>', false);
    }

    #[Test]
    public function it_hides_the_footer(): void
    {
        $this->blade('<x-email::footer show="false">Lorem ipsum</x-email::footer>')
            ->assertDontSee('Lorem ipsum');
    }

    #[Test]
    public function it_shows_the_copyright_by_default(): void
    {
        config(['app.name' => 'Freddie']);

        $this->blade('<x-email::footer />')->assertSee(sprintf('Copyright © %s Freddie. All rights reserved.', date('Y')));
    }

    #[Test]
    public function it_translates_the_copyright(): void
    {
        config(['app.name' => 'John & Jane']);

        $this->translate('es', ['footer.copyright' => '© :app, :year. Todos los derechos reservados.']);

        $this->blade('<x-email::footer />')
            ->assertSee(sprintf('© John & Jane, %s. Todos los derechos reservados.', date('Y')))
            ->assertDontSee('Copyright');

        $this->assertSame(
            sprintf('© John & Jane, %s. Todos los derechos reservados.', date('Y')),
            $this->text('<x-email::footer />'),
        );
    }

    #[Test]
    public function it_hides_the_copyright(): void
    {
        $this->blade('<x-email::footer show-copyright="false" />')->assertDontSee('Copyright');
    }

    #[Test]
    public function it_renders_its_details_as_text(): void
    {
        config(['app.name' => 'Freddie']);

        $this->assertSame(
            sprintf("Lorem ipsum\n\njohn@example.com\n\nRome • +1 555 0100\n\nCopyright © %s Freddie. All rights reserved.", date('Y')),
            $this->text('<x-email::footer email="john@example.com" city="Rome" phone="+1 555 0100">Lorem ipsum</x-email::footer>'),
        );
    }

    #[Test]
    public function it_leaves_out_details_it_does_not_have_in_the_text(): void
    {
        $this->assertSame('+1 555 0100', $this->text('<x-email::footer phone="+1 555 0100" show-copyright="false" />'));
        $this->assertSame('', $this->text('<x-email::footer show="false">Lorem ipsum</x-email::footer>'));
    }
}
