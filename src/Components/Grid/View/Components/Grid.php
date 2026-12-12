<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Components\Grid\View\Components;

use Bjnstnkvc\MailComponents\Concerns\FallsBackToConfig;
use Bjnstnkvc\MailComponents\Helpers\Theme;
use Illuminate\Container\Attributes\Config;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Illuminate\View\ComponentSlot;
use InvalidArgumentException;

class Grid extends Component
{
    use FallsBackToConfig;

    /**
     * Class for the background in dark mode.
     */
    public readonly string $dark;

    /**
     * Create a new component instance.
     *
     * @param  string  $background  Background color, or the name of a theme color.
     * @param  int  $columns  Number of columns, from one to four.
     * @param  string  $spacing  Sides with space around the columns, such as top.
     * @param  ComponentSlot|string|null  $one  Text of the first column.
     * @param  ComponentSlot|string|null  $two  Text of the second column.
     * @param  ComponentSlot|string|null  $three  Text of the third column.
     * @param  ComponentSlot|string|null  $four  Text of the fourth column.
     */
    public function __construct(
        #[Config('mail_components.grid.background')]
        public string $background = 'transparent',
        public readonly int $columns = 1,
        #[Config('mail_components.grid.spacing')]
        public readonly string $spacing = 'top, bottom',
        public ComponentSlot|string|null $one = null,
        public ComponentSlot|string|null $two = null,
        public ComponentSlot|string|null $three = null,
        public ComponentSlot|string|null $four = null,
    ) {
        if ($columns < 1 || $columns > 4) {
            throw new InvalidArgumentException("The Grid component takes 1 to 4 columns, [$columns] given.");
        }

        $this->background = Theme::color($background);
        $this->dark = Theme::dark('bg', $background);
        $this->one = $this->column($one);
        $this->two = $this->column($two);
        $this->three = $this->column($three);
        $this->four = $this->column($four);
    }

    /**
     * Get the view that represents the component.
     */
    public function render(): View
    {
        return view('mail-components::grid');
    }

    /**
     * Turn the text of a column into a slot.
     */
    private function column(ComponentSlot|string|null $column): ComponentSlot
    {
        return $column instanceof ComponentSlot ? $column : new ComponentSlot(e($column ?? '', false));
    }
}
