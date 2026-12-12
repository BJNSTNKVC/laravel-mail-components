<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Components\Table\Tests\Feature;

use Bjnstnkvc\MailComponents\Tests\Concerns\SendsEmails;
use Bjnstnkvc\MailComponents\Tests\TestCase;
use Illuminate\Support\Collection;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class TableTest extends TestCase
{
    use SendsEmails;

    #[Test]
    public function it_renders_an_empty_table(): void
    {
        $this->blade('<x-email::table headers="Name" />')
            ->assertSee('class="table__data dark-bg-surface"', false)
            ->assertDontSee('align="left"', false);
    }

    #[Test]
    public function it_renders_a_custom_background(): void
    {
        $this->blade('<x-email::table background="#ffffff" headers="Name" />')->assertSee('background-color: #ffffff', false);
    }

    #[Test]
    public function it_renders_a_custom_header_background(): void
    {
        $this->blade('<x-email::table header-background="#eeeeee" headers="Name" />')
            ->assertSee('bgcolor="#eeeeee"', false)
            ->assertSee('background-color: #eeeeee', false);
    }

    #[Test]
    public function it_renders_a_custom_border_color(): void
    {
        $this->blade('<x-email::table border-color="#cccccc" headers="Name" rows="1:John,2:Jane" />')
            ->assertSee('border-bottom: 2px solid #cccccc;', false)
            ->assertSee('border-bottom: 1px solid #cccccc;', false);
    }

    #[Test]
    public function it_turns_the_header_and_lines_dark(): void
    {
        $this->blade('<x-email::table row-index="true" headers="Name" rows="1:John,2:Jane" />')
            ->assertSee('class="dark-bg-muted dark-text-text dark-border-border"', false)
            ->assertSee('class="dark-text-text dark-border-border"', false);
    }

    #[Test]
    public function it_follows_the_theme(): void
    {
        config([
            'mail_components.theme.surface' => '#fafafa',
            'mail_components.theme.muted' => '#e0e7ff',
            'mail_components.theme.border' => '#c7d2fe',
        ]);

        $this->blade('<x-email::table headers="Name" />')
            ->assertSee('style="background-color: #fafafa;"', false)
            ->assertSee('background-color: #e0e7ff; color: #000000; border-bottom: 2px solid #c7d2fe;', false);
    }

    #[Test]
    public function it_numbers_the_rows(): void
    {
        $this->blade('<x-email::table row-index="true" headers="Name" rows="1:John,2:Jane" />')
            ->assertSeeInOrder(['>#</th>', '>1</td>', '>John</td>', '>2</td>', '>Jane</td>'], false);
    }

    #[Test]
    #[DataProvider('models')]
    public function it_renders_a_model(mixed $model): void
    {
        $this->blade('<x-email::table :model="$model" />', ['model' => $model])
            ->assertSeeInOrder([
                '>First name</th>', '>Email</th>',
                '>John</td>', '>john@example.com</td>',
                '>Jane</td>', '>jane@example.com</td>',
            ], false);
    }

    #[Test]
    public function it_renders_headers_and_rows_from_text(): void
    {
        $this->blade('<x-email::table headers="first_name, last_name" rows="1:John|Doe, 2:Jane|Doe" />')
            ->assertSeeInOrder([
                '>First name</th>', '>Last name</th>',
                '>John</td>', '>Doe</td>',
                '>Jane</td>', '>Doe</td>',
            ], false);
    }

    #[Test]
    public function it_renders_headers_and_rows_from_arrays(): void
    {
        $this->blade('<x-email::table :headers="$headers" :rows="$rows" />', [
            'headers' => ['First name', 'Last name'],
            'rows' => [['John', 'Doe'], ['Jane', 'Doe']],
        ])->assertSeeInOrder([
            '>First name</th>', '>Last name</th>',
            '>John</td>', '>Doe</td>',
            '>Jane</td>', '>Doe</td>',
        ], false);
    }

    #[Test]
    public function it_tells_screen_readers_what_its_headers_describe(): void
    {
        $html = (string) $this->blade('<x-email::table row-index="true" headers="First name, Last name" rows="1:John|Doe, 2:Jane|Doe" />');

        $this->assertSame(3, preg_match_all('/<th\s+scope="col"/', $html));
    }

    #[Test]
    #[DataProvider('directions')]
    public function it_aligns_its_cells_with_the_start_of_a_line(string $lang, string $expected): void
    {
        $html = (string) $this->blade('<x-email::layout :lang="$lang"><x-email::table row-index="true" headers="Name" rows="1:John,2:Jane" /></x-email::layout>', ['lang' => $lang]);

        $this->assertSame(4, substr_count($html, sprintf('align="%s"', $expected)));
    }

    #[Test]
    public function it_renders_its_rows_as_text(): void
    {
        $this->assertSame(
            "First name: John\nLast name: Doe\n\nFirst name: Jane\nLast name: Doe",
            $this->text('<x-email::table headers="first_name, Last name" rows="1:John|Doe, 2:Jane|Doe" />'),
        );
        $this->assertSame("#1\nName: John\n\n#2\nName: Jane", $this->text('<x-email::table headers="Name" rows="John, Jane" row-index="true" />'));
    }

    #[Test]
    #[DataProvider('models')]
    public function it_renders_records_as_text(mixed $model): void
    {
        $this->assertSame(
            "First name: John\nEmail: john@example.com\n\nFirst name: Jane\nEmail: jane@example.com",
            $this->text('<x-email::table :model="$model" />', ['model' => $model]),
        );
    }

    /**
     * Languages and the side their lines start on.
     *
     * @return array<string, array{string, string}>
     */
    public static function directions(): array
    {
        return [
            'left to right' => ['en', 'left'],
            'right to left' => ['ar', 'right'],
        ];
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
