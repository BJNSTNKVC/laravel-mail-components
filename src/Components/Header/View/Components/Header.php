<?php

namespace Bjnstnkvc\MailComponents\Components\Header\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Header extends Component
{
    /**
     * @var string Header app url.
     */
    public $appUrl;

    /**
     * @var string Header logo.
     */
    public $logo;

    /**
     * @var string Header logo width.
     */
    public $width;

    /**
     * @var string Header logo height.
     */
    public $height;

    /**
     * @var bool Determine whether to show Header Logo.
     */
    public $showLogo;

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($appUrl = null, $logo = null, $width = null, $height = null, $showLogo = null)
    {
        $this->appUrl = $appUrl ?: config('mail_components.header.app_url');
        $this->logo = $logo ?: config('mail_components.header.logo');
        $this->width = $width ?: config('mail_components.header.width');
        $this->height = $height ?: config('mail_components.header.height');
        $this->showLogo = filter_var($showLogo ?: config('mail_components.header.show'), FILTER_VALIDATE_BOOLEAN);
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return View|Closure|string
     */
    public function render()
    {
        return view('mail-components::header');
    }
}
