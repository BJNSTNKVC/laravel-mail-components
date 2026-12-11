<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Tests\Feature\View\Components\Mail;

use Bjnstnkvc\MailComponents\Tests\TestCase;
use Illuminate\Support\Facades\File;
use PHPUnit\Framework\Attributes\Test;

class LayoutTest extends TestCase
{
    #[Test]
    public function it_renders_a_layout(): void
    {
        $this->blade('<x-mail::layout title="Welcome">Lorem ipsum</x-mail::layout>')
            ->assertSee('<title>Welcome</title>', false)
            ->assertSee('Lorem ipsum');
    }

    #[Test]
    public function it_prints_the_stylesheet_the_package_ships(): void
    {
        $stylesheet = File::get(dirname(__DIR__, 5).'/src/resources/views/vendor/mail/html/themes/mail-components.css');

        $this->blade('<x-mail::layout />')->assertSee($stylesheet, false);
    }

    #[Test]
    public function it_prefers_the_stylesheet_published_to_the_app(): void
    {
        $this->beforeApplicationDestroyed(function (): void {
            File::deleteDirectory(resource_path('views/vendor/mail'));
        });

        File::ensureDirectoryExists(resource_path('views/vendor/mail/html/themes'));
        File::put(resource_path('views/vendor/mail/html/themes/mail-components.css'), '.published { color: red; }');

        $this->blade('<x-mail::layout />')->assertSee('.published { color: red; }', false);
    }
}
