<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Tests\Feature\Helpers;

use Bjnstnkvc\MailComponents\Helpers\NotificationMarkdown;
use Bjnstnkvc\MailComponents\Helpers\PlainTextPart;
use Bjnstnkvc\MailComponents\Tests\Concerns\CompilesViewsApart;
use Bjnstnkvc\MailComponents\Tests\TestCase;
use Illuminate\Contracts\View\Factory;
use Illuminate\Mail\Markdown;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\View;
use League\CommonMark\Extension\Strikethrough\StrikethroughExtension;
use Orchestra\Testbench\Attributes\WithConfig;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class NotificationMarkdownTest extends TestCase
{
    use CompilesViewsApart;

    #[Test]
    public function it_takes_the_place_of_laravels_markdown_renderer(): void
    {
        $this->assertInstanceOf(NotificationMarkdown::class, $this->app?->make(Markdown::class));
    }

    #[Test]
    #[WithConfig('mail.markdown.theme', 'mail-components::theme')]
    #[WithConfig('mail.markdown.paths', ['/tmp/mail'])]
    #[WithConfig('mail.markdown.extensions', [StrikethroughExtension::class])]
    public function it_keeps_the_settings_of_laravels_renderer(): void
    {
        $markdown = NotificationMarkdown::from(new Markdown(app(Factory::class), ['theme' => 'mail-components::theme', 'paths' => ['/tmp/mail']]));

        $this->assertSame('mail-components::theme', $markdown->getTheme());
        $this->assertContains('/tmp/mail/html', $markdown->htmlComponentPaths());
        $this->assertStringContainsString('<del>Lorem</del>', (string) Markdown::parse('~~Lorem~~'));
    }

    #[Test]
    public function it_keeps_a_renderer_that_has_the_template_already(): void
    {
        $markdown = NotificationMarkdown::from(new Markdown(app(Factory::class)));

        $this->assertSame($markdown, NotificationMarkdown::from($markdown));
    }

    #[Test]
    #[WithConfig('mail_components.notifications', true)]
    public function it_renders_notifications_with_the_components(): void
    {
        $html = $this->html();

        $this->assertStringContainsString(PlainTextPart::MARK, $html);
        $this->assertStringContainsString('class="content__body"', $html);
        $this->assertStringNotContainsString('class="inner-body"', $html);
    }

    #[Test]
    #[WithConfig('mail_components.notifications', true)]
    #[WithConfig('mail.markdown.theme', 'default')]
    public function it_keeps_the_markdown_theme_off_the_components(): void
    {
        $html = $this->html();

        $this->assertStringNotContainsString('#18181b', $html);
        $this->assertMatchesRegularExpression('/<table\s+class="header" style="width: 100%; table-layout: fixed;"/', $html);
    }

    #[Test]
    #[WithConfig('mail_components.notifications', true)]
    public function it_renders_the_text_of_notifications_from_the_components(): void
    {
        $text = $this->text();

        $this->assertStringStartsWith("Laravel: http://localhost\n\nHello John Doe\n\nLorem ipsum\n\nOpen: https://example.com", $text);
        $this->assertStringNotContainsString('<', $text);
    }

    #[Test]
    public function it_leaves_notifications_to_laravel_by_default(): void
    {
        $this->assertStringContainsString('class="inner-body"', $this->html());

        $text = $this->text();

        $this->assertStringStartsWith('Laravel: http://localhost', $text);
        $this->assertStringContainsString('# Hello John Doe', $text);
    }

    #[Test]
    #[DataProvider('switches')]
    public function it_reads_the_switch_as_a_boolean(mixed $value, bool $on): void
    {
        config(['mail_components.notifications' => $value]);

        $this->assertSame($on, str_contains($this->html(), PlainTextPart::MARK));
    }

    #[Test]
    #[WithConfig('mail_components.notifications', true)]
    public function it_leaves_other_markdown_views_to_laravel(): void
    {
        View::addNamespace('fixtures', __DIR__.'/../../Fixtures/views');

        $html = (string) $this->app?->make(Markdown::class)->render('fixtures::markdown');
        $text = (string) $this->app?->make(Markdown::class)->renderText('fixtures::markdown');

        $this->assertStringContainsString('class="inner-body"', $html);
        $this->assertStringNotContainsString(PlainTextPart::MARK, $html);
        $this->assertStringContainsString('# ', $text);
    }

    /**
     * Values of the switch and whether they turn it on.
     *
     * @return array<string, array{mixed, bool}>
     */
    public static function switches(): array
    {
        return [
            'true' => [true, true],
            'true as text' => ['true', true],
            'false' => [false, false],
            'false as text' => ['false', false],
            'null' => [null, false],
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
     * Plain-text version of the notification message.
     */
    private function text(): string
    {
        /** @var array<string, mixed> $data */
        $data = $this->message()->data();

        return (string) $this->app?->make(Markdown::class)->renderText(NotificationMarkdown::LARAVEL, $data);
    }

    /**
     * Markup of the notification message.
     */
    private function html(): string
    {
        return (string) $this->message()->render();
    }
}
