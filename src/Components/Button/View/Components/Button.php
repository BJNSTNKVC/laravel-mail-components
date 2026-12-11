<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Components\Button\View\Components;

use Bjnstnkvc\MailComponents\Helpers\Theme;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Illuminate\View\Component;

class Button extends Component
{
    /**
     * Text color.
     */
    public readonly string $text;

    /**
     * Background color.
     */
    public readonly string $background;

    /**
     * Border color.
     */
    public readonly string $border;

    /**
     * Classes for the background and border in dark mode.
     */
    public readonly string $dark;

    /**
     * Class for the text in dark mode.
     */
    public readonly string $darkText;

    /**
     * Corner radius in classic Outlook, in percent.
     */
    public readonly int $arc;

    /**
     * Create a new component instance.
     */
    public function __construct(
        /** Address the button opens. */
        public readonly string $url,
        /** Label of a button without a slot. */
        public readonly ?string $title = null,
        /** Width inside the border in pixels. */
        public ?int $width = null,
        /** Height inside the border in pixels. */
        public ?int $height = null,
        /** Name of a button color, or a CSS color. */
        public ?string $color = null,
        /** Text color, or the name of a theme color. */
        public readonly ?string $textColor = null,
        /** Corner radius in pixels. */
        public ?int $radius = null,
    ) {
        $this->width = $width ?: config()->integer('mail_components.button.width', 200);
        $this->height = $height ?: config()->integer('mail_components.button.height', 40);
        $this->color = $color ?: config()->string('mail_components.button.color', 'primary');
        $this->radius = $radius ?? config()->integer('mail_components.theme.radius', 24);

        $name = Str::chopEnd($this->color, '-t');
        $outlined = Str::endsWith($this->color, '-t');

        [$background, $label] = $this->colors($name);

        $this->background = Theme::color($outlined ? 'surface' : $background);
        $this->border = Theme::color($background);
        $this->text = Theme::color($textColor ?: ($outlined ? Theme::readable([$background, $label, 'text'], 'surface') : $label));

        if (Theme::dark('text', "buttons.$name.background") !== '') {
            [$background, $label] = ["buttons.$name.background", "buttons.$name.text"];
        }

        $border = Theme::dark('border', $background);

        // A button without a dark version keeps all of its colors, so its text stays readable.
        $this->dark = $border === '' ? '' : Theme::dark('bg', $outlined ? 'surface' : $background).' '.$border;
        $this->darkText = $border === '' ? '' : (Theme::dark('text', $textColor)
            ?: Theme::dark('text', $outlined ? Theme::readable([$background, $label, 'text'], 'surface', true) : $label)
            ?: Theme::dark('text', $background.'_text')
            ?: Theme::dark('text', 'text'));

        // Outlook measures the radius in the middle of the border, against the shorter side.
        $this->arc = (int) min(50, round(max(0, $this->radius - 1) / (min($this->width, $this->height) + 2) * 100));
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
     * Get the view that represents the component.
     */
    public function render(): View
    {
        return view('mail-components::button');
    }
}
