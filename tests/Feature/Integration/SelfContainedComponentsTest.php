<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Tests\Feature\Integration;

use Bjnstnkvc\MailComponents\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class SelfContainedComponentsTest extends TestCase
{
    #[Test]
    #[DataProvider('components')]
    public function it_renders_a_component_as_its_own_table(string $blade): void
    {
        $html = trim((string) $this->blade($blade));

        $this->assertStringStartsWith('<table', $html);
        $this->assertStringEndsWith('</table>', $html);
        $this->assertStringContainsString('role="presentation"', (string) strstr($html, '>', true));
        $this->assertSame(substr_count($html, '<table'), substr_count($html, '</table>'));
    }

    #[Test]
    #[DataProvider('components')]
    public function it_styles_a_component_without_a_stylesheet(string $blade): void
    {
        $this->blade($blade)
            ->assertSee('style="', false)
            ->assertDontSee('<style', false)
            ->assertDontSee('rgba(', false);
    }

    /**
     * Components used inside the Layout.
     *
     * @return array<string, array{string}>
     */
    public static function components(): array
    {
        return [
            'button' => ['<x-email::button url="https://example.com" title="Open" />'],
            'content' => ['<x-email::content>Lorem ipsum</x-email::content>'],
            'footer' => ['<x-email::footer email="john@example.com" city="Rome" phone="+1 555 0100">Lorem ipsum</x-email::footer>'],
            'grid' => ['<x-email::grid>Lorem ipsum</x-email::grid>'],
            'header' => ['<x-email::header>Lorem ipsum</x-email::header>'],
            'hero' => ['<x-email::hero title="Welcome" subtitle="Lorem ipsum" button="Open" button-url="https://example.com" />'],
            'image' => ['<x-email::image src="https://example.com/image.png" alt="Lorem ipsum" />'],
            'new line' => ['<x-email::new-line />'],
            'subcopy' => ['<x-email::subcopy>Lorem ipsum</x-email::subcopy>'],
            'table' => ['<x-email::table headers="First name, Last name" columns="1:John|Doe, 2:Jane|Doe" />'],
        ];
    }
}
