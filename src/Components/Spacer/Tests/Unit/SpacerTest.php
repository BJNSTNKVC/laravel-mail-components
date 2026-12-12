<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Components\Spacer\Tests\Unit;

use Bjnstnkvc\MailComponents\Components\Spacer\View\Components\Spacer;
use Bjnstnkvc\MailComponents\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class SpacerTest extends TestCase
{
    #[Test]
    public function it_takes_its_settings_from_the_config(): void
    {
        config(['mail_components.spacer' => ['height' => 24, 'background' => 'surface']]);

        $spacer = Spacer::resolve([]);

        $this->assertSame([24, '#ffffff'], [$spacer->height, $spacer->background]);
    }

    #[Test]
    public function it_has_defaults_without_settings_of_its_own(): void
    {
        config(['mail_components.spacer' => []]);

        $spacer = Spacer::resolve([]);

        $this->assertSame([16, 'transparent'], [$spacer->height, $spacer->background]);
    }

    #[Test]
    #[DataProvider('heights')]
    public function it_prefers_its_own_height_over_the_config(?int $height, int $expected): void
    {
        config(['mail_components.spacer.height' => 24]);

        $this->assertSame($expected, Spacer::resolve(['height' => $height])->height);
    }

    #[Test]
    #[DataProvider('backgrounds')]
    public function it_resolves_its_background(?string $background, string $expected, string $dark): void
    {
        $spacer = Spacer::resolve(['background' => $background]);

        $this->assertSame([$expected, $dark], [$spacer->background, $spacer->dark]);
    }

    #[Test]
    public function it_has_no_dark_class_with_dark_mode_off(): void
    {
        config(['mail_components.dark_mode' => false]);

        $this->assertSame('', Spacer::resolve(['background' => 'surface'])->dark);
    }

    /**
     * Heights given and the one used.
     *
     * @return array<string, array{int|null, int}>
     */
    public static function heights(): array
    {
        return [
            'none' => [null, 24],
            'custom' => [32, 32],
            'zero' => [0, 0],
        ];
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
            'theme color' => ['border', '#dcdbdb', 'dark-bg-border'],
            'color of its own' => ['#fef3c7', '#fef3c7', 'dark-keep'],
            'transparent' => ['transparent', 'transparent', ''],
        ];
    }
}
