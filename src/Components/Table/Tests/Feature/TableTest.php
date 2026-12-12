<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Components\Table\Tests\Feature;

use Bjnstnkvc\MailComponents\Tests\Concerns\ChecksEmailClientRules;
use Bjnstnkvc\MailComponents\Tests\Concerns\SendsEmails;
use Bjnstnkvc\MailComponents\Tests\TestCase;
use Illuminate\Support\Collection;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class TableTest extends TestCase
{
    use ChecksEmailClientRules;
    use SendsEmails;

    #[Test]
    public function it_renders_a_table(): void
    {
        $html = (string) $this->blade('<x-email::table headers="Name" rows="1:John" />');

        $this->assertMatchesRegularExpression('/^\s*<table\s+class="table" style="width: 100%; table-layout: fixed;"\s+role="presentation"\s+width="100%"\s+cellpadding="0"\s+cellspacing="0"\s+border="0"\s*>/', $html);
        $this->assertMatchesRegularExpression('/<td\s+class="table__body"\s+align="center"\s+valign="top"\s+style="padding: 8px;"\s*>\s*<div style="overflow-x: auto;">\s*<table\s+class="table__data dark-bg-surface"\s+align="center"\s+cellpadding="0"\s+cellspacing="0"\s+border="0"\s+bgcolor="#ffffff"\s+style="background-color: #ffffff;"\s*>/', $html);
        $this->assertMatchesRegularExpression('/<th\s+scope="col"\s+class="dark-bg-muted dark-text-text dark-border-border"\s+align="center"\s+bgcolor="#eae9e9"\s+style="padding: 8px 16px; font-family: [^"]+, sans-serif; font-size: 14px; line-height: 20px; white-space: nowrap; background-color: #eae9e9; color: #000000; border-bottom: 2px solid #dcdbdb;"\s*>Name<\/th>/', $html);
        $this->assertMatchesRegularExpression('/<td\s+class="dark-text-text dark-border-border"\s+align="left"\s+style="padding: 8px 16px; font-family: [^"]+, sans-serif; font-size: 14px; line-height: 20px; white-space: nowrap; color: #000000; border-bottom: 1px solid #dcdbdb;"\s*>John<\/td>/', $html);
        $this->assertSame(2, substr_count($html, 'height="16"'));
        $this->assertFollowsEmailClientRules($html);
    }

    #[Test]
    public function it_renders_nothing_without_headers_or_rows(): void
    {
        $this->assertSame('', trim((string) $this->blade('<x-email::table />')));
        $this->assertSame('', trim((string) $this->blade('<x-email::table headers=" , " rows="" :model="[]" />')));
    }

    #[Test]
    public function it_gives_its_attributes_to_the_table(): void
    {
        $html = (string) $this->blade('<x-email::table id="orders" class="custom" style="font-size: 18px;" headers="Name" />');

        $this->assertMatchesRegularExpression('/^\s*<table\s+class="table custom" style="width: 100%; table-layout: fixed; font-size: 18px;" id="orders"/', $html);
        $this->assertSame(1, substr_count($html, 'id="orders"'));
        $this->assertFollowsEmailClientRules($html);
    }

    #[Test]
    public function it_takes_its_colors_from_the_config(): void
    {
        config(['mail_components.table' => [
            'background' => 'background',
            'header_background' => 'surface',
            'border_color' => 'primary',
        ]]);

        $this->blade('<x-email::table headers="Name" rows="1:John" />')
            ->assertSee('class="table__data dark-bg-background"', false)
            ->assertSee('style="background-color: #f2f2f2;"', false)
            ->assertSee('background-color: #ffffff; color: #000000; border-bottom: 2px solid #000000;', false)
            ->assertSee('border-bottom: 1px solid #000000;', false);
    }

    #[Test]
    public function it_renders_a_custom_background(): void
    {
        $html = (string) $this->blade('<x-email::table background="rgb(254, 243, 199)" headers="Name" rows="1:John" />');

        $this->assertStringContainsString('class="table__data dark-keep"', $html);
        $this->assertStringContainsString('bgcolor="#fef3c7"', $html);
        $this->assertStringContainsString('style="background-color: rgb(254, 243, 199);"', $html);
        $this->assertFollowsEmailClientRules($html);
    }

    #[Test]
    public function it_renders_a_transparent_background(): void
    {
        $html = (string) $this->blade('<x-email::table background="transparent" header-background="transparent" headers="Name" rows="1:John" />');

        $this->assertStringContainsString('class="table__data"', $html);
        $this->assertStringContainsString('style="background-color: transparent;"', $html);
        $this->assertStringNotContainsString('bgcolor', $html);
        $this->assertStringNotContainsString('color: #', $html);
        $this->assertStringNotContainsString('dark-text', $html);
        $this->assertFollowsEmailClientRules($html);
    }

    #[Test]
    #[DataProvider('colors')]
    public function it_gives_its_text_a_readable_color(string $background, string $expected, string $dark): void
    {
        $this->blade('<x-email::table :background="$background" header-background="transparent" headers="Name" rows="1:John" />', ['background' => $background])
            ->assertSee(sprintf('class="%s"', trim("$dark dark-border-border")), false)
            ->assertSee(sprintf('background-color: transparent; color: %s;', $expected), false)
            ->assertSee(sprintf('white-space: nowrap; color: %s;', $expected), false);
    }

    #[Test]
    public function it_turns_dark_with_the_theme(): void
    {
        $this->blade('<x-email::layout><x-email::table background="primary" headers="Name" rows="1:John" /></x-email::layout>')
            ->assertSee('class="table__data dark-bg-primary"', false)
            ->assertSee('class="dark-text-primary-text dark-border-border"', false)
            ->assertSee('.dark-bg-primary { background-color: #ffffff !important; color: #000000 !important;', false)
            ->assertSee('.dark-bg-muted {', false)
            ->assertSee('.dark-text-primary-text { color: #000000 !important; }', false)
            ->assertSee('.dark-text-text {', false)
            ->assertSee('.dark-border-border {', false);
    }

    #[Test]
    public function it_has_no_dark_classes_with_dark_mode_off(): void
    {
        config(['mail_components.dark_mode' => false]);

        $html = (string) $this->blade('<x-email::table row-index="true" headers="Name" rows="1:John" />');

        $this->assertStringContainsString('class="table__data"', $html);
        $this->assertStringNotContainsString('dark-', $html);
    }

    #[Test]
    public function it_renders_a_custom_header_background(): void
    {
        $html = (string) $this->blade('<x-email::table header-background="#1e3a8a" headers="Name" rows="1:John" />');

        $this->assertMatchesRegularExpression('/<tr\s+class="dark-keep"\s*>\s*<th\s+scope="col"\s+class="dark-border-border"\s+align="center"\s+bgcolor="#1e3a8a"\s+style="[^"]*background-color: #1e3a8a; color: #ffffff;/', $html);
        $this->assertStringContainsString('white-space: nowrap; color: #000000;', $html);
        $this->assertFollowsEmailClientRules($html);
    }

    #[Test]
    public function it_renders_a_custom_border_color(): void
    {
        $this->blade('<x-email::table border-color="#cccccc" headers="Name" rows="1:John,2:Jane" />')
            ->assertSee('border-bottom: 2px solid #cccccc;', false)
            ->assertSee('border-bottom: 1px solid #cccccc;', false)
            ->assertDontSee('dark-border', false);
    }

    #[Test]
    public function it_numbers_the_rows(): void
    {
        $this->blade('<x-email::table row-index="true" headers="Name" rows="1:John,2:Jane" />')
            ->assertSeeInOrder(['>#</th>', '>Name</th>', '>1</td>', '>John</td>', '>2</td>', '>Jane</td>'], false);
    }

    #[Test]
    public function it_leaves_the_numbers_out_when_turned_off(): void
    {
        config(['mail_components.table.row_index' => true]);

        $this->blade('<x-email::table headers="Name" rows="1:John" />')->assertSee('>#</th>', false);
        $this->blade('<x-email::table :row-index="false" headers="Name" rows="1:John" />')->assertDontSee('>#</th>', false);
        $this->blade('<x-email::table row-index="false" headers="Name" rows="1:John" />')->assertDontSee('>#</th>', false);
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
    public function it_escapes_the_values_of_a_model(): void
    {
        $this->blade('<x-email::table :model="$model" />', ['model' => [['note' => '<b>Lorem</b> &amp; ipsum']]])
            ->assertSee('>&lt;b&gt;Lorem&lt;/b&gt; &amp;amp; ipsum</td>', false)
            ->assertDontSee('<b>', false);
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
    public function it_keeps_colons_in_its_values(): void
    {
        $this->blade('<x-email::table headers="Time, Link" rows="1:10:30|https://example.com" />')
            ->assertSeeInOrder(['>10:30</td>', '>https://example.com</td>'], false);
    }

    #[Test]
    public function it_fills_short_rows_with_empty_cells(): void
    {
        $html = (string) $this->blade('<x-email::table headers="First name, Last name" rows="1:John, 2:Jane|Doe" />');

        $this->assertSame(4, substr_count((string) strstr($html, '<tbody>'), 'border-bottom: 1px solid'));
        $this->assertMatchesRegularExpression('/>John<\/td>\s*<td[^>]*><\/td>/', $html);
    }

    #[Test]
    public function it_renders_rows_without_headers(): void
    {
        $html = (string) $this->blade('<x-email::table row-index="true" rows="1:John|Doe" />');

        $this->assertStringNotContainsString('<thead>', $html);
        $this->assertStringNotContainsString('<th', $html);
        $this->assertStringContainsString('>Doe</td>', $html);
        $this->assertFollowsEmailClientRules($html);
    }

    #[Test]
    public function it_renders_headers_without_rows(): void
    {
        $html = (string) $this->blade('<x-email::table headers="Name" />');

        $this->assertStringContainsString('>Name</th>', $html);
        $this->assertMatchesRegularExpression('/<tbody>\s*<\/tbody>/', $html);
    }

    #[Test]
    public function it_escapes_its_text_once(): void
    {
        $this->blade('<x-email::table headers="Lorem & ipsum" rows="1:Dolor & sit" />')
            ->assertSee('>Lorem &amp; ipsum</th>', false)
            ->assertSee('>Dolor &amp; sit</td>', false);

        $this->blade('<x-email::table headers="{{ $header }}" rows="1:{{ $value }}" />', ['header' => '"Lorem" & <b>ipsum</b>', 'value' => '<i>Dolor</i>'])
            ->assertSee('>&quot;Lorem&quot; &amp; &lt;b&gt;ipsum&lt;/b&gt;</th>', false)
            ->assertSee('>&lt;i&gt;Dolor&lt;/i&gt;</td>', false)
            ->assertDontSee('&amp;amp;', false)
            ->assertDontSee('<b>', false);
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
    public function it_uses_the_font_of_the_layout(): void
    {
        $this->blade('<x-email::layout font-family="Georgia"><x-email::table headers="Name" rows="1:John" /></x-email::layout>')
            ->assertSee('padding: 8px 16px; font-family: Georgia, sans-serif;', false);
    }

    #[Test]
    #[DataProvider('plainTexts')]
    public function it_renders_its_rows_as_text(string $blade, string $expected): void
    {
        $this->assertSame($expected, $this->text($blade));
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
     * Backgrounds with their text color and its dark class.
     *
     * @return array<string, array{string, string, string}>
     */
    public static function colors(): array
    {
        return [
            'theme color with a text color' => ['primary', '#ffffff', 'dark-text-primary-text'],
            'theme color' => ['surface', '#000000', 'dark-text-text'],
            'light color of its own' => ['#fef3c7', '#000000', ''],
            'dark color of its own' => ['#1e3a8a', '#ffffff', ''],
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
     * Tables with the text their reader gets.
     *
     * @return array<string, array{string, string}>
     */
    public static function plainTexts(): array
    {
        return [
            'rows' => [
                '<x-email::table headers="first_name, Last name" rows="1:John|Doe, 2:Jane|Doe" />',
                "First name: John\nLast name: Doe\n\nFirst name: Jane\nLast name: Doe",
            ],
            'numbered rows' => ['<x-email::table headers="Name" rows="John, Jane" row-index="true" />', "#1\nName: John\n\n#2\nName: Jane"],
            'empty cells' => ['<x-email::table headers="First name, Last name, Email" rows="1:John||john@example.com" />', "First name: John\nEmail: john@example.com"],
            'rows without headers' => ['<x-email::table rows="1:John|Doe, 2:Jane" />', "John\nDoe\n\nJane"],
            'escaped text' => ['<x-email::table headers="Lorem & ipsum" rows="1:Dolor &amp; &lt;b&gt;sit&lt;/b&gt;" />', 'Lorem & ipsum: Dolor & <b>sit</b>'],
            'nothing' => ['<p>Lorem</p><x-email::table headers="Name" /><p>Ipsum</p>', "Lorem\n\nIpsum"],
        ];
    }
}
