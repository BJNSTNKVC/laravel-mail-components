<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Components\Layout\View\Components;

use Bjnstnkvc\MailComponents\Helpers\Theme;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Illuminate\View\Component;

class Layout extends Component
{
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
     */
    public function __construct(
        /** Background color, or the name of a theme color. */
        public ?string $background = null,
        /** Text color, or the name of a theme color. */
        public ?string $color = null,
        /** Title of the email, defaulting to the app's name. */
        public ?string $title = null,
        /** Text inboxes show next to the subject. */
        public readonly ?string $preview = null,
        /** Address or link tag of a web font. */
        public ?string $font = null,
        /** Font family of the email, defaulting to the theme's. */
        public ?string $fontFamily = null,
        /** Markup added to the head of the email. */
        public readonly Htmlable|string|null $head = null,
        /** Language of the email, defaulting to the app's locale. */
        public ?string $lang = null,
        /** Direction its text is read in: ltr or rtl. */
        public ?string $dir = null,
    ) {
        /** @var string|null $link */
        $link = config('mail_components.layout.font_link');

        $background = $background ?: config()->string('mail_components.layout.background', 'background');
        $color = $color ?: config()->string('mail_components.layout.color', 'text');

        $this->background = Theme::color($background);
        $this->dark = Theme::dark('bg', $background);
        $this->color = Theme::color($color);
        $this->darkText = $this->dark === 'dark-keep'
            ? $this->dark
            : (Theme::dark('text', $color) ?: Theme::dark('text', 'text'));
        $this->title = $title ?: config()->string('app.name');
        $this->font = $font ?? $link;
        $this->fontFamily = $fontFamily ?: config()->string('mail_components.theme.font');
        $this->lang = str_replace('_', '-', $lang ?: app()->getLocale());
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
