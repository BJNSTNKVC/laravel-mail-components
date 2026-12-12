<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Components\Footer\View\Components;

use Bjnstnkvc\MailComponents\Concerns\FallsBackToConfig;
use Illuminate\Container\Attributes\Config;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Footer extends Component
{
    use FallsBackToConfig;

    /**
     * Street, city, zip, state and country, joined by commas.
     */
    public readonly string $fullAddress;

    /**
     * Google Maps search for the full address.
     */
    public readonly string $mapUrl;

    /**
     * Phone link with only the digits and leading plus.
     */
    public readonly string $phoneUrl;

    /**
     * Create a new component instance.
     *
     * @param  string|null  $email  Email address readers can write to.
     * @param  string|null  $country  Country of the business.
     * @param  string|null  $state  State of the business.
     * @param  string|null  $city  City of the business.
     * @param  string|null  $address  Street address of the business.
     * @param  string|null  $zip  Zip code of the business.
     * @param  string|null  $phone  Phone number of the business.
     * @param  bool|string  $show  Whether the footer is shown.
     * @param  bool|string  $showCopyright  Whether the copyright line is shown.
     */
    public function __construct(
        #[Config('mail_components.footer.email')]
        public readonly ?string $email = null,
        #[Config('mail_components.footer.country')]
        public readonly ?string $country = null,
        #[Config('mail_components.footer.state')]
        public readonly ?string $state = null,
        #[Config('mail_components.footer.city')]
        public readonly ?string $city = null,
        #[Config('mail_components.footer.address')]
        public readonly ?string $address = null,
        #[Config('mail_components.footer.zip')]
        public readonly ?string $zip = null,
        #[Config('mail_components.footer.phone')]
        public readonly ?string $phone = null,
        #[Config('mail_components.footer.show')]
        public bool|string $show = true,
        #[Config('mail_components.footer.show_copyright')]
        public bool|string $showCopyright = true,
    ) {
        $this->show = filter_var($show, FILTER_VALIDATE_BOOLEAN);
        $this->showCopyright = filter_var($showCopyright, FILTER_VALIDATE_BOOLEAN);

        $this->fullAddress = implode(', ', array_filter([$this->address, $this->city, $this->zip, $this->state, $this->country], filled(...)));
        $this->mapUrl = $this->fullAddress === '' ? '' : 'https://www.google.com/maps/search/?api=1&query='.rawurlencode(html_entity_decode($this->fullAddress, ENT_QUOTES | ENT_HTML5));
        $this->phoneUrl = $this->phone ? 'tel:'.preg_replace('/(?!^\+)\D/', '', trim($this->phone)) : '';
    }

    /**
     * Get the view that represents the component.
     */
    public function render(): View
    {
        return view('mail-components::footer');
    }
}
