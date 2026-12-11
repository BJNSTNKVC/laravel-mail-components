<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Tests\Feature\Integration;

use Bjnstnkvc\MailComponents\Tests\Concerns\CompilesViewsApart;
use Bjnstnkvc\MailComponents\Tests\TestCase;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Transport\ArrayTransport;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\View;
use Orchestra\Testbench\Attributes\WithConfig;
use Override;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mime\Email;

#[WithConfig('mail.markdown.theme', 'mail-components::theme')]
class MarkdownMailTest extends TestCase
{
    use CompilesViewsApart;

    /**
     * Load the views of the test emails.
     */
    #[Override]
    protected function setUp(): void
    {
        parent::setUp();

        View::addNamespace('fixtures', __DIR__.'/../../Fixtures/views');
    }

    #[Test]
    public function it_styles_a_markdown_email(): void
    {
        $html = $this->markdown('fixtures::markdown');

        $this->assertMatchesRegularExpression('/<table class="wrapper"[^>]*background-color: #f2f2f2;/', $html);
        $this->assertMatchesRegularExpression('/class="button button-primary"[^>]*background-color: #000000;[^>]*border-radius: 24px;/', $html);
        $this->assertMatchesRegularExpression('/class="panel-content"[^>]*background-color: #ffffff;/', $html);
        $this->assertStringContainsString('.dark-bg-surface { background-color: #1e1e1e !important;', $html);
    }

    #[Test]
    public function it_styles_a_notification(): void
    {
        $html = (string) $this->message()->render();

        $this->assertMatchesRegularExpression('/class="button button-primary"[^>]*background-color: #000000;/', $html);
        $this->assertStringContainsString('prefers-color-scheme: dark', $html);
    }

    #[Test]
    #[WithConfig('mail.default', 'array')]
    public function it_styles_a_sent_notification(): void
    {
        $this->app?->make(AnonymousNotifiable::class)->route('mail', 'john@example.com')->notify(new class($this->message()) extends Notification
        {
            /**
             * Create a new notification instance.
             */
            public function __construct(
                /** Message to send. */
                private readonly MailMessage $message,
            ) {}

            /**
             * Channels the notification is sent through.
             *
             * @return list<string>
             */
            public function via(): array
            {
                return ['mail'];
            }

            /**
             * Message the notification sends.
             */
            public function toMail(): MailMessage
            {
                return $this->message;
            }
        });

        $transport = Mail::mailer('array')->getSymfonyTransport();

        $this->assertInstanceOf(ArrayTransport::class, $transport);

        /** @var SentMessage|null $message */
        $message = $transport->messages()->first();
        $email = $message?->getOriginalMessage();

        $this->assertInstanceOf(Email::class, $email);
        $this->assertStringContainsString('prefers-color-scheme: dark', (string) $email->getHtmlBody());
        $this->assertStringContainsString('Open: https://example.com', (string) $email->getTextBody());
        $this->assertStringNotContainsString('color-scheme', (string) $email->getTextBody());
    }

    #[Test]
    #[WithConfig('mail.markdown.theme', 'default')]
    public function it_styles_a_single_email_that_asks_for_the_theme(): void
    {
        $this->assertStringContainsString('#18181b', (string) $this->message()->render());

        $html = (string) $this->message()->theme('mail-components::theme')->render();

        $this->assertStringNotContainsString('#18181b', $html);
        $this->assertStringContainsString('prefers-color-scheme: dark', $html);
    }

    #[Test]
    #[WithConfig('mail_components.theme', ['primary' => '#4f46e5', 'text' => '#1e1b4b', 'background' => '#e0e7ff', 'font' => "'Open Sans', Georgia", 'radius' => 8], defer: false)]
    #[WithConfig('mail_components.button.width', 240)]
    #[WithConfig('mail_components.button.height', 48)]
    public function it_follows_the_settings_of_the_components(): void
    {
        $html = (string) $this->message()->render();

        $this->assertMatchesRegularExpression('/<table class="wrapper"[^>]*background-color: #e0e7ff;/', $html);
        $this->assertMatchesRegularExpression("/class=\"content-cell\"[^>]*font-family: 'Open Sans', Georgia, sans-serif;[^>]*color: #1e1b4b;/", $html);
        $this->assertMatchesRegularExpression('/class="button button-primary"[^>]*min-width: 244px; background-color: #4f46e5;[^>]*border-width: 14px 12px;[^>]*border-radius: 8px;/', $html);
    }

    #[Test]
    #[WithConfig('mail_components.content.background', 'surface')]
    public function it_gives_the_text_the_background_of_the_content_component(): void
    {
        $this->assertMatchesRegularExpression('/class="inner-body"[^>]*background-color: #ffffff;/', (string) $this->message()->render());
    }

    #[Test]
    public function it_keeps_the_background_of_a_layout_component(): void
    {
        $html = $this->markdown('fixtures::layout');

        $this->assertMatchesRegularExpression('/<body[^>]*background-color: #fef3c7;/', $html);
        $this->assertMatchesRegularExpression('/<table class="wrapper"[^>]*max-width: 600px;/', $html);
        $this->assertDoesNotMatchRegularExpression('/<table class="wrapper"[^>]*background-color/', $html);
    }

    #[Test]
    #[DataProvider('unsupported')]
    public function it_only_uses_css_that_email_clients_support(string $pattern): void
    {
        $this->assertDoesNotMatchRegularExpression($pattern, $this->markdown('fixtures::markdown'));
    }

    /**
     * CSS many email clients drop.
     *
     * @return array<string, array{string}>
     */
    public static function unsupported(): array
    {
        return [
            'variables' => ['/var\(/'],
            'flexbox and grid' => ['/display:\s*(inline-)?(flex|grid)/'],
            'escaped quotes' => ['/&(amp;)?#0?39;/'],
        ];
    }

    /**
     * Notification message with a button.
     */
    private function message(): MailMessage
    {
        return (new MailMessage)
            ->greeting('Hello John Doe')
            ->line('Lorem ipsum')
            ->action('Open', 'https://example.com');
    }

    /**
     * Markup of a markdown email.
     */
    private function markdown(string $view): string
    {
        /** @var view-string $view */
        return (new Mailable)->markdown($view)->render();
    }
}
