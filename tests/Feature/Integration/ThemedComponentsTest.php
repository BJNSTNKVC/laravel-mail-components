<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Tests\Feature\Integration;

use Bjnstnkvc\MailComponents\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class ThemedComponentsTest extends TestCase
{
    #[Test]
    #[DataProvider('backgrounds')]
    public function it_names_a_theme_color_as_a_background(string $blade): void
    {
        config(['mail_components.theme.surface' => '#fafafa']);

        $this->blade($blade)
            ->assertSee('bgcolor="#fafafa"', false)
            ->assertSee('background-color: #fafafa;', false);
    }

    #[Test]
    #[DataProvider('backgrounds')]
    public function it_turns_a_theme_background_dark(string $blade): void
    {
        $this->blade($blade)->assertSee('dark-bg-surface', false);
    }

    #[Test]
    #[DataProvider('backgrounds')]
    public function it_keeps_a_background_of_its_own_in_dark_mode(string $blade): void
    {
        $html = (string) $this->blade(str_replace('surface', '#fef3c7', $blade));

        $this->assertMatchesRegularExpression('/class="[^"]*dark-keep/', $html);
        $this->assertDoesNotMatchRegularExpression('/class="[^"]*dark-bg-fef3c7/', $html);
    }

    #[Test]
    #[DataProvider('backgrounds')]
    public function it_leaves_dark_mode_out_when_turned_off(string $blade): void
    {
        config(['mail_components.dark_mode' => false]);

        $this->blade($blade)
            ->assertDontSee('dark-', false)
            ->assertDontSee('color-scheme', false)
            ->assertDontSee('data-ogs', false)
            ->assertDontSee('class=""', false);
    }

    #[Test]
    public function it_leaves_none_of_the_default_theme_in_a_branded_email(): void
    {
        $defaults = ['#000000', '#ffffff', '#f2f2f2', '#eae9e9', '#dcdbdb', 'BlinkMacSystemFont', '24px;"'];

        config([
            'mail_components.theme.primary' => '#4f46e5',
            'mail_components.theme.primary_text' => '#eef2ff',
            'mail_components.theme.text' => '#1e1b4b',
            'mail_components.theme.background' => '#e0e7ff',
            'mail_components.theme.surface' => '#fafafa',
            'mail_components.theme.muted' => '#c7d2fe',
            'mail_components.theme.border' => '#a5b4fc',
            'mail_components.theme.font' => 'Georgia',
            'mail_components.theme.radius' => 8,
            'mail_components.theme.dark' => [
                'primary' => '#818cf8',
                'primary_text' => '#1e1b4b',
                'text' => '#e0e7ff',
                'background' => '#0f0e24',
                'surface' => '#1a1838',
                'muted' => '#272451',
                'border' => '#3b3780',
            ],
        ]);

        $html = (string) $this->blade(<<<'BLADE'
            <x-email::layout>
                <x-email::header>Lorem ipsum</x-email::header>
                <x-email::hero title="Welcome" subtitle="Lorem ipsum" button="Open" button-url="https://example.com" />
                <x-email::content>Lorem ipsum</x-email::content>
                <x-email::grid>Lorem ipsum</x-email::grid>
                <x-email::table headers="Name" rows="1:John,2:Jane" />
                <x-email::button url="https://example.com" color="primary-t" title="Open" />
                <x-email::subcopy>Lorem ipsum</x-email::subcopy>
                <x-email::footer email="john@example.com" />
            </x-email::layout>
            BLADE);

        foreach ($defaults as $default) {
            $this->assertStringNotContainsString($default, $html);
        }

        foreach (['#4f46e5', '#eef2ff', '#1e1b4b', '#e0e7ff', '#fafafa', '#c7d2fe', '#a5b4fc', '#818cf8', '#0f0e24', '#1a1838', '#272451', '#3b3780', 'Georgia', 'border-radius: 8px;'] as $brand) {
            $this->assertStringContainsString($brand, $html);
        }
    }

    /**
     * Components that accept a background.
     *
     * @return array<string, array{string}>
     */
    public static function backgrounds(): array
    {
        return [
            'content' => ['<x-email::content background="surface" />'],
            'grid' => ['<x-email::grid background="surface" />'],
            'hero' => ['<x-email::hero background="surface" />'],
            'layout' => ['<x-email::layout background="surface" />'],
            'spacer' => ['<x-email::spacer background="surface" />'],
            'subcopy' => ['<x-email::subcopy background="surface" />'],
            'table' => ['<x-email::table background="surface" headers="Name" />'],
            'table header' => ['<x-email::table background="transparent" header-background="surface" headers="Name" />'],
        ];
    }
}
