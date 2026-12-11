<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Components\Grid\Tests\Feature;

use Bjnstnkvc\MailComponents\Tests\Concerns\SendsEmails;
use Bjnstnkvc\MailComponents\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class GridTest extends TestCase
{
    use SendsEmails;

    #[Test]
    public function it_renders_the_slot_in_a_single_column(): void
    {
        $this->blade('<x-email::grid>Lorem ipsum</x-email::grid>')
            ->assertSee('class="grid grid-col-1"', false)
            ->assertSee('Lorem ipsum');
    }

    #[Test]
    public function it_renders_a_custom_background(): void
    {
        $this->blade('<x-email::grid background="#ffffff" />')->assertSee('bgcolor="#ffffff"', false);
    }

    #[Test]
    #[DataProvider('columns')]
    public function it_renders_every_column(int $columns, string $width): void
    {
        $html = (string) $this->blade(<<<'BLADE'
            <x-email::grid :columns="$columns">
                <x-slot:one>First</x-slot:one>
                <x-slot:two>Second</x-slot:two>
                <x-slot:three>Third</x-slot:three>
                <x-slot:four>Fourth</x-slot:four>
            </x-email::grid>
            BLADE, ['columns' => $columns]);

        foreach (['First', 'Second', 'Third', 'Fourth'] as $index => $column) {
            $this->assertSame($index < $columns, str_contains($html, $column), sprintf('Unexpected visibility of [%s].', $column));
        }

        $this->assertSame($columns, substr_count($html, sprintf('style="width: %s; padding: 0 8px;', $width)));
    }

    #[Test]
    #[DataProvider('spacings')]
    public function it_adds_spacing_around_the_columns(string $spacing, int $lines): void
    {
        $html = (string) $this->blade('<x-email::grid :spacing="$spacing" />', ['spacing' => $spacing]);

        $this->assertSame($lines, substr_count($html, 'line-height: 16px;'));
    }

    #[Test]
    public function it_renders_its_columns_below_each_other_as_text(): void
    {
        $this->assertSame("Lorem\n\nIpsum", $this->text(<<<'BLADE'
            <x-email::grid columns="2">
                <x-slot:one>Lorem</x-slot:one>
                <x-slot:two>Ipsum</x-slot:two>
                <x-slot:three>Dolor</x-slot:three>
            </x-email::grid>
            BLADE));
        $this->assertSame('Lorem ipsum', $this->text('<x-email::grid>Lorem ipsum</x-email::grid>'));
    }

    /**
     * Supported column counts and how wide each column is.
     *
     * @return array<string, array{int, string}>
     */
    public static function columns(): array
    {
        return [
            'one column' => [1, '100%'],
            'two columns' => [2, '50%'],
            'three columns' => [3, '33.33%'],
            'four columns' => [4, '25%'],
        ];
    }

    /**
     * Spacing options and how many new lines they add.
     *
     * @return array<string, array{string, int}>
     */
    public static function spacings(): array
    {
        return [
            'top' => ['top', 1],
            'bottom' => ['bottom', 1],
            'both' => ['top, bottom', 2],
            'none' => ['none', 0],
        ];
    }
}
