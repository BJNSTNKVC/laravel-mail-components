# Installation

Install the package with Composer:

```bash
composer require bjnstnkvc/mail-components
```

Laravel registers its service provider on its own, and the components render straight away in any Mailable with a
`view`. Their styles are inline, so there is nothing to publish, build or link.

## Install command

Make Laravel's markdown emails and notifications match the components with:

```bash
php artisan mail-components:install
```

The command:

- Publishes the `mail_components.php` config file if your app doesn't have it, and turns on the
  [notification template](markdown.md#notification-template) there.
- Sets the [markdown theme](markdown.md) to `mail-components::theme` in `config/mail.php`, adding a `markdown` section
  to the file when it has none, or publishing Laravel's file first when your app doesn't have it.

The theme stays the default of `MAIL_MARKDOWN_THEME`, so the command warns you when your `.env` file sets another one.
Running it again changes nothing, and a setting it can't find is left for you to change by hand, with a message saying
which one.

> **Note:** If your app caches its config, run `php artisan config:clear` afterwards.

## Setting it up by hand

The command only changes two settings, so you can make them yourself instead. Set the markdown theme in your `.env`
file:

```dotenv
MAIL_MARKDOWN_THEME=mail-components::theme
```

Then [publish the config file](configuration.md) and turn on the notification template:

```php
'notifications' => true,
```

Leave out either one to keep Laravel's own look for those emails. The components don't need them.

## AI assistants

The package ships guidelines and a `mail-components-development` skill for
[Laravel Boost](https://github.com/laravel/boost), so AI assistants write emails with the components instead of
guessing at them. Boost offers them when you install it or run its update command:

```bash
php artisan boost:install
```

```bash
php artisan boost:update
```
