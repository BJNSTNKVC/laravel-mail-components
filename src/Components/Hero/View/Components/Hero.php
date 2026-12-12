<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Components\Hero\View\Components;

use Bjnstnkvc\MailComponents\Concerns\FallsBackToConfig;
use Bjnstnkvc\MailComponents\Helpers\Theme;
use Illuminate\Container\Attributes\Config;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Illuminate\View\Component;

class Hero extends Component
{
    use FallsBackToConfig;

    /**
     * Whether the background is an image.
     */
    public readonly bool $heroImage;

    /**
     * Class for the background in dark mode.
     */
    public readonly string $dark;

    /**
     * Text color readable on the background, if it has one.
     */
    public readonly ?string $color;

    /**
     * Class for the text color in dark mode.
     */
    public readonly string $darkText;

    /**
     * Create a new component instance.
     *
     * @param  string  $background  Background color, theme color name or image address.
     * @param  int  $height  Smallest height in pixels.
     * @param  string|null  $title  Heading text.
     * @param  string|null  $subtitle  Text below the heading.
     * @param  string|null  $button  Text of the button.
     * @param  string|null  $buttonUrl  Address the button opens.
     */
    public function __construct(
        #[Config('mail_components.hero.background')]
        public string $background = 'transparent',
        #[Config('mail_components.hero.height')]
        public readonly int $height = 400,
        public readonly ?string $title = null,
        public readonly ?string $subtitle = null,
        public readonly ?string $button = null,
        public readonly ?string $buttonUrl = null,
    ) {
        $this->heroImage = Str::contains($background, [':', '//']);
        $this->background = $this->heroImage ? html_entity_decode($background, ENT_QUOTES | ENT_HTML5) : Theme::color($background);

        $this->dark = Theme::dark('bg', $background);

        $named = $background.'_text';
        $text = is_string(config('mail_components.theme.'.$named))
            ? $named
            : Theme::readable([config()->string('mail_components.layout.color', 'text'), '#000000', '#ffffff'], $background);

        $colored = ! $this->heroImage && $this->background !== 'transparent';

        $this->color = $colored ? Theme::color($text) : null;

        // Only theme colors turn dark, so only their text needs a dark color.
        $this->darkText = $colored && str_starts_with($this->dark, 'dark-bg-') ? (Theme::dark('text', $named) ?: Theme::dark('text', 'text')) : '';
    }

    /**
     * Get the view that represents the component.
     */
    public function render(): View
    {
        return view('mail-components::hero');
    }
}
