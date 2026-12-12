<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Tests\Feature\Concerns;

use Bjnstnkvc\MailComponents\Components\Button\View\Components\Button;
use Bjnstnkvc\MailComponents\Components\Footer\View\Components\Footer;
use Bjnstnkvc\MailComponents\Components\Spacer\View\Components\Spacer;
use Bjnstnkvc\MailComponents\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use TypeError;

class FallsBackToConfigTest extends TestCase
{
    #[Test]
    public function it_takes_props_from_the_config_when_left_out(): void
    {
        config(['mail_components.spacer' => ['height' => 24, 'background' => 'surface']]);

        $spacer = Spacer::resolve([]);

        $this->assertSame([24, '#ffffff'], [$spacer->height, $spacer->background]);
    }

    #[Test]
    #[DataProvider('blanks')]
    public function it_takes_props_from_the_config_when_blank(int|string|null $height, ?string $background, int $expected): void
    {
        config(['mail_components.spacer' => ['height' => 24, 'background' => 'surface']]);

        $spacer = Spacer::resolve(['height' => $height, 'background' => $background]);

        $this->assertSame([$expected, '#ffffff'], [$spacer->height, $spacer->background]);
    }

    #[Test]
    public function it_takes_package_defaults_without_a_config(): void
    {
        config(['mail_components.spacer' => []]);

        $spacer = Spacer::resolve(['height' => null]);

        $this->assertSame([16, 'transparent'], [$spacer->height, $spacer->background]);
    }

    #[Test]
    public function it_keeps_blank_props_that_can_be_empty(): void
    {
        config(['mail_components.footer.email' => 'john@example.com']);

        $this->assertSame('', Footer::resolve(['email' => ''])->email);
        $this->assertSame('john@example.com', Footer::resolve(['email' => null])->email);
    }

    #[Test]
    public function it_needs_props_without_a_default(): void
    {
        $this->expectException(TypeError::class);

        Button::resolve(['url' => null]);
    }

    #[Test]
    public function it_takes_bound_nulls_from_the_config_in_blade(): void
    {
        config(['mail_components.spacer.height' => 24]);

        $this->blade('<x-email::spacer :height="null" background="" />')
            ->assertSee('style="height: 24px; background-color: transparent;', false);
    }

    /**
     * Blank props with the height they give.
     *
     * @return array<string, array{int|string|null, string|null, int}>
     */
    public static function blanks(): array
    {
        return [
            'null' => [null, null, 24],
            'empty' => ['', '', 24],
            'zero' => [0, '', 0],
        ];
    }
}
