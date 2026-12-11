<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Tests\Feature\Integration;

use Bjnstnkvc\MailComponents\Tests\Concerns\CompilesViewsApart;
use Bjnstnkvc\MailComponents\Tests\TestCase;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Auth\User;
use Illuminate\Mail\Markdown;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Routing\Router;
use Orchestra\Testbench\Attributes\WithConfig;
use Override;
use PHPUnit\Framework\Attributes\Test;

class LaravelMailTest extends TestCase
{
    use CompilesViewsApart;

    /**
     * Routes the notifications link to.
     *
     * @param  Router  $router
     */
    #[Override]
    protected function defineRoutes($router): void
    {
        $router->get('/reset-password/{token}', fn (): string => '')->name('password.reset');
        $router->get('/verify-email/{id}/{hash}', fn (): string => '')->name('verification.verify');
    }

    #[Test]
    public function it_leaves_the_password_reset_email_to_laravel(): void
    {
        $this->assertRenderedByLaravel($this->passwordReset(), 'Reset Password');
    }

    #[Test]
    public function it_leaves_the_email_verification_email_to_laravel(): void
    {
        $message = (new VerifyEmail)->toMail($this->user());

        $this->assertInstanceOf(MailMessage::class, $message);
        $this->assertRenderedByLaravel($message, 'Verify Email Address');
    }

    #[Test]
    #[WithConfig('mail_components.prefix', 'acme', defer: false)]
    public function it_leaves_laravel_emails_alone_with_a_custom_prefix(): void
    {
        $this->assertRenderedByLaravel($this->passwordReset(), 'Reset Password');
    }

    #[Test]
    #[WithConfig('mail_components.prefix', 'mail', defer: false)]
    public function it_leaves_laravel_emails_alone_with_the_prefix_from_version_one(): void
    {
        $this->assertRenderedByLaravel($this->passwordReset(), 'Reset Password');
    }

    #[Test]
    public function it_leaves_the_plain_text_version_to_laravel(): void
    {
        $text = (string) $this->app?->make(Markdown::class)->renderText('notifications::email', $this->passwordReset()->data());

        $this->assertStringContainsString('Reset Password: http://localhost/reset-password/token', $text);
        $this->assertStringNotContainsString('<table', $text);
    }

    #[Test]
    #[WithConfig('mail.markdown.theme', 'mail-components')]
    #[WithConfig('mail.markdown.paths', [__DIR__.'/../../../src/resources/views/vendor/mail'])]
    public function it_gives_laravel_buttons_a_background_in_the_package_theme(): void
    {
        $this->assertMatchesRegularExpression(
            '/class="button button-primary"[^>]*background-color: rgba\(0, 0, 0, 1\)/',
            (string) $this->passwordReset()->render(),
        );
    }

    /**
     * Assert the email uses Laravel's layout and button.
     */
    private function assertRenderedByLaravel(MailMessage $message, string $action): void
    {
        $html = (string) $message->render();

        $this->assertStringContainsString('class="inner-body"', $html);
        $this->assertMatchesRegularExpression('/class="button button-primary"[^>]*background-color: #[^>]*>'.$action.'</', $html);
        $this->assertStringNotContainsString('btn-', $html);
    }

    /**
     * Laravel's password reset email.
     */
    private function passwordReset(): MailMessage
    {
        $message = (new ResetPassword('token'))->toMail($this->user());

        $this->assertInstanceOf(MailMessage::class, $message);

        return $message;
    }

    /**
     * User the notifications are sent to.
     */
    private function user(): User
    {
        return (new User)->forceFill(['id' => 1, 'email' => 'john@example.com']);
    }
}
