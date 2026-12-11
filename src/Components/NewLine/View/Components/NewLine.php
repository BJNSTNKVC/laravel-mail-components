<?php

namespace Bjnstnkvc\MailComponents\Components\NewLine\View\Components;

use Bjnstnkvc\MailComponents\Helpers\Theme;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class NewLine extends Component
{
    /**
     * @var string New Line Break height.
     */
    public $height;

    /**
     * @var string New Line Break background color.
     */
    public $background;

    /**
     * Class for the background in dark mode.
     */
    public string $dark;

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($height = null, $background = null)
    {
        $this->height = $height ?: config('mail_components.new_line.height');
        $this->background = Theme::color($background ?: config('mail_components.new_line.background'));
        $this->dark = Theme::dark('bg', $background ?: config('mail_components.new_line.background'));
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return View|Closure|string
     */
    public function render()
    {
        return view('mail-components::new-line');
    }
}
