# Upgrading to 2.0

Version 2.0 rebuilds every component: they carry their styles inline, take their colors from one theme, use tags that
no longer clash with Laravel's own mail components and live in new namespaces. Most emails keep their structure, but
their tags and the setup around them change. Work through the steps in order, then check the component changes for the
components your emails use.

## Requirements

2.0 needs:

- PHP 8.3 or later
- Laravel 12 or 13

Update the package with:

```bash
composer require bjnstnkvc/mail-components:^2.0
```

## Config

If you published `mail_components.php`, its `components` value still names the 1.x classes, which no longer exist.
Note the values you changed, then publish the config again over your copy:

```bash
php artisan vendor:publish --provider="Bjnstnkvc\MailComponents\MailComponentsServiceProvider" --tag=mail-config --force
```

Apply your values to the new file. Every value keeps its name and meaning, except for these:

| Value                 | Change                                                                                 |
|-----------------------|----------------------------------------------------------------------------------------|
| `components`          | Classes moved to new namespaces, listed under [Classes and views](#classes-and-views). |
| `components.new-line` | Renamed to `spacer`, along with its class.                                             |
| `prefix`              | `email` instead of `mail`. See [Tags](#tags).                                          |
| `dark_mode`           | Added. Whether emails switch to the theme's dark colors.                               |
| `plain_text`          | Added. Whether emails are sent with a plain-text version.                              |
| `notifications`       | Added. Whether notifications use the components. See [Notifications](#notifications).  |
| `theme`               | Added. Colors, font and corner radius of every component.                              |
| `layout.font_family`  | Moved to `theme.font`.                                                                 |
| `layout.font_link`    | `null` instead of Google Fonts' Roboto.                                                |
| `layout.color`        | Added. Text color of the email.                                                        |
| `header.logo`         | `null` instead of a placeholder logo, so the Header shows your app's name.             |
| `header.app_url`      | `null`, which falls back to `APP_URL`, instead of reading it in the config file.       |
| `footer.email`        | Added, as 1.x read it without having it.                                               |
| `footer.country`      | Added, as 1.x never showed the country.                                                |
| `table.border_color`  | Added. Color of the lines between rows.                                                |
| `image.width`         | Added. Width of an image without one, `600` by default.                                |
| `button.color`        | `primary` instead of `black`.                                                          |
| `new_line`            | Renamed to `spacer`.                                                                   |
| `new_line.as_table`   | Removed, as the Spacer always renders its own table.                                   |

Values missing from your file come from the package, so `theme`, `dark_mode` and the other new values work without
being added. Sizes, such as `button.width` and `header.height`, take whole numbers only.

To keep your file instead, swap each class in `components` for its new name, rename `new-line` and `new_line` to
`spacer`, remove `as_table`, add `email` and `country` to `footer`, and set `prefix` to `email`.

### Colors

Colors in a 1.x file are written out, such as `'background' => '#F2F2F2'`, and a written-out color wins over the theme.
It also keeps its light color in dark mode. To follow the [theme](theming.md) in both, set the colors to the names the
package's file uses:

```php
'layout' => [
    'background' => 'background',
    'color' => 'text',
],

'table' => [
    'background' => 'surface',
    'header_background' => 'muted',
    'border_color' => 'border',
],

'button' => [
    'color' => 'primary',
],
```

## Tags

Tags start with `email::` instead of `mail::`, as `mail::` belongs to Laravel's own markdown emails and notifications.
1.x registered its components there and replaced Laravel's layout, header, footer, button, subcopy and table.

In the views of your Mailables that use the components, replace `<x-mail::` with `<x-email::` and `</x-mail::` with
`</x-email::`:

```blade
<x-email::layout>
    <x-email::header />

    <x-email::content>
        ...
    </x-email::content>

    <x-email::footer />
</x-email::layout>
```

Leave markdown emails, the ones starting with `<x-mail::message>`, as they are. Their tags render Laravel's own
components again, and the [markdown theme](#markdown-emails) makes them look like the package's.

If you set a `prefix` of your own, your tags stay as they are, unless the prefix and separator form `mail::`, which
falls back to `email::`. See [Tags](configuration.md#tags).

Then clear the compiled views, so emails compiled before stop using the old tags:

```bash
php artisan view:clear
```

If your app caches its config, run `php artisan config:clear` too, and `php artisan queue:restart` if it sends emails
from a queue.

## Published components

`components:publish` and `components:restore` are now `mail-components:publish` and `mail-components:restore`, so they
no longer clash with the commands of the form components package.

Copies made with `components:publish` in 1.x were written for its markup and stylesheet, so they don't get 2.0's inline
styles, dark mode or plain-text version. The 2.0 commands don't know them either. Set aside any changes you made to
them, then delete them by hand:

- The classes in `app/View/Components/Form`, where 1.x wrote them. If your app uses the form components package too,
  check that a class is the mail one before you delete it.
- The views in `resources/views/components/mail`. `mail-components:publish` keeps files it finds there, so a 1.x view
  left behind would be used by the new class.

On Linux and macOS, 1.x wrote these copies to backslash-named files and folders, such as
`App\View\Components\Form\Button.php` in your project root and `views\components\mail\button.blade.php` in `resources`.
Delete those too.

Copy the components you need again and apply your changes to the new copies:

```bash
php artisan mail-components:publish Header Footer
```

Copied classes now go to `app/View/Components/Mail`, and the command points your config at them. See
[publishing components](publishing.md) for what it copies.

## Styles

Components carry their styles inline, so emails look the same in clients that strip stylesheets. The `mail-styles`
publish tag and the `mail-components.css` stylesheet behind it are gone, and the stylesheet's classes, such as
`clr-red`, `bg-white`, `btn-black` and `button`, no longer style anything. Use the `style` attribute on your own HTML,
or the Button component for a button:

```blade
<x-email::hero title="Lorem ipsum">
    <x-slot:button>
        <x-email::button url="https://example.com" color="blue">
            Open
        </x-email::button>
    </x-slot:button>
</x-email::hero>
```

The stylesheet also reset the HTML of your own, so headings, paragraphs, lists and links now keep the margins, sizes and
bullets email clients give them. Check emails that relied on the reset, and give elements a `style` where needed.

### Look

Emails keep their layout and default colors, with a few changes:

| 1.x                                              | 2.0                                     | To keep the old look                    |
|--------------------------------------------------|-----------------------------------------|-----------------------------------------|
| Roboto from Google Fonts                         | The font of the reader's device         | Set `theme.font` and `layout.font_link` |
| Light colors only                                | Dark colors for readers in dark mode    | Set `dark_mode` to `false`              |
| Pale `blue`, `green`, `orange`, `pink`, `purple` | Darker ones, readable with white text   | Set them in `theme.buttons`             |
| White text on `yellow`, black on `grey`          | Black text on `yellow`, white on `grey` | Set them in `theme.buttons`             |
| White outline on `-t` buttons                    | An outline in the button's own color    | None                                    |
| Buttons side by side                             | Buttons stacked                         | Place them in a [Grid][grid]            |

To keep Roboto, name it in the theme and load it in the Layout:

```php
'theme' => [
    'font' => 'Roboto, Helvetica, Arial',
],

'layout' => [
    'font_link' => 'https://fonts.googleapis.com/css2?family=Roboto&display=swap',
],
```

A 1.x config file still loads Roboto through `font_link` without using it, so set `font_link` to `null`, or name
Roboto in the theme as above.

To bring back the 1.x button colors, set the ones you want in the theme's `buttons`. Their text is hard to read, which
is why they changed, so check how your buttons look before you send:

```php
'buttons' => [
    'blue' => ['background' => '#3fafef', 'text' => '#ffffff'],
    'green' => ['background' => '#76bd57', 'text' => '#ffffff'],
    'orange' => ['background' => '#ee9213', 'text' => '#ffffff'],
    'pink' => ['background' => '#f66d9b', 'text' => '#ffffff'],
    'purple' => ['background' => '#9561e2', 'text' => '#ffffff'],
    'yellow' => ['background' => '#ffdb58', 'text' => '#ffffff'],
    'grey' => ['background' => '#736f6e', 'text' => '#000000'],
],
```

See [Theming](theming.md) for the colors, fonts and dark mode, and
[Colors](../src/Components/Button/docs/README.md#colors) in the Button docs for every button color.

## Markdown emails

1.x styled markdown emails with the `mail-components` theme, the stylesheet published to
`resources/views/vendor/mail/html/themes`. That file no longer follows the components, so switch to the theme the
package serves, which uses the same settings as the components and needs no publishing:

```bash
php artisan mail-components:install
```

The command sets the markdown theme to `mail-components::theme` in `config/mail.php` and turns on the notification
template. It leaves the rest of your config file alone. Then:

1. Change `$this->theme = 'mail-components'` in your Mailables to `mail-components::theme`, or remove it to use the
   theme the command set.
2. Delete `resources/views/vendor/mail/html/themes/mail-components.css`.
3. Remove `is-markdown` from the Layout component. It printed the stylesheet for markdown emails and no longer exists.

See [Markdown emails and notifications](markdown.md) for what the theme covers, and [Installation](installation.md) to
make the changes by hand instead.

## Notifications

In 1.x, notifications such as password reset and email verification picked up the package's components in place of
Laravel's, and the usual fix was to publish Laravel's `notifications::email` template and rewrite it. In 2.0, Laravel's
notifications render with Laravel's own components again.

To send them with the Header and Footer as you set them up, turn on the
[notification template](markdown.md#notification-template), which `mail-components:install` does for you:

```php
'notifications' => true,
```

Then delete `resources/views/vendor/notifications/email.blade.php` if you rewrote it for the package. The template
ignores it while the switch is on.

## Classes and views

Component classes and views are renamed. This matters if your config, your own classes or your views refer to them:

| 1.x                                                     | 2.0                                                                 |
|---------------------------------------------------------|---------------------------------------------------------------------|
| `Bjnstnkvc\MailComponents\View\Components\Mail\Button`  | `Bjnstnkvc\MailComponents\Components\Button\View\Components\Button` |
| `Bjnstnkvc\MailComponents\View\Components\Mail\NewLine` | `Bjnstnkvc\MailComponents\Components\Spacer\View\Components\Spacer` |
| `mail-components::mail.button`                          | `mail-components::button`                                           |
| `mail-components::mail.new-line`                        | `mail-components::spacer`                                           |

Every other component follows the same pattern, e.g. `Table` becomes
`Bjnstnkvc\MailComponents\Components\Table\View\Components\Table` and `mail-components::table`.

Each class takes its attributes as promoted constructor parameters, with Laravel's `#[Config]` attribute on those the
config file sets. Classes extending a component need their constructors updated, and code building a component should
use `Button::resolve([...])` instead of `new Button(...)`, so the config applies.

## Components

### Every component

- Switches bound to `false`, such as `:show="false"` or `:row-index="false"`, turn the option off instead of falling
  back to the config.
- Attributes bound to `null`, or left empty, take their value from the config like ones left out, unless they can be
  empty, such as the Footer's details.
- Attributes such as `id`, `class` and `style` reach the component's table instead of being dropped.
- Text in attributes, such as the Hero's `title`, is escaped, so HTML in it shows as written. Use the slots for HTML.
  Values passed with `{{ }}` are escaped only once, so `&` and quotes in them no longer show as `&amp;` or break links.

### Layout

- `is-markdown` is removed. See [Markdown emails](#markdown-emails).
- `font-family` defaults to the theme's `font`, and `font` to `layout.font_link`, which is empty, so no web font loads
  until you set one.

### Header

- Without a `logo`, the Header shows your app's name, linked to your app, instead of a placeholder logo from
  `via.placeholder.com`, which no longer exists. Set `logo` or `header.logo` to show yours.
- The logo keeps the proportions of its image and shrinks to fit narrow screens, so `height` applies in classic Outlook
  only. `width` and `height` take whole numbers, and `0` is kept instead of falling back to the config.
- An empty `app-url` leaves out the link.

### Footer

- An empty attribute, such as `email=""`, leaves that detail out instead of falling back to the config.
- The address links to a Google Maps search for the whole address, and the phone link keeps a leading `+`.

### Spacer

New Line is now called Spacer, as it adds vertical space:

```blade
<x-email::spacer height="32" />
```

- `as-table` is removed, as the Spacer always renders its own table and works anywhere.
- A `height` of `0` adds no space instead of falling back to the config. `height` takes whole numbers, so `"32px"` is an
  error.

### Image

- Without a `width`, the image is as wide as the email, or `image.width`, instead of the size of its file. As a
  section of its own, it is capped at 568 pixels to fit the padding, and otherwise at 600.
- `width="auto"` is an error, and `width` and `height` take whole numbers only. The image keeps its proportions in every
  client but classic Outlook, which uses `height` as given.

### Grid

- `columns` takes `1` to `4`, and any other number is an error instead of leaving columns out.
- Text in `one`, `two`, `three` and `four` shows as written. Use the slots for HTML.

### Hero

- Text on the background takes a color that is easy to read on it, such as the theme's `primary_text` on `primary`,
  instead of always the Layout's text color.
- `title`, `subtitle` and `button` show as written. Use the slots for HTML.
- `height` takes whole numbers only.

### Table

- `columns` is renamed to `rows`, as it holds the rows. A `columns` left behind lands on the table as an HTML attribute,
  or fails when it is an array:

```blade
<x-email::table
    headers="First Name, Last Name, Email"
    rows="1:John|Doe|john@example.com, 2:Jane|Doe|jane@example.com"
/>
```

- Rows split on their first colon only, so values with a colon, such as times and addresses, show in full.
- Text takes a color that is easy to read on the table's background and on its header's.
- A Table with no headers and no rows renders nothing, and one with rows but no headers leaves out the header row.

### Button

- `title` is plain text, also when it comes from the Hero's `button`. Use the slot for HTML.
- `width`, `height` and `radius` take whole numbers only, also in the config file, and a `width` or `height` of `0` is
  kept instead of falling back to the config.
- A `url` of `null` is an error instead of a button that opens nothing.
- The Button renders a table around its link, so buttons next to each other stack. Use the [Grid][grid] to place them
  side by side.
- Buttons without a `color` use the theme's `primary`, which is black by default.

## Everything else

The [changelog](../CHANGELOG.md) lists every change in 2.0, including the new features: dark mode, classic Outlook
support, preview text, plain-text versions, translations and support for screen readers.

[grid]: ../src/Components/Grid/docs/README.md
