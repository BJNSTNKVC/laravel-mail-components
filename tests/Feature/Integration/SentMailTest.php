<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Tests\Feature\Integration;

use Bjnstnkvc\MailComponents\Tests\TestCase;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Mail;
use PHPUnit\Framework\Attributes\Test;

class SentMailTest extends TestCase
{
    #[Test]
    public function it_sends_an_email_built_from_the_components(): void
    {
        $html = Blade::render(<<<'BLADE'
            <x-mail::layout title="Welcome">
                <x-mail::content>
                    Hello John Doe
                </x-mail::content>
            </x-mail::layout>
            BLADE, deleteCachedView: true);

        $sent = Mail::mailer('array')->to('john@example.com')->send((new Mailable)->subject('Welcome')->html($html));

        $this->assertNotNull($sent);

        $message = quoted_printable_decode($sent->toString());

        $this->assertStringContainsString('To: john@example.com', $message);
        $this->assertStringContainsString('Hello John Doe', $message);
    }
}
