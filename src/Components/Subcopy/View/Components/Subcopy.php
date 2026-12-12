<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Components\Subcopy\View\Components;

use Bjnstnkvc\MailComponents\Helpers\Theme;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Subcopy extends Component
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
    ) {
        $background = $background ?: config()->string('mail_components.subcopy.background', 'transparent');

        $this->background = Theme::color($background);
        $this->dark = Theme::dark('bg', $background);
    }

    /**
     * Get the view that represents the component.
     */
    public function render(): View
    {
        return view('mail-components::subcopy');
    }
}
