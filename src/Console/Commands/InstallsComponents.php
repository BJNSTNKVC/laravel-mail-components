<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Console\Commands;

use Bjnstnkvc\MailComponents\Helpers\MarkdownTheme;
use Bjnstnkvc\MailComponents\Helpers\Publisher;
use Illuminate\Console\Command;
use Illuminate\Contracts\Filesystem\FileNotFoundException;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Env;
use Illuminate\Support\Str;

class InstallsComponents extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'mail-components:install';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Make markdown emails and notifications match the mail components';

    /**
     * Notification switch in the package's config, with its value.
     */
    private const string NOTIFICATIONS = '/([\'"])notifications\1\s*=>\s*(true|false)\b/i';

    /**
     * Markdown theme in Laravel's mail config, with its value.
     */
    private const string THEME = '/([\'"])theme\1\s*=>\s*(?:env\(\s*([\'"])(\w+)\2\s*(?:,\s*(?:\'[^\']*\'|"[^"]*"|null)\s*)?\)|\'[^\']*\'|"[^"]*")/';

    /**
     * Filesystem the command reads and writes through.
     */
    private Filesystem $filesystem;

    /**
     * Execute the console command.
     *
     * @throws FileNotFoundException
     */
    public function handle(Publisher $publisher, Filesystem $filesystem): int
    {
        $this->filesystem = $filesystem;

        $notifications = $this->notifications($publisher);
        $theme = $this->theme();

        return $notifications && $theme ? self::SUCCESS : self::FAILURE;
    }

    /**
     * Turn on the notification template built from the components.
     *
     * @throws FileNotFoundException
     */
    private function notifications(Publisher $publisher): bool
    {
        $file = $publisher->config();
        $path = $this->path($file);

        if ($publisher->publishConfig()) {
            $this->info("Published the config to $path.");
        }

        $config = $this->filesystem->get($file);

        if (preg_match(self::NOTIFICATIONS, $config, $match) !== 1) {
            $this->warn("Add 'notifications' => true to $path to use the notification template.");

            return false;
        }

        if (strtolower($match[2]) === 'true') {
            $this->info("The notification template is already on in $path.");

            return true;
        }

        $this->filesystem->put($file, (string) preg_replace(self::NOTIFICATIONS, '$1notifications$1 => true', $config, 1));

        $this->info("Turned on the notification template in $path.");

        return true;
    }

    /**
     * Set the components' theme for Laravel's markdown emails.
     *
     * @throws FileNotFoundException
     */
    private function theme(): bool
    {
        $file = config_path('mail.php');
        $path = $this->path($file);

        if (! $this->filesystem->exists($file)) {
            $this->callSilently('config:publish', ['name' => 'mail']);

            $this->info("Published Laravel's mail config to $path.");
        }

        $config = $this->filesystem->get($file);
        [$themed, $variable] = $this->themed($config) ?? [null, null];

        if ($themed === null) {
            $this->warn("Set the markdown theme to '".MarkdownTheme::NAME."' in $path to style markdown emails.");

            return false;
        }

        if ($themed === $config) {
            $this->info('Markdown emails already use the '.MarkdownTheme::NAME." theme in $path.");
        } else {
            $this->filesystem->put($file, $themed);

            $this->info('Set the markdown theme to '.MarkdownTheme::NAME." in $path.");
        }

        // The .env file wins over the default the config gives the variable.
        $value = $variable === null ? null : Env::get($variable);

        if (is_string($value) && $value !== MarkdownTheme::NAME) {
            $this->warn("Your .env file sets $variable to '$value'. Remove it, or set it to '".MarkdownTheme::NAME."'.");
        }

        return true;
    }

    /**
     * Mail config with the theme, and the variable that overrides it.
     *
     * @return array{string, string|null}|null
     */
    private function themed(string $config): ?array
    {
        $theme = "'".MarkdownTheme::NAME."'";

        if (preg_match('/([\'"])markdown\1\s*=>/', $config, $markdown, PREG_OFFSET_CAPTURE) === 1) {
            $start = $markdown[0][1];

            if (preg_match(self::THEME, $config, $match, PREG_OFFSET_CAPTURE, $start) !== 1) {
                return null;
            }

            $variable = isset($match[3]) ? $match[3][0] : null;
            $value = $variable === null ? $theme : "env('$variable', $theme)";

            return [substr_replace($config, "{$match[1][0]}theme{$match[1][0]} => $value", $match[0][1], strlen($match[0][0])), $variable];
        }

        // Laravel keeps a markdown section of the app whole, so it repeats the default paths.
        $section = implode("\n", [
            "    'markdown' => [",
            "        'theme' => env('MAIL_MARKDOWN_THEME', $theme),",
            '',
            "        'paths' => [",
            "            resource_path('views/vendor/mail'),",
            '        ],',
            '    ],',
        ]);

        if (preg_match('/\]\s*;\s*$/', $config, $end, PREG_OFFSET_CAPTURE) !== 1) {
            return null;
        }

        $body = rtrim(substr($config, 0, $end[0][1]));

        if (! str_ends_with($body, '[') && ! str_ends_with($body, ',')) {
            $body .= ',';
        }

        return [$body."\n\n".$section."\n\n];\n", 'MAIL_MARKDOWN_THEME'];
    }

    /**
     * Path of a file relative to the app.
     */
    private function path(string $file): string
    {
        return str_replace('\\', '/', Str::after($file, base_path().DIRECTORY_SEPARATOR));
    }
}
