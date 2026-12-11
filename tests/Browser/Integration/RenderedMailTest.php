<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Tests\Browser\Integration;

use Bjnstnkvc\MailComponents\Tests\Browser\TestCase;
use Laravel\Dusk\Browser;
use Override;
use PHPUnit\Framework\Attributes\Test;

class RenderedMailTest extends TestCase
{
    /**
     * Email with two columns that stack on phones.
     */
    #[Override]
    protected function mail(): string
    {
        return <<<'BLADE'
            <x-email::layout
                title="Welcome"
                background="#ffffff"
            >
                <x-email::grid columns="2">
                    <x-slot:one id="one">Hello John Doe</x-slot:one>
                    <x-slot:two id="two">Lorem ipsum</x-slot:two>
                </x-email::grid>
            </x-email::layout>
            BLADE;
    }

    #[Test]
    public function it_shows_columns_side_by_side_on_desktop(): void
    {
        $this->browse(function (Browser $browser): void {
            $this->viewport($browser, 800)
                ->visit('/')
                ->assertTitle('Welcome')
                ->assertSeeIn('#one', 'Hello John Doe');

            $this->assertSame($this->top($browser, '#one'), $this->top($browser, '#two'));
        });
    }

    #[Test]
    public function it_stacks_columns_on_a_phone(): void
    {
        $this->browse(function (Browser $browser): void {
            $this->viewport($browser, 375)
                ->visit('/')
                ->assertSeeIn('#two', 'Lorem ipsum');

            $this->assertGreaterThan($this->top($browser, '#one'), $this->top($browser, '#two'));
        });
    }

    /**
     * Distance of an element from the top of the page.
     */
    private function top(Browser $browser, string $selector): float
    {
        $top = $browser->script(sprintf(
            'return document.querySelector(%s).getBoundingClientRect().top;',
            json_encode($selector),
        ))[0];

        $this->assertIsNumeric($top);

        return (float) $top;
    }
}
