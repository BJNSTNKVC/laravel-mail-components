<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Tests\Feature\Integration;

use Bjnstnkvc\MailComponents\Tests\Concerns\SendsEmails;
use Bjnstnkvc\MailComponents\Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class PlainTextMailTest extends TestCase
{
    use SendsEmails;

    #[Test]
    public function it_sends_both_versions_from_one_template(): void
    {
        config(['app.name' => 'Example', 'mail_components.header.app_url' => 'https://example.com']);

        $email = $this->deliver($this->email('fixtures::mail', ['name' => 'John Doe']));
        $year = date('Y');

        $this->assertStringContainsString('<h1>Hello John Doe!</h1>', (string) $email->getHtmlBody());
        $this->assertSame(<<<TEXT
            Example: https://example.com

            Lorem ipsum

            Welcome

            Lorem & ipsum

            Get started: https://example.com/start?a=1&b=2

            Hello John Doe!

            Please click the button below to verify your email address.

            Verify Email Address: https://example.com/verify?a=1&copy=2

            Or read the docs (https://example.com/docs) first.

            - Lorem ipsum
            - Dolor sit amet

            First column

            Lorem ipsum

            Second column

            Dolor sit amet

            Freddie waving

            #1
            First name: John
            Last name: Doe

            #2
            First name: Jane
            Last name: Doe

            Unsubscribe from this list — any time.

            Lorem ipsum

            john@example.com

            123 Main Street, Rome • +1 555 0100

            Copyright © {$year} Example. All rights reserved.
            TEXT, $email->getTextBody());
    }
}
