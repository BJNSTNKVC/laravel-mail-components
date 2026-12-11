<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Tests\Browser\Integration;

use Bjnstnkvc\MailComponents\Tests\Browser\TestCase;
use Illuminate\Foundation\Application;
use Laravel\Dusk\Browser;
use Override;
use PHPUnit\Framework\Attributes\Test;

class ThemedMailTest extends TestCase
{
    /**
     * Give the emails a brand of their own.
     *
     * @param  Application  $app
     */
    #[Override]
    protected function defineEnvironment($app): void
    {
        $app->make('config')->set('mail_components.theme', [
            'primary' => '#4f46e5',
            'text' => '#1e1b4b',
            'background' => '#e0e7ff',
            'font' => 'Georgia',
            'radius' => 8,
        ]);
    }

    /**
     * Email with a branded and a custom button.
     */
    #[Override]
    protected function mail(): string
    {
        return <<<'BLADE'
            <x-email::layout title="Welcome">
                <x-email::content
                    id="content"
                    background="surface"
                >
                    <p id="text">Hello John Doe</p>
                    <x-email::button id="branded" url="https://example.com" title="Open" />
                    <x-email::button id="custom" url="https://example.com" title="Open" color="#be185d" radius="0" />
                </x-email::content>
            </x-email::layout>
            BLADE;
    }

    #[Test]
    public function it_shows_the_brand_in_the_whole_email(): void
    {
        $this->browse(function (Browser $browser): void {
            $this->viewport($browser, 800)->visit('/');

            $this->assertSame([
                'body' => 'rgb(224, 231, 255)',
                'branded' => ['rgb(79, 70, 229)', '8px', 'rgb(255, 255, 255)'],
                'content' => 'rgb(255, 255, 255)',
                'custom' => ['rgb(190, 24, 93)', '0px', 'rgb(255, 255, 255)'],
                'font' => 'Georgia, sans-serif',
                'text' => 'rgb(30, 27, 75)',
            ], $browser->script(<<<'JS'
                const style = (selector) => getComputedStyle(document.querySelector(selector));
                const button = (selector) => {
                    const cell = getComputedStyle(document.querySelector(selector).closest('td'));

                    return [cell.backgroundColor, cell.borderTopLeftRadius, style(selector).color];
                };

                return {
                    body: style('body').backgroundColor,
                    content: style('#content').backgroundColor,
                    text: style('#text').color,
                    font: style('#text').fontFamily,
                    branded: button('#branded'),
                    custom: button('#custom'),
                };
                JS)[0]);
        });
    }
}
