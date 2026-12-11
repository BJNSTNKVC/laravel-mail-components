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
            <x-email::layout title="Welcome">
                <x-email::content>
                    Hello John Doe
                </x-email::content>
            </x-email::layout>
            BLADE, deleteCachedView: true);

        $sent = Mail::mailer('array')->to('john@example.com')->send((new Mailable)->subject('Welcome')->html($html));

        $this->assertNotNull($sent);

        $message = quoted_printable_decode($sent->toString());

        $this->assertStringContainsString('To: john@example.com', $message);
        $this->assertStringContainsString('Hello John Doe', $message);
    }
}
