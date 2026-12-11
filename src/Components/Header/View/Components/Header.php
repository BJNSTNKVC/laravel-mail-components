<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Components\Header\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Header extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct(
        /** Address the logo or app name opens. */
        public ?string $appUrl = null,
        /** Address of the logo, or none to show the app name. */
        public ?string $logo = null,
        /** Width of the logo in pixels. */
        public ?int $width = null,
        /** Height of the logo in pixels. */
        public ?int $height = null,
        /** Whether the logo or app name is shown. */
        public bool|string|null $showLogo = null,
    ) {
        /** @var string|null $url */
        $url = config('mail_components.header.app_url') ?: config('app.url');

        /** @var string|null $image */
        $image = config('mail_components.header.logo');

        $this->appUrl = $appUrl ?? $url;
        $this->logo = $logo ?? $image;
        $this->width = $width ?: config()->integer('mail_components.header.width', 75);
        $this->height = $height ?: config()->integer('mail_components.header.height', 75);
        $this->showLogo = filter_var($showLogo ?? config('mail_components.header.show', true), FILTER_VALIDATE_BOOLEAN);
    }

    /**
     * Get the view that represents the component.
     */
    public function render(): View
    {
        return view('mail-components::header');
    }
}
