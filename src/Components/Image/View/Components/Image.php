<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Components\Image\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Image extends Component
{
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
     */
    public function __construct(
        /** Full address of the image. */
        public string $src,
        /** Description of the image, or none for decoration. */
        public ?string $alt = null,
        /** Width of the image in pixels. */
        public ?int $width = null,
        /** Height of the image in pixels. */
        public ?int $height = null,
        /** Whether the image fills the screen on phones. */
        public bool|string|null $isResponsive = null,
        /** Whether the image is a section of its own. */
        public bool|string|null $asSection = null,
    ) {
        $this->isResponsive = filter_var($isResponsive ?? config('mail_components.image.is_responsive', false), FILTER_VALIDATE_BOOLEAN);
        $this->asSection = filter_var($asSection ?? config('mail_components.image.as_section', true), FILTER_VALIDATE_BOOLEAN);

        $wanted = $width ?: config()->integer('mail_components.image.width', self::EMAIL_WIDTH) ?: self::EMAIL_WIDTH;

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
