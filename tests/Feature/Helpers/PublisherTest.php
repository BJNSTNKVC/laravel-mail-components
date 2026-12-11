<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Tests\Feature\Helpers;

use Bjnstnkvc\MailComponents\Components\Button\View\Components\Button;
use Bjnstnkvc\MailComponents\Components\Table\View\Components\Table;
use Bjnstnkvc\MailComponents\Helpers\Publisher;
use Bjnstnkvc\MailComponents\Tests\TestCase;
use Illuminate\Support\Facades\File;
use Override;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class PublisherTest extends TestCase
{
    /**
     * Temporary app the components are copied into.
     */
    private string $root;

    /**
     * Publisher copying into the temporary app.
     */
    private Publisher $publisher;

    /**
     * Copy components into a temporary app.
     */
    #[Override]
    protected function setUp(): void
    {
        parent::setUp();

        $this->root = sys_get_temp_dir().'/mail-components-'.uniqid();

        $this->app?->setBasePath($this->root);
        $this->publisher = app(Publisher::class);

        File::ensureDirectoryExists(config_path());
    }

    /**
     * Remove the temporary app.
     */
    #[Override]
    protected function tearDown(): void
    {
        File::deleteDirectory($this->root);

        parent::tearDown();
    }

    #[Test]
    public function it_knows_the_components_of_the_package(): void
    {
        /** @var array<string, class-string> $components */
        $components = config('mail_components.components');

        $this->assertSame(array_keys($components), $this->publisher->components());
    }

    #[Test]
    public function it_lists_the_components_an_app_uses(): void
    {
        config(['mail_components.components' => ['link' => Button::class, 'table' => 'App\View\Components\Mail\Table', 'promo' => self::class]]);

        $this->assertSame(['button', 'table'], $this->publisher->listed());
    }

    #[Test]
    public function it_copies_files_the_package_has(): void
    {
        foreach ($this->publisher->components() as $view) {
            foreach ($this->publisher->files($view) as $copy => $file) {
                $this->assertStringContainsString($this->root, $copy);
                $this->assertFileExists($file);
            }
        }
    }

    #[Test]
    #[DataProvider('configs')]
    public function it_switches_the_config_to_the_copy_and_back(string $config, string $expected): void
    {
        File::put($this->publisher->config(), $config);

        $this->publisher->publish('button');
        $this->assertStringEqualsFile($this->publisher->config(), $expected);

        $this->publisher->restore('button');
        $this->assertStringEqualsFile($this->publisher->config(), $config);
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
                'use App\View\Components\Mail\Button;',
            ],
            'imported class with another name' => [
                sprintf('use %s as MailButton;', Button::class),
                'use App\View\Components\Mail\Button as MailButton;',
            ],
            'full class name' => [
                sprintf('\%s::class', Button::class),
                '\App\View\Components\Mail\Button::class',
            ],
            'another component' => [
                sprintf('use %s;', Table::class),
                sprintf('use %s;', Table::class),
            ],
            'longer class name' => [
                sprintf('use %sGroup;', Button::class),
                sprintf('use %sGroup;', Button::class),
            ],
        ];
    }
}
