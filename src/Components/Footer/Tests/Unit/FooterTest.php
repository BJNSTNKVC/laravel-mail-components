<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Components\Footer\Tests\Unit;

use Bjnstnkvc\MailComponents\Components\Footer\View\Components\Footer;
use Bjnstnkvc\MailComponents\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class FooterTest extends TestCase
{
    #[Test]
    public function it_takes_its_settings_from_the_config(): void
    {
        config(['mail_components.footer' => [
            'show' => false,
            'show_copyright' => false,
            'email' => 'john@example.com',
            'address' => '123 Main Street',
            'city' => 'Rome',
            'state' => 'Lazio',
            'zip' => 100,
            'country' => 'Italy',
            'phone' => '+1 555 0100',
        ]]);

        $footer = Footer::resolve([]);

        $this->assertSame(
            ['john@example.com', 'Italy', 'Lazio', 'Rome', '123 Main Street', '100', '+1 555 0100', false, false],
            [$footer->email, $footer->country, $footer->state, $footer->city, $footer->address, $footer->zip, $footer->phone, $footer->show, $footer->showCopyright],
        );
    }

    #[Test]
    public function it_has_defaults_without_settings_of_its_own(): void
    {
        config(['mail_components.footer' => []]);

        $footer = Footer::resolve([]);

        $this->assertSame(
            [null, null, null, null, null, null, null, true, true, '', '', ''],
            [$footer->email, $footer->country, $footer->state, $footer->city, $footer->address, $footer->zip, $footer->phone, $footer->show, $footer->showCopyright, $footer->fullAddress, $footer->mapUrl, $footer->phoneUrl],
        );
    }

    #[Test]
    public function it_prefers_its_own_settings_over_the_config(): void
    {
        config(['mail_components.footer' => [
            'show' => true,
            'show_copyright' => true,
            'email' => 'john@example.com',
            'address' => '123 Main Street',
            'city' => 'Rome',
            'state' => 'Lazio',
            'zip' => '00100',
            'country' => 'Italy',
            'phone' => '+1 555 0100',
        ]]);

        $footer = Footer::resolve(['email' => 'jane@example.com', 'country' => 'Spain', 'state' => 'Madrid', 'city' => 'Madrid', 'address' => '456 Side Street', 'zip' => '28001', 'phone' => '+1 555 0199', 'show' => false, 'showCopyright' => false]);

        $this->assertSame(
            ['jane@example.com', 'Spain', 'Madrid', 'Madrid', '456 Side Street', '28001', '+1 555 0199', false, false],
            [$footer->email, $footer->country, $footer->state, $footer->city, $footer->address, $footer->zip, $footer->phone, $footer->show, $footer->showCopyright],
        );
    }

    #[Test]
    public function it_leaves_out_details_set_to_nothing(): void
    {
        config(['mail_components.footer' => ['email' => 'john@example.com', 'city' => 'Rome', 'phone' => '+1 555 0100']]);

        $footer = Footer::resolve(['email' => '', 'city' => '', 'phone' => '']);

        $this->assertSame(['', '', '', ''], [$footer->email, $footer->fullAddress, $footer->mapUrl, $footer->phoneUrl]);
    }

    /**
     * @param  array<string, string>  $parts
     */
    #[Test]
    #[DataProvider('addresses')]
    public function it_joins_the_full_address(array $parts, string $expected): void
    {
        $this->assertSame($expected, Footer::resolve($parts)->fullAddress);
    }

    #[Test]
    public function it_searches_the_full_address_on_a_map(): void
    {
        $footer = Footer::resolve(['country' => 'Italy', 'state' => 'Lazio', 'city' => 'Rome', 'address' => '123 Main Street', 'zip' => '00100']);

        $this->assertSame('https://www.google.com/maps/search/?api=1&query=123%20Main%20Street%2C%20Rome%2C%2000100%2C%20Lazio%2C%20Italy', $footer->mapUrl);
    }

    #[Test]
    #[DataProvider('phones')]
    public function it_dials_the_phone(string $phone, string $expected): void
    {
        $this->assertSame($expected, Footer::resolve(['phone' => $phone])->phoneUrl);
    }

    #[Test]
    #[DataProvider('switches')]
    public function it_reads_the_show_switch(bool|string|null $given, bool $config, bool $expected): void
    {
        config(['mail_components.footer.show' => $config]);

        $this->assertSame($expected, Footer::resolve(['show' => $given])->show);
    }

    #[Test]
    #[DataProvider('switches')]
    public function it_reads_the_show_copyright_switch(bool|string|null $given, bool $config, bool $expected): void
    {
        config(['mail_components.footer.show_copyright' => $config]);

        $this->assertSame($expected, Footer::resolve(['showCopyright' => $given])->showCopyright);
    }

    #[Test]
    public function it_renders_the_footer_view(): void
    {
        $this->assertSame('mail-components::footer', Footer::resolve([])->render()->name());
    }

    /**
     * Parts of an address with the full address.
     *
     * @return array<string, array{array<string, string>, string}>
     */
    public static function addresses(): array
    {
        return [
            'every part' => [['country' => 'Italy', 'state' => 'Lazio', 'city' => 'Rome', 'address' => '123 Main Street', 'zip' => '00100'], '123 Main Street, Rome, 00100, Lazio, Italy'],
            'city and country' => [['country' => 'Italy', 'city' => 'Rome'], 'Rome, Italy'],
            'only the country' => [['country' => 'Italy'], 'Italy'],
            'blank parts' => [['country' => ' ', 'city' => 'Rome', 'zip' => ''], 'Rome'],
            'none' => [[], ''],
        ];
    }

    /**
     * Phone numbers with the link that dials them.
     *
     * @return array<string, array{string, string}>
     */
    public static function phones(): array
    {
        return [
            'international' => ['+1 555 0100', 'tel:+15550100'],
            'with brackets and dashes' => [' +1 (555) 010-0 ', 'tel:+15550100'],
            'local' => ['555 0100', 'tel:5550100'],
            'plus in the middle' => ['555+0100', 'tel:5550100'],
        ];
    }

    /**
     * Switch values given and in the config, with the result.
     *
     * @return array<string, array{bool|string|null, bool, bool}>
     */
    public static function switches(): array
    {
        return [
            'nothing given, on in the config' => [null, true, true],
            'nothing given, off in the config' => [null, false, false],
            'bound false' => [false, true, false],
            'bound true' => [true, false, true],
            'the text false' => ['false', true, false],
            'the text true' => ['true', false, true],
        ];
    }
}
