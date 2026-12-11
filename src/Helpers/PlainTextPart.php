<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Helpers;

use Illuminate\Mail\Events\MessageSending;
use Illuminate\Mail\Message;
use Illuminate\View\Factory;
use Illuminate\View\FileViewFinder;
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
     * Create a new class instance.
     */
    public function __construct()
    {
        $this->emails = new WeakMap;
    }

    /**
     * Remember the view an email is rendered from.
     */
    public function compose(View $view): void
    {
        $message = $view->getData()['message'] ?? null;

        /** @var view-string $name */
        $name = $view->name();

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

        $text = PlainText::from($view === null ? $html : $this->render($view, $data));

        if ($text !== '') {
            $event->message->text($text);
        }
    }

    /**
     * Render a view with the text views of the components.
     *
     * @param  view-string  $view
     * @param  array<string, mixed>  $data
     */
    private function render(string $view, array $data): string
    {
        $factory = app(Factory::class);
        $finder = $factory->getFinder();

        /** @var array<string, list<string>> $hints */
        $hints = $finder instanceof FileViewFinder ? $finder->getHints() : [];
        $html = $hints['mail-components'] ?? [];
        $text = array_map(fn (string $path): string => $path.'/text', $html);

        $factory->replaceNamespace('mail-components', [...$text, ...$html])->flushFinderCache();

        try {
            // Images the view embeds are attached already, so this message goes nowhere.
            return $factory->make($view, [...$data, 'message' => new Message(new Email)])->render();
        } finally {
            $factory->replaceNamespace('mail-components', $html)->flushFinderCache();
        }
    }
}
