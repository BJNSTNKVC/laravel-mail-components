<?php

namespace Bjnstnkvc\MailComponents\Components\Hero\View\Components;

use Bjnstnkvc\MailComponents\Helpers\Theme;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Illuminate\View\Component;

class Hero extends Component
{
    /**
     * @var string Hero section background Image.
     */
    public $background;

    /**
     * Class for the background in dark mode.
     */
    public string $dark;

    /**
     * Whether the background is an image.
     */
    public bool $heroImage;

    /**
     * @var string Hero section height.
     */
    public $height;

    /**
     * @var string Hero section Title.
     */
    public $title;

    /**
     * @var string Hero section Subtitle.
     */
    public $subtitle;

    /**
     * @var string Hero section button.
     */
    public $button;

    /**
     * @var string Hero section button url.
     */
    public $buttonUrl;

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($background = null, $height = null, $subtitle = null, $title = null, $button = null, $buttonUrl = null)
    {
        $this->background = Theme::color($background ?: config('mail_components.hero.background'));
        $this->dark = Theme::dark('bg', $background ?: config('mail_components.hero.background'));
        $this->heroImage = Str::contains($this->background, [':', '//']);
        $this->height = $height ?: config('mail_components.hero.height');
        $this->title = $title;
        $this->subtitle = $subtitle;
        $this->button = $button;
        $this->buttonUrl = $buttonUrl;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return View|Closure|string
     */
    public function render()
    {
        return view('mail-components::hero');
    }
}
