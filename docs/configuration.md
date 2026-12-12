# Configuration

Publish the config file with:

```bash
php artisan vendor:publish --provider="Bjnstnkvc\MailComponents\MailComponentsServiceProvider" --tag=mail-config
```

This copies `mail_components.php` to your `config` directory. `php artisan mail-components:install` and
`php artisan mail-components:publish` publish it too when your app doesn't have it. Most values set a default that a
component's own attribute overrides, so the config decides how emails look across your app and an attribute changes a
single component.

## Values

| Value           | Default        | Description                                                                      |
|-----------------|----------------|----------------------------------------------------------------------------------|
| `components`    | Every one      | Components to register, keyed by tag name. Leave one out to skip it.             |
| `prefix`        | `email`        | Prefix of the component tags, as in `<x-email::button>`.                         |
| `separator`     | `::`           | Separator between the prefix and the name, `-` giving `<x-email-button>`.        |
| `dark_mode`     | `true`         | Whether emails switch to the theme's dark colors. See [Dark mode][dark].         |
| `plain_text`    | `true`         | Whether emails are sent with a plain-text version. See [Plain text][text].       |
| `notifications` | `false`        | Whether notifications use the components. See [Notification template][markdown]. |
| `theme`         | Black on white | Colors, font and corners of every component. See [Theming][theming].             |
| `layout`        | Per component  | Web font link, background and text color of the [Layout][layout].                |
| `header`        | Per component  | Logo, its size and address, and whether the [Header][header] shows.              |
| `footer`        | Per component  | Contact details, and whether the [Footer][footer] and its copyright line show.   |
| `content`       | Per component  | Background of the [Content][content].                                            |
| `grid`          | Per component  | Background and spacing of the [Grid][grid].                                      |
| `hero`          | Per component  | Background and smallest height of the [Hero][hero].                              |
| `subcopy`       | Per component  | Background of the [Subcopy][subcopy].                                            |
| `table`         | Per component  | Row numbers and colors of the [Table][table].                                    |
| `image`         | Per component  | Width, and whether the [Image][image] is responsive and a section of its own.    |
| `button`        | Per component  | Size and color of the [Button][button].                                          |
| `spacer`        | Per component  | Height and background of the [Spacer][spacer].                                   |

Each component's docs list its values and the attributes that override them.

> **Note:** If your app caches its config, run `php artisan config:clear` after you change it.

[dark]: theming.md#dark-mode
[text]: writing-emails.md#plain-text
[markdown]: markdown.md#notification-template
[theming]: theming.md
[layout]: ../src/Components/Layout/docs/README.md
[header]: ../src/Components/Header/docs/README.md
[footer]: ../src/Components/Footer/docs/README.md
[content]: ../src/Components/Content/docs/README.md
[grid]: ../src/Components/Grid/docs/README.md
[hero]: ../src/Components/Hero/docs/README.md
[subcopy]: ../src/Components/Subcopy/docs/README.md
[table]: ../src/Components/Table/docs/README.md
[image]: ../src/Components/Image/docs/README.md
[button]: ../src/Components/Button/docs/README.md
[spacer]: ../src/Components/Spacer/docs/README.md

## Tags

Tags start with `email::` by default, as in `<x-email::button>`. Change the `prefix` and `separator` to name them
otherwise, e.g. `'prefix' => 'brand'` and `'separator' => '-'` for `<x-brand-button>`. Run `php artisan view:clear`
afterwards, so emails compiled before pick up the new tags.

Tags starting with `mail::` belong to Laravel's own markdown emails and notifications, so a prefix and separator that
form `mail::` fall back to `email::`.

## Translations

Text the components write on their own, such as the copyright line in the Footer, comes from translation files.
Publish them with:

```bash
php artisan vendor:publish --provider="Bjnstnkvc\MailComponents\MailComponentsServiceProvider" --tag=mail-lang
```

This copies them to `lang/vendor/mail-components`, where you can change the English text or add a folder for each
language your app uses, e.g. `lang/vendor/mail-components/es/footer.php`:

```php
return [
    'copyright' => '© :year :app. Todos los derechos reservados.',
];
```

| File         | Key         | English                                        |
|--------------|-------------|------------------------------------------------|
| `footer.php` | `copyright` | `Copyright © :year :app. All rights reserved.` |
| `header.php` | `logo`      | `:app logo`                                    |

`:year` is the current year and `:app` your app's name. The `logo` line describes the logo to screen readers, and shows
when images are blocked.

The text follows your app's locale, or the one a Mailable is sent in with the `locale` method, in the HTML and
plain-text versions alike. Languages without a translation use your app's fallback locale, then English.

The [notification template](markdown.md#notification-template) uses Laravel's own lines instead, so it follows the
translations your app has for Laravel's notifications.
