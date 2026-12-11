<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Tests\Concerns;

use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\View;
use Symfony\Component\Mime\Email;

trait SendsEmails
{
    /**
     * Send an email and return what its reader gets.
     */
    private function deliver(Mailable $mailable): Email
    {
        View::addNamespace('fixtures', __DIR__.'/../Fixtures/views');

        $email = Mail::mailer('array')->to('john@example.com')->send($mailable)?->getOriginalMessage();

        $this->assertInstanceOf(Email::class, $email);

        return $email;
    }

    /**
     * Email rendered from one of the test views.
     *
     * @param  array<string, mixed>  $data
     */
    private function email(string $view, array $data = []): Mailable
    {
        /** @var view-string $view */
        return (new Mailable)->view($view, $data);
    }

    /**
     * Plain-text version of a component in a sent email.
     *
     * @param  array<string, mixed>  $data
     */
    private function text(string $blade, array $data = []): string
    {
        return (string) $this->deliver($this->email('fixtures::component', ['blade' => $blade, 'data' => $data]))->getTextBody();
    }
}
