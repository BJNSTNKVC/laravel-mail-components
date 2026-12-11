<?php

namespace Bjnstnkvc\MailComponents\Components\Grid\View\Components;

use Bjnstnkvc\MailComponents\Helpers\Theme;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Grid extends Component
{
    /**
     * @var string Grid Background color.
     */
    public $background;

    /**
     * Class for the background in dark mode.
     */
    public string $dark;

    /**
     * @var int Number of Grid Columns.
     */
    public $columns;

    /**
     * @var string Grid spacing.
     */
    public $spacing;

    /**
     * @var string|null Grid Column first Slot.
     */
    public $one;

    /**
     * @var string|null Grid Column second Slot.
     */
    public $two;

    /**
     * @var string|null Grid Column third Slot.
     */
    public $three;

    /**
     * @var string|null Grid Column fourth Slot.
     */
    public $four;

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($background = null, $columns = 1, $spacing = null, $one = null, $two = null, $three = null, $four = null)
    {
        $this->background = Theme::color($background ?: config('mail_components.grid.background'));
        $this->dark = Theme::dark('bg', $background ?: config('mail_components.grid.background'));
        $this->columns = $columns;
        $this->spacing = $spacing ?: config('mail_components.grid.spacing');
        $this->one = $one;
        $this->two = $two;
        $this->three = $three;
        $this->four = $four;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return View|Closure|string
     */
    public function render()
    {
        return view('mail-components::grid');
    }
}
