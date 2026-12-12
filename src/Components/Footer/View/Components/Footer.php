<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Components\Footer\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Footer extends Component
{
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
     */
    public function __construct(
        /** Email address readers can write to. */
        public ?string $email = null,
        /** Country of the business. */
        public ?string $country = null,
        /** State of the business. */
        public ?string $state = null,
        /** City of the business. */
        public ?string $city = null,
        /** Street address of the business. */
        public ?string $address = null,
        /** Zip code of the business. */
        public ?string $zip = null,
        /** Phone number of the business. */
        public ?string $phone = null,
        /** Whether the footer is shown. */
        public bool|string|null $show = null,
        /** Whether the copyright line is shown. */
        public bool|string|null $showCopyright = null,
    ) {
        $this->email = $email ?? $this->setting('email');
        $this->country = $country ?? $this->setting('country');
        $this->state = $state ?? $this->setting('state');
        $this->city = $city ?? $this->setting('city');
        $this->address = $address ?? $this->setting('address');
        $this->zip = $zip ?? $this->setting('zip');
        $this->phone = $phone ?? $this->setting('phone');
        $this->show = filter_var($show ?? config('mail_components.footer.show', true), FILTER_VALIDATE_BOOLEAN);
        $this->showCopyright = filter_var($showCopyright ?? config('mail_components.footer.show_copyright', true), FILTER_VALIDATE_BOOLEAN);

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

    /**
     * Read a footer setting from the config.
     */
    private function setting(string $key): ?string
    {
        $value = config("mail_components.footer.$key");

        return is_string($value) || is_int($value) ? (string) $value : null;
    }
}
