<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Components\Header\View\Components;

use Bjnstnkvc\MailComponents\Concerns\FallsBackToConfig;
use Illuminate\Container\Attributes\Config;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Header extends Component
{
    use FallsBackToConfig;

    /**
     * Create a new component instance.
     *
     * @param  string|null  $appUrl  Address the logo or app name opens.
     * @param  string|null  $logo  Address of the logo, or none to show the app name.
     * @param  int  $width  Width of the logo in pixels.
     * @param  int  $height  Height of the logo in pixels.
     * @param  bool|string  $showLogo  Whether the logo or app name is shown.
     */
    public function __construct(
        #[Config('mail_components.header.app_url')]
        public ?string $appUrl = null,
        #[Config('mail_components.header.logo')]
        public readonly ?string $logo = null,
        #[Config('mail_components.header.width')]
        public readonly int $width = 75,
        #[Config('mail_components.header.height')]
        public readonly int $height = 75,
        #[Config('mail_components.header.show')]
        public bool|string $showLogo = true,
    ) {
        /** @var string|null $url */
        $url = config('app.url');

        $this->appUrl = $appUrl ?? $url;
        $this->showLogo = filter_var($showLogo, FILTER_VALIDATE_BOOLEAN);
    }

    /**
     * Get the view that represents the component.
     */
    public function render(): View
    {
        return view('mail-components::header');
    }
}
