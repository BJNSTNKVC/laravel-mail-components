<?php

namespace Bjnstnkvc\MailComponents\Components\Layout\View\Components;

use Bjnstnkvc\MailComponents\Helpers\Theme;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Layout extends Component
{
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
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($background = null, ?string $color = null, $title = null, $font = null, $fontFamily = null, $head = null)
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
