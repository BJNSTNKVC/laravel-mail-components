<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Helpers;

use Bjnstnkvc\MailComponents\Components\Button\View\Components\Button;
use Bjnstnkvc\MailComponents\Components\Content\View\Components\Content;
use Bjnstnkvc\MailComponents\Components\Layout\View\Components\Layout;
use Bjnstnkvc\MailComponents\Components\Subcopy\View\Components\Subcopy;
use Bjnstnkvc\MailComponents\Components\Table\View\Components\Table;
use Illuminate\Contracts\View\Factory;
use Illuminate\Mail\Markdown;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MarkdownTheme
{
    /**
     * Theme name used in Laravel's mail config.
     */
    public const string NAME = 'mail-components::theme';

    /**
     * Create a new class instance.
     *
     * @param  Markdown  $markdown  Renderer of markdown emails.
     * @param  Factory  $views  Factory of the package's views.
     */
    public function __construct(
        private readonly Markdown $markdown,
        private readonly Factory $views,
    ) {}

    /**
     * Add what can't be inlined to Laravel's mail layout.
     */
    public function compose(View $view): void
    {
        if ($this->markdown->getTheme() !== self::NAME) {
            return;
        }

        /** @var array<string, \Stringable|string> $data */
        $data = $view->getData();

        $head = $this->views->make('mail-components::theme-head', [
            'dark' => self::dark(implode('', array_intersect_key($data, array_flip(['slot', 'subcopy', 'header', 'footer'])))),
        ])->render();

        $view->with('head', new HtmlString($head.($data['head'] ?? '')));
    }

    /**
     * Buttons by the color Laravel's button accepts.
     *
     * @return array<Button>
     */
    public static function buttons(): array
    {
        $colors = ['primary' => null, 'success' => 'green', 'error' => 'red'];

        /** @var array<string, mixed> $named */
        $named = config('mail_components.theme.buttons') ?: [];

        foreach (array_keys($named) as $name) {
            $colors[$name] = (string) $name;
            $colors[$name.'-t'] = $name.'-t';
        }

        return array_map(fn (?string $color): Button => Button::resolve(['url' => '', 'color' => $color]), $colors);
    }

    /**
     * Dark styles of an email in Laravel's layout, by selector.
     *
     * @return array<string, array<string, string>>
     */
    public static function dark(string $html): array
    {
        $layout = Layout::resolve([]);
        $table = Table::resolve([]);
        $border = Theme::dark('border', 'border');

        $classes = [
            'body' => $layout->dark,
            '.wrapper' => $layout->dark.' '.$layout->darkText,
            '.inner-body' => Content::resolve([])->dark,
            '.inner-body hr' => $border,
            '.panel-content' => Theme::dark('bg', 'surface').' '.$border,
            'div.table table' => $table->dark,
            'div.table th' => $table->darkHeader.' '.$table->darkBorder,
            'div.table td' => $table->darkBorder,
            '.inner-body .subcopy' => Subcopy::resolve([])->dark,
        ];

        foreach (self::buttons() as $name => $button) {
            if (Str::contains($html, 'button-'.$name)) {
                $classes['.button-'.$name] = $button->dark.' '.$button->darkText;
            }
        }

        // Components placed inside Laravel's layout bring classes of their own.
        $classes['.dark-keep'] = Str::contains($html, 'dark-keep') ? 'dark-keep' : '';

        foreach (Theme::used($html) as $property => $colors) {
            foreach (array_keys($colors) as $name) {
                $classes[".dark-$property-$name"] = "dark-$property-$name";
            }
        }

        return array_filter(array_map(Theme::styles(...), $classes));
    }
}
