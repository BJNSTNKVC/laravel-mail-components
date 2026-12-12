<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Components\Spacer\View\Components;

use Bjnstnkvc\MailComponents\Concerns\FallsBackToConfig;
use Bjnstnkvc\MailComponents\Helpers\Theme;
use Illuminate\Container\Attributes\Config;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Spacer extends Component
{
    use FallsBackToConfig;

    /**
     * Class for the background in dark mode.
     */
    public readonly string $dark;

    /**
     * Create a new component instance.
     *
     * @param  int  $height  Height of the space in pixels.
     * @param  string  $background  Background color, or the name of a theme color.
     */
    public function __construct(
        #[Config('mail_components.spacer.height')]
        public readonly int $height = 16,
        #[Config('mail_components.spacer.background')]
        public string $background = 'transparent',
    ) {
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
