<?php

namespace Bjnstnkvc\MailComponents\Components\Layout\View\Components;

use Bjnstnkvc\MailComponents\Helpers\Theme;
use Closure;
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
     * @var string Layout Background color.
     */
    public $background;

    /**
     * Class for the background in dark mode.
     */
    public string $dark;

    /**
     * Text color.
     */
    public string $color;

    /**
     * Class for the text in dark mode.
     */
    public string $darkText;

    /**
     * @var string Layout Header title.
     */
    public $title;

    /**
     * @var string|null Layout Header font.
     */
    public $font;

    /**
     * @var string Layout Header font family.
     */
    public $fontFamily;

    /**
     * @var string|null Head Slot.
     */
    public $head;

    /**
     * Language of the email.
     */
    public string $lang;

    /**
     * Direction its text is read in.
     */
    public string $dir;

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($background = null, ?string $color = null, $title = null, $font = null, $fontFamily = null, $head = null, ?string $lang = null, ?string $dir = null)
    {
        $this->background = Theme::color($background ?: config('mail_components.layout.background'));
        $this->dark = Theme::dark('bg', $background ?: config('mail_components.layout.background'));
        $this->color = Theme::color($color ?: config('mail_components.layout.color', 'text'));
        $this->darkText = $this->dark === 'dark-keep'
            ? $this->dark
            : (Theme::dark('text', $color ?: config('mail_components.layout.color', 'text')) ?: Theme::dark('text', 'text'));
        $this->title = $title ?: config('app.name');
        $this->font = $font ?: config('mail_components.layout.font_link');
        $this->fontFamily = $fontFamily ?: config('mail_components.theme.font');
        $this->head = $head;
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
     * Get the view / contents that represent the component.
     *
     * @return View|Closure|string
     */
    public function render()
    {
        return view('mail-components::layout');
    }
}
