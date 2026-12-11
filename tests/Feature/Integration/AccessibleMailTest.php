<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Tests\Feature\Integration;

use Bjnstnkvc\MailComponents\Tests\Concerns\ReadsEmailsLikeOutlook;
use Bjnstnkvc\MailComponents\Tests\Concerns\SendsEmails;
use Bjnstnkvc\MailComponents\Tests\TestCase;
use Illuminate\Mail\Mailable;
use PHPUnit\Framework\Attributes\Test;

class AccessibleMailTest extends TestCase
{
    use ReadsEmailsLikeOutlook;
    use SendsEmails;

    #[Test]
    public function it_announces_only_tables_with_data(): void
    {
        $html = $this->html($this->email('fixtures::mail', ['name' => 'John Doe']));

        foreach ([$this->outlook($html), $this->others($html)] as $version) {
            preg_match_all('/<table[^>]*>\s*<(?:tr|thead)/', $version, $tables);

            $this->assertCount(substr_count($version, '<table'), $tables[0]);

            $announced = array_filter($tables[0], fn (string $table): bool => ! str_contains($table, 'role="presentation"'));

            $this->assertCount(1, $announced);
            $this->assertStringEndsWith('<thead', (string) end($announced));
        }
    }

    #[Test]
    public function it_describes_or_skips_every_image(): void
    {
        config(['app.name' => 'Example']);

        $html = $this->html($this->email('fixtures::component', [
            'blade' => '<x-email::header logo="https://example.com/logo.png" /><x-email::image src="https://example.com/image.png" />',
            'data' => [],
        ]));

        $this->assertSame(2, preg_match_all('/<img[^>]*\salt="([^"]*)"/', $html, $images));
        $this->assertSame(['Example logo', ''], $images[1]);
    }

    #[Test]
    public function it_says_which_language_a_translated_email_is_in(): void
    {
        $html = $this->html($this->email('fixtures::mail', ['name' => 'John Doe'])->locale('ar'));

        $this->assertMatchesRegularExpression('/<html\s+lang="ar"\s+dir="rtl"/', $html);
        $this->assertMatchesRegularExpression('/<div\s+role="article"\s+aria-label="Welcome"\s+lang="ar"\s+dir="rtl"/', $html);
    }

    /**
     * HTML version of a sent email.
     */
    private function html(Mailable $mailable): string
    {
        return (string) $this->deliver($mailable)->getHtmlBody();
    }
}
