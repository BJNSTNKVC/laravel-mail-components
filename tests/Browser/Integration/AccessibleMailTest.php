<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Tests\Browser\Integration;

use Bjnstnkvc\MailComponents\Tests\Browser\TestCase;
use Facebook\WebDriver\Chrome\ChromeDevToolsDriver;
use Laravel\Dusk\Browser;
use Override;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class AccessibleMailTest extends TestCase
{
    /**
     * Email with every component and button color.
     */
    #[Override]
    protected function mail(): string
    {
        return <<<'BLADE'
            <x-email::layout title="Welcome" preview="Consectetur" :lang="request('lang')">
                <x-email::header logo="data:image/gif;base64,R0lGODlhAQABAAAAACw=" app-url="https://example.com" />
                <x-email::header app-url="https://example.com" />
                <x-email::hero title="Hello John Doe" subtitle="Lorem ipsum" button="Open" button-url="https://example.com" />
                <x-email::spacer />
                <x-email::content background="surface">
                    @foreach(['primary', ...array_keys(config('mail_components.theme.buttons'))] as $color)
                        <x-email::button url="https://example.com" :title="$color" :color="$color" />
                        <x-email::button url="https://example.com" :title="$color.'-t'" :color="$color.'-t'" />
                    @endforeach
                </x-email::content>
                <x-email::grid columns="2">
                    <x-slot:one><p id="one">Lorem</p></x-slot:one>
                    <x-slot:two><p id="two">Ipsum</p></x-slot:two>
                </x-email::grid>
                <x-email::image src="data:image/gif;base64,R0lGODlhAQABAAAAACw=" alt="Freddie waving" />
                <x-email::image src="data:image/gif;base64,R0lGODlhAQABAAAAACw=" />
                <x-email::table headers="Name" columns="1:John,2:Jane" />
                <x-email::subcopy>Dolor sit amet <a href="https://example.com/verify">https://example.com/verify</a></x-email::subcopy>
                <x-email::footer email="john@example.com" city="Rome" country="Italy" phone="+1 555 0100" />
            </x-email::layout>
            BLADE;
    }

    #[Test]
    public function it_reads_naturally_in_a_screen_reader(): void
    {
        $this->browse(function (Browser $browser): void {
            $this->scheme($this->viewport($browser, 800), 'light')->visit('/');

            $spoken = $this->spoken($browser);

            $this->assertSame(['Welcome'], $spoken['article']);
            $this->assertSame(['Hello John Doe'], $spoken['heading']);
            $this->assertEqualsCanonicalizing(['Laravel logo', 'Freddie waving'], $spoken['image']);
            $this->assertSame(['Name'], $spoken['columnheader']);
            $this->assertCount(1, $spoken['table']);
            $this->assertCount(3, $spoken['row']);
            $this->assertEqualsCanonicalizing(['John', 'Jane'], $spoken['cell']);
            $this->assertContains('Laravel logo', $spoken['link']);
            $this->assertContains('Laravel', $spoken['link']);
            $this->assertContains('john@example.com', $spoken['link']);
            $this->assertContains('Rome, Italy', $spoken['link']);
            $this->assertContains('+1 555 0100', $spoken['link']);
            $this->assertContains('https://example.com/verify', $spoken['link']);
            $this->assertContains('Dolor sit amet', array_map(trim(...), $spoken['StaticText']));
            $this->assertNotContains('', $spoken['link']);
            $this->assertNotContains('•', array_map(trim(...), $spoken['StaticText']));
            $this->assertNotContains("\u{A0}", $spoken['StaticText']);
            $this->assertStringNotContainsString('Consectetur', implode(' ', $spoken['StaticText']));
        });
    }

    /**
     * @param  'light'|'dark'  $scheme
     */
    #[Test]
    #[DataProvider('schemes')]
    public function it_keeps_all_text_readable(string $scheme): void
    {
        $this->browse(function (Browser $browser) use ($scheme): void {
            $this->scheme($this->viewport($browser, 800), $scheme)->visit('/');

            $this->assertSame([], $this->unreadable($browser));
        });
    }

    /**
     * @param  list<string>  $expected
     */
    #[Test]
    #[DataProvider('languages')]
    public function it_lays_out_in_the_direction_of_its_language(string $lang, array $expected): void
    {
        $this->browse(function (Browser $browser) use ($lang, $expected): void {
            $this->scheme($this->viewport($browser, 800), 'light')->visit('/?lang='.$lang);

            $this->assertSame($expected, $browser->script(<<<'JS'
                const left = (selector) => document.querySelector(selector).getBoundingClientRect().left;

                return [
                    left('#one') < left('#two') ? 'first column on the left' : 'first column on the right',
                    getComputedStyle(document.querySelector('thead + tbody td')).textAlign.replace('-webkit-', ''),
                ];
                JS)[0]);
        });
    }

    /**
     * Modes an email is read in.
     *
     * @return array<string, array{'light'|'dark'}>
     */
    public static function schemes(): array
    {
        return [
            'light mode' => ['light'],
            'dark mode' => ['dark'],
        ];
    }

    /**
     * Languages with the side of columns and cells.
     *
     * @return array<string, array{string, list<string>}>
     */
    public static function languages(): array
    {
        return [
            'left to right' => ['es', ['first column on the left', 'left']],
            'right to left' => ['ar', ['first column on the right', 'right']],
        ];
    }

    /**
     * Names Chrome gives screen readers, by role.
     *
     * @return array<string, list<string>>
     */
    private function spoken(Browser $browser): array
    {
        $chrome = new ChromeDevToolsDriver($browser->driver);

        $chrome->execute('Accessibility.enable');

        /** @var array{nodes: list<array{ignored: bool, role?: array{value: string}, name?: array{value: string}}>} $tree */
        $tree = $chrome->execute('Accessibility.getFullAXTree');

        $chrome->execute('Accessibility.disable');

        $spoken = [];

        foreach ($tree['nodes'] as $node) {
            if (! $node['ignored']) {
                $spoken[$node['role']['value'] ?? ''][] = $node['name']['value'] ?? '';
            }
        }

        return $spoken;
    }
}
