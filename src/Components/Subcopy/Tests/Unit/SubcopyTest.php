<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Components\Subcopy\Tests\Unit;

use Bjnstnkvc\MailComponents\Components\Subcopy\View\Components\Subcopy;
use Bjnstnkvc\MailComponents\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class SubcopyTest extends TestCase
{
    #[Test]
    public function it_takes_its_background_from_the_config(): void
    {
        config(['mail_components.subcopy.background' => 'surface']);

        $subcopy = Subcopy::resolve([]);

        $this->assertSame(['#ffffff', 'dark-bg-surface'], [$subcopy->background, $subcopy->dark]);
    }

    #[Test]
    public function it_has_a_default_without_settings_of_its_own(): void
    {
        config(['mail_components.subcopy' => []]);

        $this->assertSame('transparent', Subcopy::resolve([])->background);
    }

    #[Test]
    public function it_prefers_its_own_background_over_the_config(): void
    {
        config(['mail_components.subcopy.background' => 'surface']);

        $this->assertSame('transparent', Subcopy::resolve(['background' => 'transparent'])->background);
    }

    #[Test]
    #[DataProvider('backgrounds')]
    public function it_resolves_its_background(?string $background, string $expected, string $dark): void
    {
        $subcopy = Subcopy::resolve(['background' => $background]);

        $this->assertSame([$expected, $dark], [$subcopy->background, $subcopy->dark]);
    }

    #[Test]
    public function it_has_no_dark_class_with_dark_mode_off(): void
    {
        config(['mail_components.dark_mode' => false]);

        $this->assertSame('', Subcopy::resolve(['background' => 'surface'])->dark);
    }

    #[Test]
    public function it_renders_the_subcopy_view(): void
    {
        $this->assertSame('mail-components::subcopy', Subcopy::resolve([])->render()->name());
    }

    /**
     * Backgrounds with the color and dark class they give.
     *
     * @return array<string, array{string|null, string, string}>
     */
    public static function backgrounds(): array
    {
        return [
            'none' => [null, 'transparent', ''],
            'empty' => ['', 'transparent', ''],
            'theme color' => ['surface', '#ffffff', 'dark-bg-surface'],
            'color of its own' => ['#fef3c7', '#fef3c7', 'dark-keep'],
            'transparent' => ['transparent', 'transparent', ''],
        ];
    }
}
