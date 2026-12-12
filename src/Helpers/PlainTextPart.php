<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Helpers;

use Illuminate\Mail\Events\MessageSending;
use Illuminate\Mail\Message;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\Mime\Email;
use WeakMap;

class PlainTextPart
{
    /**
     * Tag the Layout leaves in the emails built from the components.
     */
    public const string MARK = '<meta name="generator" content="mail-components">';

    /**
     * Views of the emails being sent, by message.
     *
     * @var WeakMap<Message, view-string>
     */
    private WeakMap $emails;

    /**
     * Whether the plain-text version is being rendered.
     */
    private bool $rendering = false;

    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        $this->emails = new WeakMap;
    }

    /**
     * Remember the view of an email, or switch to text views.
     */
    public function compose(View $view): void
    {
        /** @var view-string $name */
        $name = $view->name();

        if ($this->rendering) {
            $text = dirname($view->getPath()).'/text/'.basename($view->getPath());

            // A component without a text view has its HTML read instead.
            if (Str::startsWith($name, ['mail-components::', 'components.mail.']) && is_file($text)) {
                $view->setPath($text);
            }

            return;
        }

        $message = $view->getData()['message'] ?? null;

        // Views included by the email get the same message, after the email itself.
        if ($message instanceof Message) {
            $this->emails[$message] ??= $name;
        }
    }

    /**
     * Add the plain-text version to an email without one.
     */
    public function handle(MessageSending $event): void
    {
        $html = $event->message->getHtmlBody();

        if (! config('mail_components.plain_text', true) || $event->message->getTextBody() !== null) {
            return;
        }

        if (! is_string($html) || ! str_contains($html, self::MARK)) {
            return;
        }

        /** @var array<string, mixed> $data */
        $data = $event->data;

        $message = $data['message'] ?? null;
        $view = $message instanceof Message ? $this->emails[$message] ?? null : null;

        $text = $view === null ? PlainText::from($html) : $this->text($view, $data);

        if ($text !== '') {
            $event->message->text($text);
        }
    }

    /**
     * Plain-text version of a view built from the components.
     *
     * @param  view-string  $view
     * @param  array<string, mixed>  $data
     */
    public function text(string $view, array $data = []): string
    {
        return PlainText::from($this->render($view, $data));
    }

    /**
     * Render a view with the text views of the components.
     *
     * @param  view-string  $view
     * @param  array<string, mixed>  $data
     */
    private function render(string $view, array $data): string
    {
        $this->rendering = true;

        try {
            // Images the view embeds are attached already, so this message goes nowhere.
            return view($view, [...$data, 'message' => new Message(new Email)])->render();
        } finally {
            $this->rendering = false;
        }
    }
}
