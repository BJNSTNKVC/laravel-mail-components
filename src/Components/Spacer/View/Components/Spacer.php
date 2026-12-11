<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Components\Spacer\View\Components;

use Bjnstnkvc\MailComponents\Helpers\Theme;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Spacer extends Component
{
    /**
     * Class for the background in dark mode.
     */
    public readonly string $dark;

    /**
     * Create a new component instance.
     */
    public function __construct(
        /** Height of the space in pixels. */
        public ?int $height = null,
        /** Background color, or the name of a theme color. */
        public ?string $background = null,
    ) {
        $background = $background ?: config()->string('mail_components.spacer.background', 'transparent');

        $this->height = $height ?? config()->integer('mail_components.spacer.height', 16);
        $this->background = Theme::color($background);
        $this->dark = Theme::dark('bg', $background);
    }

    /**
     * Get the view that represents the component.
     */
    public function render(): View
    {
        return view('mail-components::spacer');
    }
}
