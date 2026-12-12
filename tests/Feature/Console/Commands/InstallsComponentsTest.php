<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Tests\Feature\Console\Commands;

use Bjnstnkvc\MailComponents\Helpers\MarkdownTheme;
use Illuminate\Support\Facades\File;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class InstallsComponentsTest extends TestCase
{
    #[Test]
    public function it_installs_the_package_in_an_app_without_config_files(): void
    {
        $this->command('mail-components:install')
            ->expectsOutput('Published the config to config/mail_components.php.')
            ->expectsOutput('Turned on the notification template in config/mail_components.php.')
            ->expectsOutput("Published Laravel's mail config to config/mail.php.")
            ->expectsOutput('Set the markdown theme to mail-components::theme in config/mail.php.')
            ->doesntExpectOutputToContain('.env')
            ->assertSuccessful();

        $this->assertSame(
            str_replace("'notifications' => false", "'notifications' => true", $this->package('config/mail_components.php')),
            $this->read('config/mail_components.php'),
        );

        $this->assertSame(
            str_replace("env('MAIL_MARKDOWN_THEME', 'default')", "env('MAIL_MARKDOWN_THEME', 'mail-components::theme')", $this->laravel('config/mail.php')),
            $this->read('config/mail.php'),
        );

        $this->assertEqualsCanonicalizing(['config/mail.php', 'config/mail_components.php'], $this->files());
    }

    #[Test]
    public function it_makes_markdown_emails_and_notifications_match_the_components(): void
    {
        $this->command('mail-components:install')->assertSuccessful();

        $this->assertTrue($this->config('mail_components', 'notifications'));
        $this->assertSame(MarkdownTheme::NAME, $this->config('mail', 'markdown.theme'));
        $this->assertSame([resource_path('views/vendor/mail')], $this->config('mail', 'markdown.paths'));
    }

    #[Test]
    public function it_turns_on_the_notification_template_in_a_published_config(): void
    {
        $this->write('config/mail_components.php', $this->package('config/mail_components.php'));

        $this->command('mail-components:install')
            ->doesntExpectOutput('Published the config to config/mail_components.php.')
            ->expectsOutput('Turned on the notification template in config/mail_components.php.')
            ->assertSuccessful();

        $this->assertTrue($this->config('mail_components', 'notifications'));
    }

    #[Test]
    public function it_keeps_the_notification_template_on(): void
    {
        $this->write('config/mail_components.php', "<?php\n\nreturn [\n    \"notifications\" => TRUE,\n];\n");

        $this->command('mail-components:install')
            ->expectsOutput('The notification template is already on in config/mail_components.php.')
            ->assertSuccessful();

        $this->assertSame("<?php\n\nreturn [\n    \"notifications\" => TRUE,\n];\n", $this->read('config/mail_components.php'));
    }

    #[Test]
    public function it_says_how_to_turn_on_the_notification_template_when_the_config_has_no_switch(): void
    {
        $this->write('config/mail_components.php', "<?php\n\nreturn [\n    'notifications' => env('NOTIFY'),\n];\n");

        $this->command('mail-components:install')
            ->expectsOutput("Add 'notifications' => true to config/mail_components.php to use the notification template.")
            ->expectsOutput('Set the markdown theme to mail-components::theme in config/mail.php.')
            ->assertFailed();

        $this->assertSame("<?php\n\nreturn [\n    'notifications' => env('NOTIFY'),\n];\n", $this->read('config/mail_components.php'));
    }

    #[Test]
    #[DataProvider('mailConfigs')]
    public function it_sets_the_markdown_theme_in_the_mail_config(string $config, string $expected): void
    {
        $this->write('config/mail.php', $config);

        $this->command('mail-components:install')
            ->doesntExpectOutput("Published Laravel's mail config to config/mail.php.")
            ->expectsOutput('Set the markdown theme to mail-components::theme in config/mail.php.')
            ->assertSuccessful();

        $this->assertSame($expected, $this->read('config/mail.php'));
    }

    #[Test]
    public function it_keeps_a_markdown_theme_that_is_already_set(): void
    {
        $this->command('mail-components:install')->assertSuccessful();

        $config = $this->read('config/mail.php');

        $this->command('mail-components:install')
            ->expectsOutput('The notification template is already on in config/mail_components.php.')
            ->expectsOutput('Markdown emails already use the mail-components::theme theme in config/mail.php.')
            ->doesntExpectOutputToContain('Published')
            ->assertSuccessful();

        $this->assertSame($config, $this->read('config/mail.php'));
    }

    #[Test]
    public function it_warns_when_the_env_file_sets_another_markdown_theme(): void
    {
        $_SERVER['MAIL_MARKDOWN_THEME'] = 'default';

        $this->beforeApplicationDestroyed(function (): void {
            unset($_SERVER['MAIL_MARKDOWN_THEME']);
        });

        $this->command('mail-components:install')
            ->expectsOutput('Set the markdown theme to mail-components::theme in config/mail.php.')
            ->expectsOutput("Your .env file sets MAIL_MARKDOWN_THEME to 'default'. Remove it, or set it to 'mail-components::theme'.")
            ->assertSuccessful();
    }

    #[Test]
    public function it_stays_quiet_when_the_env_file_sets_the_markdown_theme_of_the_components(): void
    {
        $_SERVER['MAIL_MARKDOWN_THEME'] = MarkdownTheme::NAME;

        $this->beforeApplicationDestroyed(function (): void {
            unset($_SERVER['MAIL_MARKDOWN_THEME']);
        });

        $this->command('mail-components:install')
            ->doesntExpectOutputToContain('.env')
            ->assertSuccessful();
    }

    #[Test]
    #[DataProvider('unclearMailConfigs')]
    public function it_says_how_to_set_the_markdown_theme_when_the_mail_config_is_unclear(string $config): void
    {
        $this->write('config/mail.php', $config);

        $this->command('mail-components:install')
            ->expectsOutput('Turned on the notification template in config/mail_components.php.')
            ->expectsOutput("Set the markdown theme to 'mail-components::theme' in config/mail.php to style markdown emails.")
            ->assertFailed();

        $this->assertSame($config, $this->read('config/mail.php'));
    }

    /**
     * Mail configs, and the same configs with the theme set.
     *
     * @return array<string, array{string, string}>
     */
    public static function mailConfigs(): array
    {
        $section = <<<'PHP'
                'markdown' => [
                    'theme' => env('MAIL_MARKDOWN_THEME', 'mail-components::theme'),

                    'paths' => [
                        resource_path('views/vendor/mail'),
                    ],
                ],
            PHP;

        return [
            'without a markdown section' => [
                <<<'PHP'
                    <?php

                    return [

                        'default' => env('MAIL_MAILER', 'log'),

                        'from' => [
                            'address' => env('MAIL_FROM_ADDRESS', 'hello@example.com'),
                            'name' => env('MAIL_FROM_NAME', 'Example'),
                        ],

                    ];

                    PHP,
                <<<PHP
                    <?php

                    return [

                        'default' => env('MAIL_MAILER', 'log'),

                        'from' => [
                            'address' => env('MAIL_FROM_ADDRESS', 'hello@example.com'),
                            'name' => env('MAIL_FROM_NAME', 'Example'),
                        ],

                    $section

                    ];

                    PHP,
            ],
            'without a comma after the last value' => [
                "<?php\n\nreturn [\n    'default' => 'log'\n];\n",
                "<?php\n\nreturn [\n    'default' => 'log',\n\n$section\n\n];\n",
            ],
            'without any values' => [
                "<?php\n\nreturn [];\n",
                "<?php\n\nreturn [\n\n$section\n\n];\n",
            ],
            'with a theme of its own variable' => [
                "<?php\n\nreturn [\n    'markdown' => [\n        'theme' => env(\"THEME\"),\n    ],\n];\n",
                "<?php\n\nreturn [\n    'markdown' => [\n        'theme' => env('THEME', 'mail-components::theme'),\n    ],\n];\n",
            ],
            'with a theme written as text' => [
                "<?php\n\nreturn [\n    \"markdown\" => [\n        'paths' => [],\n        \"theme\" => \"default\",\n    ],\n];\n",
                "<?php\n\nreturn [\n    \"markdown\" => [\n        'paths' => [],\n        \"theme\" => 'mail-components::theme',\n    ],\n];\n",
            ],
        ];
    }

    /**
     * Mail configs where the theme can't be told apart.
     *
     * @return array<string, array{string}>
     */
    public static function unclearMailConfigs(): array
    {
        return [
            'with a theme read from elsewhere' => ["<?php\n\nreturn [\n    'markdown' => [\n        'theme' => config('app.theme'),\n    ],\n];\n"],
            'with a markdown section without a theme' => ["<?php\n\nreturn [\n    'markdown' => [\n        'paths' => [],\n    ],\n];\n"],
            'without a closing bracket' => ["<?php\n\nreturn array('default' => 'log');\n"],
        ];
    }

    /**
     * Value a config file of the temporary app returns.
     */
    private function config(string $name, string $key): mixed
    {
        return data_get(require $this->root."/config/$name.php", $key);
    }

    /**
     * Contents of a file Laravel ships.
     */
    private function laravel(string $path): string
    {
        return File::get(dirname(__DIR__, 4).'/vendor/laravel/framework/'.$path);
    }
}
