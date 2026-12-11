<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Tests\Feature\Integration;

use Bjnstnkvc\MailComponents\Tests\Concerns\SendsEmails;
use Bjnstnkvc\MailComponents\Tests\TestCase;
use Illuminate\Support\Facades\Lang;
use PHPUnit\Framework\Attributes\Test;

class TranslatedMailTest extends TestCase
{
    use SendsEmails;

    #[Test]
    public function it_writes_both_versions_in_the_language_of_the_email(): void
    {
        config(['app.name' => 'Example']);

        Lang::addLines(['footer.copyright' => '© :year :app. Todos los derechos reservados.'], 'es', 'mail-components');

        $email = $this->email('fixtures::mail', ['name' => 'John Doe']);
        $english = sprintf('Copyright © %s Example. All rights reserved.', date('Y'));
        $spanish = sprintf('© %s Example. Todos los derechos reservados.', date('Y'));

        foreach (['es' => $spanish, 'pt' => $english] as $locale => $copyright) {
            $sent = $this->deliver((clone $email)->locale($locale));

            $this->assertStringContainsString($copyright, (string) $sent->getHtmlBody());
            $this->assertStringContainsString($copyright, (string) $sent->getTextBody());
        }
    }
}
