<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Tests\Feature\Helpers;

use Bjnstnkvc\MailComponents\Helpers\Translation;
use Bjnstnkvc\MailComponents\Tests\TestCase;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Lang;
use PHPUnit\Framework\Attributes\Test;

class TranslationTest extends TestCase
{
    #[Test]
    public function it_fills_in_a_line(): void
    {
        $this->assertSame('Freddie logo', Translation::line('header.logo', ['app' => 'Freddie']));
    }

    #[Test]
    public function it_uses_the_language_of_the_app(): void
    {
        $this->translate('es', ['header.logo' => 'Logotipo de :app']);

        $this->assertSame('Logotipo de Freddie', Translation::line('header.logo', ['app' => 'Freddie']));
    }

    #[Test]
    public function it_uses_the_fallback_language_of_the_app(): void
    {
        $this->translate('es', ['header.logo' => 'Logotipo de :app']);

        App::setFallbackLocale('es');
        App::setLocale('pt');

        $this->assertSame('Logotipo de Freddie', Translation::line('header.logo', ['app' => 'Freddie']));
    }

    #[Test]
    public function it_uses_english_without_a_translation(): void
    {
        App::setFallbackLocale('es');
        App::setLocale('es');

        $this->assertSame('Freddie logo', Translation::line('header.logo', ['app' => 'Freddie']));
    }

    #[Test]
    public function it_uses_the_english_text_an_app_changed(): void
    {
        Lang::addLines(['header.logo' => 'The :app logo'], 'en', 'mail-components');
        App::setFallbackLocale('es');
        App::setLocale('es');

        $this->assertSame('The Freddie logo', Translation::line('header.logo', ['app' => 'Freddie']));
    }
}
