<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Components\Grid\Tests\Unit;

use Bjnstnkvc\MailComponents\Components\Grid\View\Components\Grid;
use Bjnstnkvc\MailComponents\Tests\TestCase;
use Illuminate\View\ComponentSlot;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class GridTest extends TestCase
{
    #[Test]
    public function it_takes_its_settings_from_the_config(): void
    {
        config(['mail_components.grid' => [
            'background' => 'surface',
            'spacing' => 'bottom',
        ]]);

        $grid = Grid::resolve([]);

        $this->assertSame(['#ffffff', 'dark-bg-surface', 'bottom'], [$grid->background, $grid->dark, $grid->spacing]);
    }

    #[Test]
    public function it_has_defaults_without_settings_of_its_own(): void
    {
        config(['mail_components.grid' => []]);

        $grid = Grid::resolve([]);

        $this->assertSame(['transparent', '', 1, 'top, bottom'], [$grid->background, $grid->dark, $grid->columns, $grid->spacing]);
    }

    #[Test]
    public function it_prefers_its_own_settings_over_the_config(): void
    {
        config(['mail_components.grid' => [
            'background' => 'surface',
            'spacing' => 'top, bottom',
        ]]);

        $grid = Grid::resolve(['background' => 'transparent', 'columns' => 2, 'spacing' => 'none']);

        $this->assertSame(['transparent', 2, 'none'], [$grid->background, $grid->columns, $grid->spacing]);
    }

    #[Test]
    #[DataProvider('backgrounds')]
    public function it_resolves_its_background(?string $background, string $expected, string $dark): void
    {
        $grid = Grid::resolve(['background' => $background]);

        $this->assertSame([$expected, $dark], [$grid->background, $grid->dark]);
    }

    #[Test]
    public function it_has_no_dark_class_with_dark_mode_off(): void
    {
        config(['mail_components.dark_mode' => false]);

        $this->assertSame('', Grid::resolve(['background' => 'surface'])->dark);
    }

    #[Test]
    #[DataProvider('columns')]
    public function it_takes_one_to_four_columns(int $columns): void
    {
        $this->assertSame($columns, Grid::resolve(['columns' => $columns])->columns);
    }

    #[Test]
    #[DataProvider('wrongColumns')]
    public function it_refuses_any_other_number_of_columns(int $columns): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("The Grid component takes 1 to 4 columns, [$columns] given.");

        Grid::resolve(['columns' => $columns]);
    }

    #[Test]
    #[DataProvider('spacings')]
    public function it_resolves_its_spacing(?string $spacing, string $expected): void
    {
        $this->assertSame($expected, Grid::resolve(['spacing' => $spacing])->spacing);
    }

    #[Test]
    public function it_turns_the_text_of_its_columns_into_slots(): void
    {
        $grid = Grid::resolve(['one' => 'Lorem', 'two' => '"Ipsum" & <b>dolor</b>', 'three' => 'Lorem &amp; ipsum']);

        $this->assertSame(
            ['Lorem', '&quot;Ipsum&quot; &amp; &lt;b&gt;dolor&lt;/b&gt;', 'Lorem &amp; ipsum', ''],
            array_map(fn (ComponentSlot|string|null $column): string => $column instanceof ComponentSlot ? $column->toHtml() : 'not a slot', [$grid->one, $grid->two, $grid->three, $grid->four]),
        );
    }

    #[Test]
    public function it_keeps_slots_given_as_columns(): void
    {
        $slot = new ComponentSlot('<b>Lorem</b>', ['id' => 'first']);

        $this->assertSame($slot, Grid::resolve(['one' => $slot])->one);
    }

    #[Test]
    public function it_renders_the_grid_view(): void
    {
        $this->assertSame('mail-components::grid', Grid::resolve([])->render()->name());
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

    /**
     * Every number of columns the Grid takes.
     *
     * @return array<string, array{int}>
     */
    public static function columns(): array
    {
        return [
            'one' => [1],
            'two' => [2],
            'three' => [3],
            'four' => [4],
        ];
    }

    /**
     * Numbers of columns the Grid can't render.
     *
     * @return array<string, array{int}>
     */
    public static function wrongColumns(): array
    {
        return [
            'none' => [0],
            'negative' => [-1],
            'five' => [5],
        ];
    }

    /**
     * Spacings given with the one used.
     *
     * @return array<string, array{string|null, string}>
     */
    public static function spacings(): array
    {
        return [
            'none given' => [null, 'top, bottom'],
            'empty' => ['', 'top, bottom'],
            'top' => ['top', 'top'],
            'bottom' => ['bottom', 'bottom'],
            'none' => ['none', 'none'],
        ];
    }
}
