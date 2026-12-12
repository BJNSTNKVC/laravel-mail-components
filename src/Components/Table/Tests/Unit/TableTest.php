<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Components\Table\Tests\Unit;

use Bjnstnkvc\MailComponents\Components\Table\View\Components\Table;
use Bjnstnkvc\MailComponents\Tests\TestCase;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Fluent;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use stdClass;

class TableTest extends TestCase
{
    #[Test]
    public function it_takes_its_settings_from_the_config(): void
    {
        config(['mail_components.table' => [
            'background' => 'background',
            'header_background' => 'surface',
            'border_color' => 'primary',
            'row_index' => true,
        ]]);

        $table = Table::resolve([]);

        $this->assertSame(
            ['#f2f2f2', 'dark-bg-background', '#ffffff', 'dark-bg-surface', '#000000', 'dark-border-primary', true],
            [$table->background, $table->dark, $table->headerBackground, $table->darkHeader, $table->borderColor, $table->darkBorder, $table->rowIndex],
        );
    }

    #[Test]
    public function it_has_defaults_without_settings_of_its_own(): void
    {
        config(['mail_components.table' => []]);

        $table = Table::resolve([]);

        $this->assertSame(
            ['#ffffff', 'dark-bg-surface', '#eae9e9', 'dark-bg-muted', '#dcdbdb', 'dark-border-border', false, null, [], []],
            [$table->background, $table->dark, $table->headerBackground, $table->darkHeader, $table->borderColor, $table->darkBorder, $table->rowIndex, $table->model, $table->headers, $table->rows],
        );
    }

    #[Test]
    public function it_prefers_its_own_settings_over_the_config(): void
    {
        config(['mail_components.table' => [
            'background' => 'background',
            'header_background' => 'surface',
            'border_color' => 'primary',
            'row_index' => true,
        ]]);

        $table = Table::resolve(['background' => '#fef3c7', 'headerBackground' => 'transparent', 'borderColor' => '#cccccc', 'rowIndex' => false]);

        $this->assertSame(
            ['#fef3c7', 'dark-keep', 'transparent', '', '#cccccc', '', false],
            [$table->background, $table->dark, $table->headerBackground, $table->darkHeader, $table->borderColor, $table->darkBorder, $table->rowIndex],
        );
    }

    #[Test]
    #[DataProvider('colors')]
    public function it_resolves_a_readable_text_color(string $background, ?string $expected, string $dark): void
    {
        $table = Table::resolve(['background' => $background, 'headerBackground' => 'transparent']);

        $this->assertSame([$expected, $dark, $expected, $dark], [$table->color, $table->darkText, $table->headerColor, $table->darkHeaderText]);
    }

    #[Test]
    public function it_resolves_a_text_color_for_its_header_of_its_own(): void
    {
        $table = Table::resolve(['background' => 'surface', 'headerBackground' => 'primary']);

        $this->assertSame(['#000000', 'dark-text-text', '#ffffff', 'dark-text-primary-text'], [$table->color, $table->darkText, $table->headerColor, $table->darkHeaderText]);
    }

    #[Test]
    public function it_keeps_the_text_color_of_the_layout_when_readable(): void
    {
        config(['mail_components.layout.color' => '#333333']);

        $this->assertSame('#333333', Table::resolve(['background' => '#fef3c7'])->color);
        $this->assertSame('#ffffff', Table::resolve(['background' => '#1e3a8a'])->color);
    }

    #[Test]
    public function it_has_no_dark_classes_with_dark_mode_off(): void
    {
        config(['mail_components.dark_mode' => false]);

        $table = Table::resolve(['headerBackground' => 'primary']);

        $this->assertSame(
            ['', '', '', '', '', '#ffffff'],
            [$table->dark, $table->darkHeader, $table->darkBorder, $table->darkText, $table->darkHeaderText, $table->headerColor],
        );
    }

    #[Test]
    #[DataProvider('switches')]
    public function it_resolves_its_row_index(bool|string|null $rowIndex, bool $config, bool $expected): void
    {
        config(['mail_components.table.row_index' => $config]);

        $this->assertSame($expected, Table::resolve(['rowIndex' => $rowIndex])->rowIndex);
    }

    /**
     * @param  array<array-key, mixed>|Collection<int, mixed>  $model
     */
    #[Test]
    #[DataProvider('models')]
    public function it_takes_its_headers_and_rows_from_a_model(array|Collection $model): void
    {
        $table = Table::resolve(['model' => $model, 'headers' => 'Lorem', 'rows' => '1:Ipsum']);

        $this->assertSame(['First name', 'Email'], $table->headers);
        $this->assertSame([['John', 'john@example.com'], ['Jane', 'jane@example.com']], $table->rows);
    }

    #[Test]
    public function it_takes_every_key_of_its_records(): void
    {
        $table = Table::resolve(['model' => [['first_name' => 'John'], ['email' => 'jane@example.com', 'age' => 30]]]);

        $this->assertSame(['First name', 'Email', 'Age'], $table->headers);
        $this->assertSame([['John', '', ''], ['', 'jane@example.com', '30']], $table->rows);
    }

    #[Test]
    public function it_renders_nothing_for_a_model_without_records(): void
    {
        $table = Table::resolve(['model' => new Collection]);

        $this->assertSame([[], []], [$table->headers, $table->rows]);
    }

    /**
     * @param  array<array-key, mixed>|string  $headers
     * @param  list<string>  $expected
     */
    #[Test]
    #[DataProvider('headers')]
    public function it_resolves_its_headers(array|string $headers, array $expected): void
    {
        $this->assertSame($expected, Table::resolve(['headers' => $headers])->headers);
    }

    /**
     * @param  array<array-key, mixed>|string  $rows
     * @param  list<list<string>>  $expected
     */
    #[Test]
    #[DataProvider('rows')]
    public function it_resolves_its_rows(array|string $rows, array $expected): void
    {
        $this->assertSame($expected, Table::resolve(['rows' => $rows])->rows);
    }

    #[Test]
    public function it_gives_every_row_as_many_cells_as_the_longest(): void
    {
        $table = Table::resolve(['headers' => 'First name, Last name', 'rows' => '1:John, 2:Jane|Doe|jane@example.com']);

        $this->assertSame(['First name', 'Last name', ''], $table->headers);
        $this->assertSame([['John', '', ''], ['Jane', 'Doe', 'jane@example.com']], $table->rows);
    }

    #[Test]
    public function it_renders_the_table_view(): void
    {
        $this->assertSame('mail-components::table', Table::resolve([])->render()->name());
    }

    /**
     * Backgrounds with their text color and its dark class.
     *
     * @return array<string, array{string, string|null, string}>
     */
    public static function colors(): array
    {
        return [
            'transparent' => ['transparent', null, ''],
            'theme color with a text color' => ['primary', '#ffffff', 'dark-text-primary-text'],
            'theme color' => ['surface', '#000000', 'dark-text-text'],
            'light color of its own' => ['#fef3c7', '#000000', ''],
            'dark color of its own' => ['#1e3a8a', '#ffffff', ''],
        ];
    }

    /**
     * Row index values with the config and the switch they give.
     *
     * @return array<string, array{bool|string|null, bool, bool}>
     */
    public static function switches(): array
    {
        return [
            'none with the config off' => [null, false, false],
            'none with the config on' => [null, true, true],
            'on' => [true, false, true],
            'off with the config on' => [false, true, false],
            'text on' => ['true', false, true],
            'text off with the config on' => ['false', true, false],
        ];
    }

    /**
     * Ways to pass records to the table.
     *
     * @return array<string, array{array<array-key, mixed>|Collection<int, mixed>}>
     */
    public static function models(): array
    {
        $records = [
            ['first_name' => 'John', 'email' => 'john@example.com'],
            ['first_name' => 'Jane', 'email' => 'jane@example.com'],
        ];

        $object = new stdClass;
        $object->first_name = 'Jane';
        $object->email = 'jane@example.com';

        $model = new class extends Model
        {
            /**
             * Attributes left out of the record.
             *
             * @var list<string>
             */
            protected $hidden = ['password'];
        };

        /** @var Collection<int, mixed> $collection */
        $collection = new Collection($records);

        /** @var Collection<int, mixed> $models */
        $models = new Collection([
            (clone $model)->forceFill(['first_name' => 'John', 'email' => 'john@example.com', 'password' => 'secret']),
            (clone $model)->forceFill(['first_name' => 'Jane', 'email' => 'jane@example.com', 'password' => 'secret']),
        ]);

        return [
            'array' => [$records],
            'collection' => [$collection],
            'models' => [$models],
            'objects' => [[new Fluent($records[0]), $object]],
        ];
    }

    /**
     * Headers given with the labels they give.
     *
     * @return array<string, array{array<array-key, mixed>|string, list<string>}>
     */
    public static function headers(): array
    {
        return [
            'list' => ['First name, Last name', ['First name', 'Last name']],
            'keys' => ['first_name,last_name', ['First name', 'Last name']],
            'blank parts' => [' Name , , Email ,', ['Name', 'Email']],
            'escaped text' => ['Lorem &amp; ipsum, &quot;Dolor&quot;', ['Lorem & ipsum', '"Dolor"']],
            'array' => [['first_name', 'Lorem, ipsum', 30], ['First name', 'Lorem, ipsum', '30']],
            'array with keys' => [['name' => 'Name', 'email' => 'Email'], ['Name', 'Email']],
        ];
    }

    /**
     * Rows given with the cells they give.
     *
     * @return array<string, array{array<array-key, mixed>|string, list<list<string>>}>
     */
    public static function rows(): array
    {
        return [
            'keyed list' => ['1:John|Doe, 2:Jane|Doe', [['John', 'Doe'], ['Jane', 'Doe']]],
            'list without keys' => ['John|Doe,Jane|Doe', [['John', 'Doe'], ['Jane', 'Doe']]],
            'colons in values' => ['1:10:30|https://example.com', [['10:30', 'https://example.com']]],
            'one value' => ['1:John Doe', [['John Doe']]],
            'empty cells' => ['1:John||Doe, 2: | ', [['John', '', 'Doe'], ['', '', '']]],
            'escaped text' => ['1:Lorem &amp; ipsum|&lt;b&gt;', [['Lorem & ipsum', '<b>']]],
            'arrays' => [[['John', 'Doe'], ['Jane', null, 30]], [['John', 'Doe', ''], ['Jane', '', '30']]],
            'arrays with keys' => [[['first' => 'John', 'last' => 'Doe']], [['John', 'Doe']]],
            'values' => [['John', 'Jane'], [['John'], ['Jane']]],
            'values that are not text' => [[[true, false, 1.5, ['Lorem'], new Fluent]], [['1', '', '1.5', '', '']]],
        ];
    }
}
