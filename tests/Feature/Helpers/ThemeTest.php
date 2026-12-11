<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Tests\Feature\Helpers;

use Bjnstnkvc\MailComponents\Helpers\Theme;
use Bjnstnkvc\MailComponents\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class ThemeTest extends TestCase
{
    #[Test]
    #[DataProvider('colors')]
    public function it_resolves_a_color(?string $color, string $expected): void
    {
        config(['mail_components.theme.surface' => '#fafafa']);

        $this->assertSame($expected, Theme::color($color));
    }

    /**
     * Colors and what they resolve to.
     *
     * @return array<string, array{string|null, string}>
     */
    public static function colors(): array
    {
        return [
            'theme color' => ['surface', '#fafafa'],
            'hex color' => ['#4f46e5', '#4f46e5'],
            'color name' => ['red', 'red'],
            'color function' => ['rgb(0, 0, 0, 0.5)', 'rgb(0, 0, 0, 0.5)'],
            'image address' => ['https://example.com/hero.png', 'https://example.com/hero.png'],
            'setting that is not a color' => ['buttons', 'buttons'],
            'nothing' => [null, ''],
        ];
    }
}
