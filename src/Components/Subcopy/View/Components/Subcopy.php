<?php

namespace Bjnstnkvc\MailComponents\Components\Subcopy\View\Components;

use Bjnstnkvc\MailComponents\Helpers\Theme;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Subcopy extends Component
{
    /**
     * @var string Subcopy Background color.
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
    public function __construct($background = null)
    {
        $this->background = Theme::color($background ?: config('mail_components.subcopy.background'));
        $this->dark = Theme::dark('bg', $background ?: config('mail_components.subcopy.background'));
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return View|Closure|string
     */
    public function render()
    {
        return view('mail-components::subcopy');
    }
}
