<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Tests\Feature\Helpers;

use Bjnstnkvc\MailComponents\Tests\Concerns\SendsEmails;
use Bjnstnkvc\MailComponents\Tests\TestCase;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Blade;
use PHPUnit\Framework\Attributes\Test;

class PlainTextPartTest extends TestCase
{
    use SendsEmails;

    #[Test]
    public function it_adds_a_plain_text_version(): void
    {
        $email = $this->deliver($this->mailable('<p>Hello {{ $name }}</p>', ['name' => "John O'Doe"]));

        $this->assertSame("Hello John O'Doe", $email->getTextBody());
        $this->assertStringContainsString('<p>Hello John O&#039;Doe</p>', (string) $email->getHtmlBody());
    }

    #[Test]
    public function it_gives_each_email_its_own_text(): void
    {
        $this->assertSame('Lorem', $this->deliver($this->mailable('Lorem'))->getTextBody());
        $this->assertSame('Ipsum', $this->deliver($this->mailable('Ipsum'))->getTextBody());
    }

    #[Test]
    public function it_reads_markup_passed_without_a_view(): void
    {
        $html = Blade::render('<x-email::layout><x-email::button url="https://example.com">Open</x-email::button></x-email::layout>', deleteCachedView: true);

        $this->assertSame('Open (https://example.com)', $this->deliver((new Mailable)->html($html))->getTextBody());
    }

    #[Test]
    public function it_leaves_an_email_with_a_text_view_alone(): void
    {
        $email = $this->deliver($this->withText($this->mailable('Lorem ipsum')));

        $this->assertSame('Hello from a text view', trim((string) $email->getTextBody()));
    }

    #[Test]
    public function it_leaves_an_email_without_the_components_alone(): void
    {
        $this->assertNull($this->deliver($this->email('fixtures::without-components'))->getTextBody());
    }

    #[Test]
    public function it_leaves_an_email_without_html_alone(): void
    {
        $email = $this->deliver($this->withText(new Mailable));

        $this->assertNull($email->getHtmlBody());
        $this->assertSame('Hello from a text view', trim((string) $email->getTextBody()));
    }

    #[Test]
    public function it_adds_no_empty_text(): void
    {
        $this->assertNull($this->deliver($this->mailable('<x-email::new-line />'))->getTextBody());
    }

    #[Test]
    public function it_can_be_turned_off(): void
    {
        config(['mail_components.plain_text' => false]);

        $this->assertNull($this->deliver($this->mailable('Lorem ipsum'))->getTextBody());
    }

    #[Test]
    public function it_attaches_embedded_images_once(): void
    {
        $email = $this->deliver($this->email('fixtures::embedded'));

        $this->assertSame('Freddie', $email->getTextBody());
        $this->assertCount(1, $email->getAttachments());
    }

    #[Test]
    public function it_renders_html_again_after_the_text(): void
    {
        $this->deliver($this->mailable('<x-email::content>Lorem ipsum</x-email::content>'));

        $this->blade('<x-email::content>Lorem ipsum</x-email::content>')->assertSee('<table', false);
    }

    /**
     * Email with a component inside the Layout.
     *
     * @param  array<string, mixed>  $data
     */
    private function mailable(string $blade, array $data = []): Mailable
    {
        return $this->email('fixtures::component', ['blade' => $blade, 'data' => $data]);
    }

    /**
     * Email with a text view of its own.
     */
    private function withText(Mailable $mailable, string $view = 'fixtures::own-text'): Mailable
    {
        /** @var view-string $view */
        return $mailable->text($view);
    }
}
