<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Components\Grid\Tests\Feature;

use Bjnstnkvc\MailComponents\Tests\Concerns\ChecksEmailClientRules;
use Bjnstnkvc\MailComponents\Tests\Concerns\SendsEmails;
use Bjnstnkvc\MailComponents\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class GridTest extends TestCase
{
    use ChecksEmailClientRules;
    use SendsEmails;

    #[Test]
    public function it_renders_a_grid(): void
    {
        $html = (string) $this->blade('<x-email::grid><p>Lorem ipsum</p></x-email::grid>');

        $this->assertMatchesRegularExpression('/^\s*<table\s+class="grid grid-col-1" style="width: 100%; table-layout: fixed; background-color: transparent; font-size: 16px;"\s+role="presentation"/', $html);
        $this->assertMatchesRegularExpression('/<td\s+class="grid__space"\s+colspan="1"\s*>\s*<table.*height="16"/s', $html);
        $this->assertMatchesRegularExpression('/<td\s+class="grid__column" style="width: 100%; padding: 0 8px; font-family: [^"]+, sans-serif; line-height: 1.6; word-break: break-word;"\s+width="100%"\s+align="center"\s+valign="top"\s*>\s*<p>Lorem ipsum<\/p>\s*<\/td>/', $html);
        $this->assertSame(1, substr_count($html, 'class="grid__column"'));
        $this->assertStringNotContainsString('bgcolor', $html);
        $this->assertFollowsEmailClientRules($html);
    }

    #[Test]
    public function it_escapes_text_but_not_its_slot(): void
    {
        $this->blade('<x-email::grid>{{ $name }} <strong>Doe</strong></x-email::grid>', ['name' => '<b>John</b>'])
            ->assertSee('&lt;b&gt;John&lt;/b&gt; <strong>Doe</strong>', false);
    }

    #[Test]
    public function it_gives_its_attributes_to_the_table(): void
    {
        $html = (string) $this->blade('<x-email::grid id="features" class="custom" style="font-size: 14px;">Lorem ipsum</x-email::grid>');

        $this->assertMatchesRegularExpression('/<table\s+class="grid grid-col-1 custom" style="[^"]*font-size: 16px; font-size: 14px;" id="features"/', $html);
        $this->assertSame(1, substr_count($html, 'id="features"'));
        $this->assertFollowsEmailClientRules($html);
    }

    #[Test]
    public function it_takes_its_background_from_the_config(): void
    {
        config(['mail_components.grid.background' => 'surface']);

        $this->blade('<x-email::grid />')
            ->assertSee('bgcolor="#ffffff"', false)
            ->assertSee('background-color: #ffffff;', false);
    }

    #[Test]
    public function it_renders_a_custom_background(): void
    {
        $this->blade('<x-email::grid background="rgb(254, 243, 199)" />')
            ->assertSee('class="grid grid-col-1 dark-keep"', false)
            ->assertSee('bgcolor="#fef3c7"', false)
            ->assertSee('background-color: rgb(254, 243, 199);', false)
            ->assertDontSee('url(', false)
            ->assertDontSee('background=', false);
    }

    #[Test]
    public function it_turns_dark_with_the_theme(): void
    {
        $this->blade('<x-email::layout><x-email::grid background="surface" /></x-email::layout>')
            ->assertSee('class="grid grid-col-1 dark-bg-surface"', false)
            ->assertSee('.dark-bg-surface { background-color: #1e1e1e !important; color: #f2f2f2 !important;', false);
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

        $this->assertStringContainsString("class=\"grid grid-col-$columns\"", $html);
        $this->assertSame(2, substr_count($html, "colspan=\"$columns\""));
        $this->assertSame($columns, substr_count($html, sprintf('style="width: %s; padding: 0 8px;', $width)));
        $this->assertSame($columns, preg_match_all(sprintf('/width="%s"\s+align="center"/', $width), $html));
        $this->assertFollowsEmailClientRules($html);
    }

    #[Test]
    public function it_refuses_more_than_four_columns(): void
    {
        $this->expectExceptionMessage('The Grid component takes 1 to 4 columns, [5] given.');

        $this->blade('<x-email::grid columns="5" />');
    }

    #[Test]
    #[DataProvider('spacings')]
    public function it_adds_spacing_around_the_columns(string $spacing, int $spacers, bool $top): void
    {
        $html = (string) $this->blade('<x-email::grid :spacing="$spacing">Lorem ipsum</x-email::grid>', ['spacing' => $spacing]);

        $this->assertSame($spacers, substr_count($html, 'class="grid__space"'));
        $this->assertSame($spacers, substr_count($html, 'line-height: 16px;'));
        $this->assertSame($top, str_contains((string) strstr($html, 'grid__column', true), 'grid__space'));
    }

    #[Test]
    public function it_takes_its_spacing_from_the_config(): void
    {
        config(['mail_components.grid.spacing' => 'none']);

        $this->blade('<x-email::grid />')->assertDontSee('grid__space', false);
        $this->blade('<x-email::grid spacing="top" />')->assertSee('grid__space', false);
    }

    #[Test]
    public function it_takes_the_space_from_the_spacer(): void
    {
        config(['mail_components.spacer.height' => 24]);

        $this->assertSame(2, substr_count((string) $this->blade('<x-email::grid>Lorem ipsum</x-email::grid>'), 'height="24"'));
    }

    #[Test]
    public function it_renders_columns_given_as_attributes(): void
    {
        $html = (string) $this->blade('<x-email::grid columns="2" one="Lorem ipsum" two="Dolor sit amet" />');

        $this->assertMatchesRegularExpression('/class="grid__column"[^>]*>\s*Lorem ipsum\s*<\/td>\s*<td\s+class="grid__column"[^>]*>\s*Dolor sit amet\s*<\/td>/', $html);
        $this->assertFollowsEmailClientRules($html);
    }

    #[Test]
    public function it_escapes_columns_given_as_attributes_once(): void
    {
        $this->blade('<x-email::grid columns="2" one="Lorem & ipsum" two="{{ $text }}" />', ['text' => '"Dolor" & <b>sit</b>'])
            ->assertSee('Lorem &amp; ipsum', false)
            ->assertSee('&quot;Dolor&quot; &amp; &lt;b&gt;sit&lt;/b&gt;', false);
    }

    #[Test]
    public function it_prefers_the_first_column_over_the_slot(): void
    {
        $this->blade('<x-email::grid one="Lorem">Ipsum</x-email::grid>')
            ->assertSee('Lorem')
            ->assertDontSee('Ipsum');

        $this->blade('<x-email::grid><x-slot:one>Lorem</x-slot:one> Ipsum</x-email::grid>')
            ->assertSee('Lorem')
            ->assertDontSee('Ipsum');
    }

    #[Test]
    public function it_gives_the_attributes_of_a_slot_to_its_column(): void
    {
        $html = (string) $this->blade(<<<'BLADE'
            <x-email::grid columns="2">
                <x-slot:one id="first" class="custom" style="text-align: left;" align="left">Lorem</x-slot:one>
                <x-slot:two>Ipsum</x-slot:two>
            </x-email::grid>
            BLADE);

        $this->assertMatchesRegularExpression('/<td\s+class="grid__column custom" style="[^"]*word-break: break-word; text-align: left;" width="50%" align="left" valign="top" id="first"\s*>/', $html);
        $this->assertFollowsEmailClientRules($html);
    }

    #[Test]
    public function it_leaves_columns_without_content_empty(): void
    {
        $html = (string) $this->blade('<x-email::grid columns="3" one="Lorem" two="Ipsum" />');

        $this->assertSame(3, substr_count($html, 'class="grid__column"'));
        $this->assertMatchesRegularExpression('/valign="top"\s*>\s*<\/td>\s*<\/tr>/', $html);
        $this->assertFollowsEmailClientRules($html);
    }

    #[Test]
    public function it_uses_the_font_of_the_layout(): void
    {
        $this->blade('<x-email::layout font-family="Georgia"><x-email::grid>Lorem ipsum</x-email::grid></x-email::layout>')
            ->assertSee('padding: 0 8px; font-family: Georgia, sans-serif;', false);
    }

    #[Test]
    public function it_stacks_its_columns_on_phones(): void
    {
        $this->blade('<x-email::layout><x-email::grid columns="2" one="Lorem" two="Ipsum" /></x-email::layout>')
            ->assertSeeInOrder(['@media all and (max-width: 575px)', '.grid__column, .grid__space {', 'display: block !important;', 'width: 100% !important;', '.grid__column + .grid__column {', 'padding-top: 16px !important;'], false)
            ->assertSeeInOrder(['@media all and (min-width: 414px) and (max-width: 575px)', '.grid-col-4 .grid__column {', 'width: 49% !important;'], false);
    }

    #[Test]
    #[DataProvider('texts')]
    public function it_renders_its_columns_as_text(string $blade, string $expected): void
    {
        $this->assertSame($expected, $this->text($blade));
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
     * Spacing options with their spacers and whether one is on top.
     *
     * @return array<string, array{string, int, bool}>
     */
    public static function spacings(): array
    {
        return [
            'top' => ['top', 1, true],
            'bottom' => ['bottom', 1, false],
            'both' => ['top, bottom', 2, true],
            'none' => ['none', 0, false],
        ];
    }

    /**
     * Grids with the text their reader gets.
     *
     * @return array<string, array{string, string}>
     */
    public static function texts(): array
    {
        return [
            'the slot' => ['<p>Lorem</p><x-email::grid>Ipsum</x-email::grid><p>Dolor</p>', "Lorem\n\nIpsum\n\nDolor"],
            'columns below each other' => [
                '<x-email::grid columns="2"><x-slot:one><h2>Lorem</h2><p>Ipsum</p></x-slot:one><x-slot:two>Dolor</x-slot:two><x-slot:three>Sit</x-slot:three></x-email::grid>',
                "Lorem\n\nIpsum\n\nDolor",
            ],
            'columns given as attributes' => ['<x-email::grid columns="2" one="Lorem & ipsum" two="Dolor" />', "Lorem & ipsum\n\nDolor"],
            'an empty column' => ['<x-email::grid columns="3" one="Lorem" three="Dolor" />', "Lorem\n\nDolor"],
            'nothing' => ['<p>Lorem</p><x-email::grid /><p>Ipsum</p>', "Lorem\n\nIpsum"],
        ];
    }
}
