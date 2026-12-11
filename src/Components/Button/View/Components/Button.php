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
     * Classes for the background and border in dark mode.
     */
    public string $dark = '';

    /**
     * Class for the text in dark mode.
     */
    public string $darkText = '';

    /**
     * Corner radius in pixels.
     */
    public int $radius;

    /**
     * Corner radius in classic Outlook, in percent.
     */
    public int $arc;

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

        $name = Str::chopEnd($color, '-t');
        $outlined = Str::endsWith($color, '-t');

        [$background, $label] = $this->colors($name);

        $this->background = Theme::color($outlined ? 'surface' : $background);
        $this->border = Theme::color($background);
        $this->text = Theme::color($textColor ?: ($outlined ? Theme::readable([$background, $label, 'text'], 'surface') : $label));

        if (Theme::dark('text', "buttons.$name.background") !== '') {
            [$background, $label] = ["buttons.$name.background", "buttons.$name.text"];
        }

        // A button without a dark version keeps all of its colors, so its text stays readable.
        if ($border = Theme::dark('border', $background)) {
            $this->dark = Theme::dark('bg', $outlined ? 'surface' : $background).' '.$border;
            $this->darkText = Theme::dark('text', $textColor)
                ?: Theme::dark('text', $outlined ? Theme::readable([$background, $label, 'text'], 'surface', true) : $label)
                ?: Theme::dark('text', $background.'_text')
                ?: Theme::dark('text', 'text');
        }

        /** @var int|string $corners */
        $corners = $radius ?? config('mail_components.theme.radius');

        $this->radius = (int) $corners;

        // Outlook measures the radius in the middle of the border, against the shorter side.
        /** @var array{int|string, int|string} $size */
        $size = [$this->width, $this->height];
        $side = max(0, min(array_map(intval(...), $size))) + 2;

        $this->arc = (int) min(50, round(max(0, $this->radius - 1) / $side * 100));
    }

    /**
     * Background and text color of a button color.
     *
     * @return array{string, string}
     */
    private function colors(string $color): array
    {
        /** @var array{background?: string, text?: string} $named */
        $named = config('mail_components.theme.buttons.'.$color) ?: [];

        $background = $named['background'] ?? (Str::contains($color, ['#', '(']) ? $color : 'primary');

        return [
            $background,
            // The theme pairs its own colors, so only others may need a different text.
            $named['text'] ?? ($background === 'primary' ? 'primary_text' : Theme::readable(['primary_text', '#000000', '#ffffff'], $background)),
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
