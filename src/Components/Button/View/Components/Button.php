<?php

namespace Bjnstnkvc\MailComponents\Components\Button\View\Components;

use Bjnstnkvc\MailComponents\Helpers\Theme;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Illuminate\View\Component;

class Button extends Component
{
    /**
     * @var string Button link.
     */
    public $url;

    /**
     * @var string Button title.
     */
    public $title;

    /**
     * @var string Button width.
     */
    public $width;

    /**
     * @var string Button height.
     */
    public $height;

    /**
     * @var string Button color.
     */
    public $color;

    /**
     * Text color.
     */
    public string $text;

    /**
     * Background color.
     */
    public string $background;

    /**
     * Border color.
     */
    public string $border;

    /**
     * Corner radius in pixels.
     */
    public int $radius;

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($url, $title = null, $width = null, $height = null, $color = null, ?string $textColor = null, int|string|null $radius = null)
    {
        $this->url = $url;
        $this->title = $title;
        $this->width = $width ?: config('mail_components.button.width');
        $this->height = $height ?: config('mail_components.button.height');

        /** @var string $color */
        $color = $color ?: config('mail_components.button.color');

        $this->color = $color;

        [$this->background, $this->text] = $this->colors(Str::chopEnd($color, '-t'));

        $this->border = $this->background;

        if (Str::endsWith($color, '-t')) {
            [$this->background, $this->text] = [Theme::color('surface'), $this->background];
        }

        if ($textColor) {
            $this->text = Theme::color($textColor);
        }

        /** @var int|string $corners */
        $corners = $radius ?? config('mail_components.theme.radius');

        $this->radius = (int) $corners;
    }

    /**
     * Background and text color behind a color name.
     *
     * @return array{string, string}
     */
    private function colors(string $color): array
    {
        /** @var array{background?: string, text?: string} $named */
        $named = config('mail_components.theme.buttons.'.$color) ?: [];

        return [
            Theme::color($named['background'] ?? (Str::contains($color, ['#', '(']) ? $color : 'primary')),
            Theme::color($named['text'] ?? 'primary_text'),
        ];
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return View|Closure|string
     */
    public function render()
    {
        return view('mail-components::button');
    }
}
