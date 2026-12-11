<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Tests\Feature\Helpers;

use Bjnstnkvc\MailComponents\Helpers\Publisher;
use Bjnstnkvc\MailComponents\Tests\TestCase;
use Bjnstnkvc\MailComponents\View\Components\Mail\Button;
use Bjnstnkvc\MailComponents\View\Components\Mail\Table;
use Illuminate\Support\Facades\File;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class PublisherTest extends TestCase
{
    #[Test]
    #[DataProvider('configs')]
    public function it_points_the_config_to_the_published_class(string $config, string $expected): void
    {
        $this->assertSame($expected, (new Publisher)->updateConfig('Button', $config));
    }

    #[Test]
    public function it_updates_and_restores_the_config_the_package_ships(): void
    {
        $publisher = new Publisher;
        $config = File::get(dirname(__DIR__, 3).'/src/config/mail_components.php');

        $updated = $publisher->updateConfig('Button', $config);

        $this->assertIsString($updated);
        $this->assertStringContainsString('App\View\Components\Form\Button', $updated);
        $this->assertStringNotContainsString(Button::class, $updated);
        $this->assertSame($config, $publisher->restoreClass('Button', $updated));
    }

    /**
     * Ways a config can name a component class.
     *
     * @return array<string, array{string, string}>
     */
    public static function configs(): array
    {
        return [
            'imported class' => [
                sprintf('use %s;', Button::class),
                'use App\View\Components\Form\Button;',
            ],
            'full class name' => [
                sprintf('%s::class', Button::class),
                'App\View\Components\Form\Button::class',
            ],
            'another component' => [
                sprintf('use %s;', Table::class),
                sprintf('use %s;', Table::class),
            ],
        ];
    }
}
