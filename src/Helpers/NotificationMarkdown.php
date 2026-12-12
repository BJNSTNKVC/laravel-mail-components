<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Helpers;

use Illuminate\Mail\Markdown;
use Illuminate\Support\HtmlString;
use Override;
use TijsVerkoyen\CssToInlineStyles\CssToInlineStyles;

class NotificationMarkdown extends Markdown
{
    /**
     * Laravel's template of mail notifications.
     */
    public const string LARAVEL = 'notifications::email';

    /**
     * Template of mail notifications built from the components.
     */
    public const string VIEW = 'mail-components::notification';

    /**
     * Renderer like the given one, with the components' notification template.
     */
    public static function from(Markdown $markdown): self
    {
        if ($markdown instanceof self) {
            return $markdown;
        }

        return new self($markdown->view, [
            'theme' => $markdown->theme,
            'paths' => $markdown->componentPaths,
            'extensions' => config('mail.markdown.extensions', []),
        ]);
    }

    /**
     * Render a markdown template, or the components' notification template.
     *
     * @param  string  $view
     * @param  array<mixed>  $data
     * @param  CssToInlineStyles|null  $inliner
     */
    #[Override]
    public function render($view, array $data = [], $inliner = null): HtmlString
    {
        if (! $this->replaces($view)) {
            return parent::render($view, $data, $inliner);
        }

        /** @var array<string, mixed> $data */
        // Components carry their own styles, so the markdown theme isn't inlined over them.
        return new HtmlString($this->view->make(self::VIEW, $data)->render());
    }

    /**
     * Render a markdown template, or the notification template, into text.
     *
     * @param  string  $view
     * @param  array<mixed>  $data
     */
    #[Override]
    public function renderText($view, array $data = []): HtmlString
    {
        if (! $this->replaces($view)) {
            return parent::renderText($view, $data);
        }

        /** @var array<string, mixed> $data */
        return new HtmlString(app(PlainTextPart::class)->text(self::VIEW, $data));
    }

    /**
     * Whether the components' template takes the place of this one.
     */
    private function replaces(string $view): bool
    {
        return $view === self::LARAVEL && filter_var(config('mail_components.notifications', false), FILTER_VALIDATE_BOOLEAN);
    }
}
