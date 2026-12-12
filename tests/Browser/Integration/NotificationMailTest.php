<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Tests\Browser\Integration;

use Bjnstnkvc\MailComponents\Tests\Browser\TestCase;
use Illuminate\Foundation\Application;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Routing\Router;
use Laravel\Dusk\Browser;
use Override;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class NotificationMailTest extends TestCase
{
    /**
     * Send notifications with the components' template.
     *
     * @param  Application  $app
     */
    #[Override]
    protected function defineEnvironment($app): void
    {
        $app->make('config')->set('mail_components.notifications', true);
    }

    /**
     * Serve the notification as Laravel previews it.
     *
     * @param  Router  $router
     */
    #[Override]
    protected function defineWebRoutes($router): void
    {
        $router->get('/', fn (): string => $this->mail());
    }

    /**
     * Password reset notification with a long address.
     */
    #[Override]
    protected function mail(): string
    {
        return (string) (new MailMessage)
            ->greeting('Hello John Doe')
            ->line('Lorem ipsum dolor sit amet.')
            ->action('Reset Password', 'https://example.com/reset/'.str_repeat('a1b2', 40).'?email=john%40example.com')
            ->line('Consectetur adipiscing elit.')
            ->render();
    }

    #[Test]
    #[DataProvider('widths')]
    public function it_fits_the_screen_and_breaks_the_long_address(int $width, int $expected): void
    {
        $this->browse(function (Browser $browser) use ($width, $expected): void {
            $this->scheme($this->viewport($browser, $width), 'light')->visit('/');

            $this->assertSame([$width, $expected, true], $browser->script(<<<'JS'
                const email = document.querySelector('.wrapper').getBoundingClientRect();

                return [
                    document.documentElement.scrollWidth,
                    email.width,
                    [...document.querySelector('.notification__link').getClientRects()].every((line) => line.right <= email.right),
                ];
                JS)[0]);
        });
    }

    #[Test]
    public function it_styles_the_text_like_markdown_emails(): void
    {
        $this->browse(function (Browser $browser): void {
            $this->scheme($this->viewport($browser, 800), 'light')->visit('/');

            $this->assertSame([
                'button' => [204, 44],
                'heading' => ['32px', '700', '16px', 'center'],
                'link' => ['12px', 'break-all'],
                'text' => ['16px', '400', '16px', 'center'],
            ], $browser->script(<<<'JS'
                const style = (selector) => getComputedStyle(document.querySelector(selector));
                const text = (selector) => {
                    const { fontSize, fontWeight, marginTop, textAlign } = style(selector);

                    return [fontSize, fontWeight, marginTop, textAlign.replace('-webkit-', '')];
                };
                const button = document.querySelector('.content__body td[width]').getBoundingClientRect();

                return {
                    button: [button.width, button.height],
                    heading: text('h1'),
                    link: [style('.notification__link').fontSize, style('.notification__link').wordBreak],
                    text: text('.content__body p'),
                };
                JS)[0]);
        });
    }

    /**
     * @param  'light'|'dark'  $scheme
     * @param  array<string, string>  $expected
     */
    #[Test]
    #[DataProvider('colors')]
    public function it_shows_the_colors_of_the_theme(string $scheme, array $expected): void
    {
        $this->browse(function (Browser $browser) use ($scheme, $expected): void {
            $this->scheme($this->viewport($browser, 800), $scheme)->visit('/');

            $this->assertSame($expected, $browser->script(<<<'JS'
                const style = (selector) => getComputedStyle(document.querySelector(selector));

                return {
                    body: style('body').backgroundColor,
                    button: style('.content__body td[width]').backgroundColor,
                    heading: style('h1').color,
                    label: style('.button').color,
                    link: style('.notification__link').color,
                };
                JS)[0]);
            $this->assertSame([], $this->unreadable($browser));
        });
    }

    /**
     * Screen widths with the width of the email.
     *
     * @return array<string, array{int, int}>
     */
    public static function widths(): array
    {
        return [
            'desktop' => [800, 600],
            'phone' => [375, 375],
            'small phone' => [320, 320],
        ];
    }

    /**
     * Modes with the colors they show.
     *
     * @return array<string, array{'light'|'dark', array<string, string>}>
     */
    public static function colors(): array
    {
        return [
            'light mode' => ['light', [
                'body' => 'rgb(242, 242, 242)',
                'button' => 'rgb(0, 0, 0)',
                'heading' => 'rgb(0, 0, 0)',
                'label' => 'rgb(255, 255, 255)',
                'link' => 'rgb(0, 0, 0)',
            ]],
            'dark mode' => ['dark', [
                'body' => 'rgb(18, 18, 18)',
                'button' => 'rgb(255, 255, 255)',
                'heading' => 'rgb(242, 242, 242)',
                'label' => 'rgb(0, 0, 0)',
                'link' => 'rgb(242, 242, 242)',
            ]],
        ];
    }
}
