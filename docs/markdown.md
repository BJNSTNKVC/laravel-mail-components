# Markdown Emails and Notifications

Laravel's [markdown emails](https://laravel.com/docs/mail#markdown-mailables) and
[notifications](https://laravel.com/docs/notifications#mail-notifications), such as password reset and email
verification, can look like the components too. `php artisan mail-components:install` sets them up for you (see
[Installation](installation.md)).

## Markdown theme

The package serves a theme for Laravel's markdown emails, so there is nothing to publish. Set it in your `.env` file:

```dotenv
MAIL_MARKDOWN_THEME=mail-components::theme
```

If your `config/mail.php` file has a `markdown` section of its own, set its `theme` there instead:

```php
'markdown' => [
    'theme' => 'mail-components::theme',
],
```

To style a single email only, set the theme on the Mailable, or with the `theme` method on a notification's
`MailMessage`:

```php
public $theme = 'mail-components::theme';
```

The theme uses the same settings as the components, so your [colors, font, corner radius](theming.md), button size and
dark mode apply everywhere. Buttons accept every button color of the theme by name, and the same `-t` ending for an
outline:

```blade
<x-mail::button url="https://example.com" color="blue-t">
Open
</x-mail::button>
```

Without a `color` they follow the Button component's default, while `success` is green and `error` is red. Panels use
the theme's `surface` and `border` colors.

Markdown emails keep Laravel's own layout, so a few things the components do are missing there:

- There is no preview text. Use the Layout's `preview` in an email built from the components instead.
- Languages such as Arabic and Hebrew aren't laid out from right to left, as Laravel's layout sets no direction.
- Classic Outlook shows buttons with square corners and only as wide as their text.
- Laravel writes the plain-text version itself, so components placed in a markdown email show their HTML there. Build
  the email from the components instead, and it gets a [text version](writing-emails.md#plain-text) of its own.

## Notification template

The theme styles Laravel's own notification template, so its logo and footer still come from Laravel's layout. To send
notifications with a template built from the components instead, with the Header and Footer as you set them up, turn it
on in the [config file](configuration.md), or let `php artisan mail-components:install` do it:

```php
'notifications' => true,
```

Every notification that uses Laravel's template, such as password reset and email verification, then goes out with the
Layout, Header, Content, Button, Subcopy and Footer components, also when you preview it by returning its `MailMessage`
from a route. The greeting, lines, button, sign-off and the address below the button stay where Laravel puts them:

```php
return (new MailMessage)
    ->greeting('Hello John Doe!')
    ->line('Please verify your email address, or read the **docs** first.')
    ->action('Verify Email Address', 'https://example.com/verify')
    ->salutation('Thanks, Freddie');
```

Lines keep their markdown, such as `**bold**` and `[links](https://example.com)`, and the button is green for
`success()` notifications and red for `error()` ones. The text comes from Laravel's own lines, such as `Hello!` and
`Regards,`, so the translations your app has for Laravel's notifications apply as they are. The plain-text version is
built from the components, like the text of every other email.

The template doesn't need the markdown theme, as the components bring their own styles. Notifications that set a
template of their own with the `markdown`, `view` or `template` method keep it.
