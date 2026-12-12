<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Components\Grid\View\Components;

use Bjnstnkvc\MailComponents\Helpers\Theme;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Illuminate\View\ComponentSlot;
use InvalidArgumentException;

class Grid extends Component
{
    /**
     * Class for the background in dark mode.
     */
    public readonly string $dark;

    /**
     * Create a new component instance.
     */
    public function __construct(
        /** Background color, or the name of a theme color. */
        public ?string $background = null,
        /** Number of columns, from one to four. */
        public int $columns = 1,
        /** Sides with space around the columns, such as top. */
        public ?string $spacing = null,
        /** Text of the first column. */
        public ComponentSlot|string|null $one = null,
        /** Text of the second column. */
        public ComponentSlot|string|null $two = null,
        /** Text of the third column. */
        public ComponentSlot|string|null $three = null,
        /** Text of the fourth column. */
        public ComponentSlot|string|null $four = null,
    ) {
        if ($columns < 1 || $columns > 4) {
            throw new InvalidArgumentException("The Grid component takes 1 to 4 columns, [$columns] given.");
        }

        $background = $background ?: config()->string('mail_components.grid.background', 'transparent');

        $this->background = Theme::color($background);
        $this->dark = Theme::dark('bg', $background);
        $this->spacing = $spacing ?: config()->string('mail_components.grid.spacing', 'top, bottom');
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
