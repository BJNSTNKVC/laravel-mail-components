<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Components\Layout\View\Components;

use Bjnstnkvc\MailComponents\Concerns\FallsBackToConfig;
use Bjnstnkvc\MailComponents\Helpers\Theme;
use Illuminate\Container\Attributes\Config;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Illuminate\View\Component;

class Layout extends Component
{
    use FallsBackToConfig;

    /**
     * Languages written from right to left.
     */
    private const array RTL_LANGUAGES = ['ar', 'arc', 'ckb', 'dv', 'fa', 'he', 'ks', 'nqo', 'ps', 'sd', 'syr', 'ug', 'ur', 'yi'];

    /**
     * Scripts written from right to left.
     */
    private const array RTL_SCRIPTS = ['adlm', 'arab', 'hebr', 'nkoo', 'rohg', 'syrc', 'thaa'];

    /**
     * Class for the background in dark mode.
     */
    public readonly string $dark;

    /**
     * Class for the text in dark mode.
     */
    public readonly string $darkText;

    /**
     * Create a new component instance.
     *
     * @param  string  $background  Background color, or the name of a theme color.
     * @param  string  $color  Text color, or the name of a theme color.
     * @param  string  $title  Title of the email, defaulting to the app's name.
     * @param  string|null  $preview  Text inboxes show next to the subject.
     * @param  string|null  $font  Address or link tag of a web font.
     * @param  string  $fontFamily  Font family of the email, defaulting to the theme's.
     * @param  Htmlable|string|null  $head  Markup added to the head of the email.
     * @param  string  $lang  Language of the email, defaulting to the app's locale.
     * @param  string|null  $dir  Direction its text is read in: ltr or rtl.
     */
    public function __construct(
        #[Config('mail_components.layout.background')]
        public string $background = 'background',
        #[Config('mail_components.layout.color')]
        public string $color = 'text',
        #[Config('app.name')]
        public readonly string $title = 'Laravel',
        public readonly ?string $preview = null,
        #[Config('mail_components.layout.font_link')]
        public readonly ?string $font = null,
        #[Config('mail_components.theme.font')]
        public readonly string $fontFamily = 'Segoe UI, -apple-system, BlinkMacSystemFont, Roboto, Helvetica, Arial',
        public readonly Htmlable|string|null $head = null,
        #[Config('app.locale')]
        public string $lang = 'en',
        public ?string $dir = null,
    ) {
        $this->background = Theme::color($background);
        $this->dark = Theme::dark('bg', $background);
        $this->color = Theme::color($color);
        $this->darkText = $this->dark === 'dark-keep'
            ? $this->dark
            : (Theme::dark('text', $color) ?: Theme::dark('text', 'text'));
        $this->lang = str_replace('_', '-', $lang);
        $this->dir = $dir ?: $this->direction($this->lang);
    }

    /**
     * Direction a language is read in.
     */
    private function direction(string $lang): string
    {
        $parts = explode('-', Str::lower($lang));

        // A language with more than one script names it in four letters, e.g. 'az-Arab'.
        $rtl = strlen($parts[1] ?? '') === 4
            ? in_array($parts[1], self::RTL_SCRIPTS, true)
            : in_array($parts[0], self::RTL_LANGUAGES, true);

        return $rtl ? 'rtl' : 'ltr';
    }

    /**
     * Get the view that represents the component.
     */
    public function render(): View
    {
        return view('mail-components::layout');
    }
}
