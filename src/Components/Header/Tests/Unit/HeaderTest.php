<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Components\Header\Tests\Unit;

use Bjnstnkvc\MailComponents\Components\Header\View\Components\Header;
use Bjnstnkvc\MailComponents\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class HeaderTest extends TestCase
{
    #[Test]
    public function it_takes_its_settings_from_the_config(): void
    {
        config(['mail_components.header' => [
            'show' => false,
            'app_url' => 'https://example.com',
            'logo' => 'https://example.com/logo.png',
            'width' => 120,
            'height' => 50,
        ]]);

        $header = Header::resolve([]);

        $this->assertSame(
            ['https://example.com', 'https://example.com/logo.png', 120, 50, false],
            [$header->appUrl, $header->logo, $header->width, $header->height, $header->showLogo],
        );
    }

    #[Test]
    public function it_has_defaults_without_settings_of_its_own(): void
    {
        config(['app.url' => 'https://example.com', 'mail_components.header' => []]);

        $header = Header::resolve([]);

        $this->assertSame(
            ['https://example.com', null, 75, 75, true],
            [$header->appUrl, $header->logo, $header->width, $header->height, $header->showLogo],
        );
    }

    #[Test]
    public function it_prefers_its_own_settings_over_the_config(): void
    {
        config(['mail_components.header' => [
            'show' => true,
            'app_url' => 'https://example.com',
            'logo' => 'https://example.com/logo.png',
            'width' => 120,
            'height' => 50,
        ]]);

        $header = Header::resolve(['appUrl' => 'https://example.org', 'logo' => 'https://example.org/logo.png', 'width' => 200, 'height' => 80, 'showLogo' => false]);

        $this->assertSame(
            ['https://example.org', 'https://example.org/logo.png', 200, 80, false],
            [$header->appUrl, $header->logo, $header->width, $header->height, $header->showLogo],
        );
    }

    #[Test]
    #[DataProvider('appUrls')]
    public function it_opens_the_app(?string $appUrl, ?string $config, ?string $app, ?string $expected): void
    {
        config(['app.url' => $app, 'mail_components.header.app_url' => $config]);

        $this->assertSame($expected, Header::resolve(['appUrl' => $appUrl])->appUrl);
    }

    #[Test]
    public function it_shows_the_app_name_without_a_logo(): void
    {
        config(['mail_components.header.logo' => 'https://example.com/logo.png']);

        $this->assertSame('', Header::resolve(['logo' => ''])->logo);
    }

    #[Test]
    public function it_takes_its_size_from_the_config_when_it_has_none(): void
    {
        $header = Header::resolve(['width' => '', 'height' => null]);

        $this->assertSame([75, 75], [$header->width, $header->height]);
    }

    #[Test]
    #[DataProvider('switches')]
    public function it_reads_the_show_logo_switch(bool|string|null $given, bool $config, bool $expected): void
    {
        config(['mail_components.header.show' => $config]);

        $this->assertSame($expected, Header::resolve(['showLogo' => $given])->showLogo);
    }

    #[Test]
    public function it_renders_the_header_view(): void
    {
        $this->assertSame('mail-components::header', Header::resolve([])->render()->name());
    }

    /**
     * Addresses given, in the config and of the app, with the one opened.
     *
     * @return array<string, array{?string, ?string, ?string, ?string}>
     */
    public static function appUrls(): array
    {
        return [
            'its own' => ['https://example.org', 'https://example.com', 'https://example.net', 'https://example.org'],
            'from the config' => [null, 'https://example.com', 'https://example.net', 'https://example.com'],
            'of the app' => [null, null, 'https://example.net', 'https://example.net'],
            'none' => ['', 'https://example.com', 'https://example.net', ''],
            'none anywhere' => [null, null, null, null],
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
