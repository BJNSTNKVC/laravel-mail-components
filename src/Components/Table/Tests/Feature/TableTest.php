<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Components\Table\Tests\Feature;

use Bjnstnkvc\MailComponents\Tests\TestCase;
use Illuminate\Support\Collection;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class TableTest extends TestCase
{
    #[Test]
    public function it_renders_an_empty_table(): void
    {
        $this->blade('<x-email::table />')
            ->assertSee('<table class="table table__small"', false)
            ->assertDontSee('<td>', false);
    }

    #[Test]
    public function it_renders_a_custom_background(): void
    {
        $this->blade('<x-email::table background="#ffffff" />')->assertSee('background-color: #ffffff', false);
    }

    #[Test]
    public function it_renders_a_custom_header_background(): void
    {
        $this->blade('<x-email::table header-background="#eeeeee" />')->assertSee('background-color: #eeeeee', false);
    }

    #[Test]
    public function it_numbers_the_rows(): void
    {
        $this->blade('<x-email::table row-index="true" headers="Name" columns="1:John,2:Jane" />')
            ->assertSeeInOrder(['<th>#</th>', '<td>1</td>', '<td>John</td>', '<td>2</td>', '<td>Jane</td>'], false);
    }

    #[Test]
    #[DataProvider('models')]
    public function it_renders_a_model(mixed $model): void
    {
        $this->blade('<x-email::table :model="$model" />', ['model' => $model])
            ->assertSeeInOrder([
                '<th>First name</th>', '<th>Email</th>',
                '<td>John</td>', '<td>john@example.com</td>',
                '<td>Jane</td>', '<td>jane@example.com</td>',
            ], false);
    }

    #[Test]
    public function it_renders_headers_and_rows_from_text(): void
    {
        $this->blade('<x-email::table headers="first_name, last_name" columns="1:John|Doe, 2:Jane|Doe" />')
            ->assertSeeInOrder([
                '<th>First name</th>', '<th>Last name</th>',
                '<td>John</td>', '<td>Doe</td>',
                '<td>Jane</td>', '<td>Doe</td>',
            ], false);
    }

    #[Test]
    public function it_renders_headers_and_rows_from_arrays(): void
    {
        $this->blade('<x-email::table :headers="$headers" :columns="$columns" />', [
            'headers' => ['First name', 'Last name'],
            'columns' => [['John', 'Doe'], ['Jane', 'Doe']],
        ])->assertSeeInOrder([
            '<th>First name</th>', '<th>Last name</th>',
            '<td>John</td>', '<td>Doe</td>',
            '<td>Jane</td>', '<td>Doe</td>',
        ], false);
    }

    /**
     * Ways to pass records to the table.
     *
     * @return array<string, array{mixed}>
     */
    public static function models(): array
    {
        $records = [
            ['first_name' => 'John', 'email' => 'john@example.com'],
            ['first_name' => 'Jane', 'email' => 'jane@example.com'],
        ];

        return [
            'array' => [$records],
            'collection' => [new Collection($records)],
        ];
    }
}
