<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Components\Image\View\Components;

use Bjnstnkvc\MailComponents\Concerns\FallsBackToConfig;
use Illuminate\Container\Attributes\Config;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Image extends Component
{
    use FallsBackToConfig;

    /**
     * Width of the email in pixels.
     */
    private const int EMAIL_WIDTH = 600;

    /**
     * Space the Content keeps on both sides, in pixels.
     */
    private const int SECTION_PADDING = 32;

    /**
     * Create a new component instance.
     *
     * @param  string  $src  Full address of the image.
     * @param  string|null  $alt  Description of the image, or none for decoration.
     * @param  int  $width  Width of the image in pixels.
     * @param  int|null  $height  Height of the image in pixels.
     * @param  bool|string  $isResponsive  Whether the image fills the screen on phones.
     * @param  bool|string  $asSection  Whether the image is a section of its own.
     */
    public function __construct(
        public readonly string $src,
        public readonly ?string $alt = null,
        #[Config('mail_components.image.width')]
        public int $width = self::EMAIL_WIDTH,
        public ?int $height = null,
        #[Config('mail_components.image.is_responsive')]
        public bool|string $isResponsive = false,
        #[Config('mail_components.image.as_section')]
        public bool|string $asSection = true,
    ) {
        $this->isResponsive = filter_var($isResponsive, FILTER_VALIDATE_BOOLEAN);
        $this->asSection = filter_var($asSection, FILTER_VALIDATE_BOOLEAN);

        $wanted = $width ?: self::EMAIL_WIDTH;

        $this->width = min($wanted, self::EMAIL_WIDTH - ($this->asSection ? self::SECTION_PADDING : 0));
        $this->height = $height ? (int) round($height * $this->width / $wanted) : null;
    }

    /**
     * Get the view that represents the component.
     */
    public function render(): View
    {
        return view('mail-components::image');
    }
}
