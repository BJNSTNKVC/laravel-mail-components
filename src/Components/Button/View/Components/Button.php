<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Components\Button\View\Components;

use Bjnstnkvc\MailComponents\Concerns\FallsBackToConfig;
use Bjnstnkvc\MailComponents\Helpers\Theme;
use Illuminate\Container\Attributes\Config;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Illuminate\View\Component;

class Button extends Component
{
    use FallsBackToConfig;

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
     *
     * @param  string  $url  Address the button opens.
     * @param  string|null  $title  Label of a button without a slot.
     * @param  int  $width  Width inside the border in pixels.
     * @param  int  $height  Height inside the border in pixels.
     * @param  string  $color  Name of a button color, or a CSS color.
     * @param  string|null  $textColor  Text color, or the name of a theme color.
     * @param  int  $radius  Corner radius in pixels.
     */
    public function __construct(
        public readonly string $url,
        public readonly ?string $title = null,
        #[Config('mail_components.button.width')]
        public readonly int $width = 200,
        #[Config('mail_components.button.height')]
        public readonly int $height = 40,
        #[Config('mail_components.button.color')]
        public readonly string $color = 'primary',
        public readonly ?string $textColor = null,
        #[Config('mail_components.theme.radius')]
        public readonly int $radius = 24,
    ) {
        $name = Str::chopEnd($color, '-t');
        $outlined = Str::endsWith($color, '-t');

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
