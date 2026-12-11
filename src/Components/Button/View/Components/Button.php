<?php

namespace Bjnstnkvc\MailComponents\Components\Button\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Button extends Component
{
    /**
     * Text, background and border of every color.
     *
     * @var array<string, array{string, string, string}>
     */
    private const array COLORS = [
        'black' => ['#ffffff', '#000000', '#000000'],
        'white' => ['#000000', '#ffffff', '#ffffff'],
        'grey' => ['#000000', '#736f6e', '#736f6e'],
        'blue' => ['#ffffff', '#3fafef', '#3fafef'],
        'blue-t' => ['#3fafef', '#ffffff', '#3fafef'],
        'green' => ['#ffffff', '#76bd57', '#76bd57'],
        'green-t' => ['#76bd57', '#ffffff', '#76bd57'],
        'yellow' => ['#ffffff', '#ffdb58', '#ffdb58'],
        'yellow-t' => ['#ffdb58', '#ffffff', '#ffdb58'],
        'brown' => ['#ffffff', '#806517', '#806517'],
        'brown-t' => ['#806517', '#ffffff', '#806517'],
        'orange' => ['#ffffff', '#ee9213', '#ee9213'],
        'orange-t' => ['#ee9213', '#ffffff', '#ee9213'],
        'red' => ['#ffffff', '#d62d30', '#d62d30'],
        'red-t' => ['#d62d30', '#ffffff', '#d62d30'],
        'pink' => ['#ffffff', '#f66d9b', '#f66d9b'],
        'pink-t' => ['#f66d9b', '#ffffff', '#f66d9b'],
        'purple' => ['#ffffff', '#9561e2', '#9561e2'],
        'purple-t' => ['#9561e2', '#ffffff', '#9561e2'],
        'disabled' => ['#736f6e', '#eae9e9', '#eae9e9'],
    ];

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
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($url, $title = null, $width = null, $height = null, $color = null)
    {
        $this->url = $url;
        $this->title = $title;
        $this->width = $width ?: config('mail_components.button.width');
        $this->height = $height ?: config('mail_components.button.height');

        /** @var string $color */
        $color = $color ?: config('mail_components.button.color');

        $this->color = $color;

        [$this->text, $this->background, $this->border] = self::COLORS[$color] ?? self::COLORS['black'];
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
