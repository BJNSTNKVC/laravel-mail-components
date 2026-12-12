<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Tests\Feature\Integration;

use Bjnstnkvc\MailComponents\Tests\Concerns\ChecksEmailClientRules;
use Bjnstnkvc\MailComponents\Tests\Concerns\CompilesViewsApart;
use Bjnstnkvc\MailComponents\Tests\TestCase;
use Illuminate\Mail\Transport\ArrayTransport;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\HtmlString;
use Orchestra\Testbench\Attributes\WithConfig;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mime\Email;

#[WithConfig('mail.default', 'array')]
#[WithConfig('mail_components.notifications', true)]
class NotificationMailTest extends TestCase
{
    use ChecksEmailClientRules;
    use CompilesViewsApart;

    #[Test]
    public function it_sends_a_notification_built_from_the_components(): void
    {
        $html = (string) $this->send($this->message())->getHtmlBody();

        $this->assertStringContainsString('<meta name="generator" content="mail-components">', $html);
        $this->assertStringContainsString('class="header__link"', $html);
        $this->assertMatchesRegularExpression('/<h1 style="margin: 16px 0; font-size: 32px; font-weight: 700;">\s+Hello John Doe\s+<\/h1>/', $html);
        $this->assertMatchesRegularExpression('/<p style="margin: 16px 0;">\s+Lorem ipsum\s+<\/p>/', $html);
        $this->assertMatchesRegularExpression('/class="button btn-primary[^"]*"[^>]*href="https:\/\/example.com\/reset\?token=1&amp;email=john%40example.com"/', $html);
        $this->assertMatchesRegularExpression('/<p style="margin: 16px 0;">\s+Dolor sit amet\s+<\/p>/', $html);
        $this->assertMatchesRegularExpression('/Regards,<br>\s+Laravel\s+<\/p>/', $html);
        $this->assertStringContainsString('class="subcopy', $html);
        $this->assertStringContainsString('class="footer"', $html);
    }

    #[Test]
    public function it_sends_the_text_version_built_from_the_components(): void
    {
        $this->assertSame(<<<'TEXT'
            Laravel: http://localhost

            Hello John Doe

            Lorem ipsum

            Reset Password: https://example.com/reset?token=1&email=john%40example.com

            Dolor sit amet

            Regards,
            Laravel

            If you're having trouble clicking the "Reset Password" button, copy and paste the URL below into your web browser: https://example.com/reset?token=1&email=john%40example.com

            Copyright © 2026 Laravel. All rights reserved.
            TEXT, str_replace(date('Y'), '2026', (string) $this->send($this->message())->getTextBody()));
    }

    #[Test]
    public function it_names_the_email_after_its_subject(): void
    {
        $this->assertStringContainsString('<title>Reset Password Notification</title>', (string) $this->send($this->message()->subject('Reset Password Notification'))->getHtmlBody());
        $this->assertStringContainsString('<title>Laravel</title>', (string) $this->send($this->message())->getHtmlBody());
    }

    #[Test]
    #[DataProvider('greetings')]
    public function it_greets_by_the_level_without_a_greeting(string $level, string $greeting): void
    {
        $html = (string) $this->send((new MailMessage)->level($level)->line('Lorem ipsum'))->getHtmlBody();

        $this->assertMatchesRegularExpression("/<h1[^>]*>\s+$greeting\s+<\/h1>/", $html);
    }

    #[Test]
    #[DataProvider('levels')]
    public function it_colors_the_button_by_the_level(string $level, string $color): void
    {
        $html = (string) $this->send($this->message()->level($level))->getHtmlBody();

        $this->assertMatchesRegularExpression("/bgcolor=\"$color\"[^>]*style=\"width: 200px; height: 40px; background-color: $color;/", $html);
    }

    #[Test]
    public function it_reads_markdown_in_the_lines(): void
    {
        $html = (string) $this->send((new MailMessage)->line('Lorem **ipsum** [dolor](https://example.com) <b>sit</b> [amet](javascript:alert(1))'))->getHtmlBody();

        $this->assertStringContainsString('Lorem <strong>ipsum</strong> <a href="https://example.com">dolor</a> &lt;b&gt;sit&lt;/b&gt; <a>amet</a>', $html);
    }

    #[Test]
    public function it_keeps_the_html_of_html_lines(): void
    {
        $html = (string) $this->send((new MailMessage)->line(new HtmlString('Lorem <em>ipsum</em>')))->getHtmlBody();

        $this->assertStringContainsString('Lorem <em>ipsum</em>', $html);
    }

    #[Test]
    public function it_signs_off_with_the_salutation(): void
    {
        $html = (string) $this->send($this->message()->salutation('Thanks, *Freddie*'))->getHtmlBody();

        $this->assertMatchesRegularExpression('/<p style="margin: 16px 0;">\s+Thanks, <em>Freddie<\/em>\s+<\/p>/', $html);
        $this->assertStringNotContainsString('Regards,', $html);
    }

    #[Test]
    public function it_leaves_out_the_button_and_subcopy_without_an_action(): void
    {
        $html = (string) $this->send((new MailMessage)->line('Lorem ipsum'))->getHtmlBody();

        $this->assertStringNotContainsString('class="button', $html);
        $this->assertStringNotContainsString('class="subcopy', $html);
    }

    #[Test]
    public function it_links_the_address_of_the_action_in_the_subcopy(): void
    {
        $html = (string) $this->send($this->message())->getHtmlBody();

        $this->assertMatchesRegularExpression('/If you&#039;re having trouble clicking the &quot;Reset Password&quot; button, copy and paste the URL below\ninto your web browser:\s+<a\s+class="notification__link"\s+href="https:\/\/example.com\/reset\?token=1&amp;email=john%40example.com"\s+style="color: inherit; word-break: break-all;"\s+>https:\/\/example.com\/reset\?token=1&amp;email=john%40example.com<\/a>/', $html);
    }

    #[Test]
    #[WithConfig('mail_components.footer.email', 'john@example.com')]
    #[WithConfig('mail_components.header.show', false)]
    public function it_follows_the_settings_of_the_components(): void
    {
        $html = (string) $this->send($this->message())->getHtmlBody();

        $this->assertStringContainsString('href="mailto:john@example.com"', $html);
        $this->assertStringNotContainsString('class="header__link"', $html);
    }

    #[Test]
    public function it_translates_laravels_lines(): void
    {
        Lang::addLines([
            '*.Hello!' => '¡Hola!',
            '*.Regards,' => 'Saludos,',
            "*.If you're having trouble clicking the \":actionText\" button, copy and paste the URL below\ninto your web browser:" => 'Si tienes problemas con el botón ":actionText", copia esta dirección en tu navegador:',
        ], 'es');

        App::setLocale('es');

        $text = (string) $this->send((new MailMessage)->action('Restablecer', 'https://example.com'))->getTextBody();

        $this->assertStringContainsString('¡Hola!', $text);
        $this->assertStringContainsString('Saludos,', $text);
        $this->assertStringContainsString('Si tienes problemas con el botón "Restablecer", copia esta dirección en tu navegador: https://example.com', $text);
    }

    #[Test]
    public function it_escapes_the_text_of_the_notification(): void
    {
        $html = (string) $this->send($this->message()->greeting('<b>John</b>')->salutation('<i>Freddie</i>')->action('<u>Open</u>', 'https://example.com'))->getHtmlBody();

        $this->assertStringNotContainsString('<b>John</b>', $html);
        $this->assertStringNotContainsString('<i>Freddie</i>', $html);
        $this->assertStringNotContainsString('<u>Open</u>', $html);
        $this->assertStringContainsString('&quot;&lt;u&gt;Open&lt;/u&gt;&quot; button', $html);
    }

    #[Test]
    public function it_sends_a_notification_every_email_client_can_show(): void
    {
        $this->assertFollowsEmailClientRules((string) $this->send($this->message())->getHtmlBody());
        $this->assertFollowsEmailClientRules((string) $this->send($this->message()->error())->getHtmlBody());
    }

    #[Test]
    #[WithConfig('mail_components.notifications', false)]
    public function it_sends_laravels_template_with_the_switch_off(): void
    {
        $email = $this->send($this->message());

        $this->assertStringContainsString('class="inner-body"', (string) $email->getHtmlBody());
        $this->assertStringNotContainsString('<meta name="generator" content="mail-components">', (string) $email->getHtmlBody());
        $this->assertStringContainsString('# Hello John Doe', (string) $email->getTextBody());
    }

    #[Test]
    public function it_keeps_a_template_of_the_notifications_own(): void
    {
        $email = $this->send($this->message()->view('mail-components::theme-head', ['dark' => []]));

        $this->assertStringNotContainsString('Hello John Doe', (string) $email->getHtmlBody());
    }

    /**
     * Levels and the greeting Laravel gives them.
     *
     * @return array<string, array{string, string}>
     */
    public static function greetings(): array
    {
        return [
            'info' => ['info', 'Hello!'],
            'success' => ['success', 'Hello!'],
            'error' => ['error', 'Whoops!'],
        ];
    }

    /**
     * Levels and the background of their button.
     *
     * @return array<string, array{string, string}>
     */
    public static function levels(): array
    {
        return [
            'info' => ['info', '#000000'],
            'success' => ['success', '#4b8233'],
            'error' => ['error', '#d62d30'],
        ];
    }

    /**
     * Password reset message with a button.
     */
    private function message(): MailMessage
    {
        return (new MailMessage)
            ->greeting('Hello John Doe')
            ->line('Lorem ipsum')
            ->action('Reset Password', 'https://example.com/reset?token=1&email=john%40example.com')
            ->line('Dolor sit amet');
    }

    /**
     * Send a notification and return what its reader gets.
     */
    private function send(MailMessage $message): Email
    {
        $this->app?->make(AnonymousNotifiable::class)->route('mail', 'john@example.com')->notify(new class($message) extends Notification
        {
            /**
             * Create a new notification instance.
             *
             * @param  MailMessage  $message  Message to send.
             */
            public function __construct(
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

        /** @var SentMessage|null $sent */
        $sent = $transport->messages()->last();
        $email = $sent?->getOriginalMessage();

        $this->assertInstanceOf(Email::class, $email);

        return $email;
    }
}
