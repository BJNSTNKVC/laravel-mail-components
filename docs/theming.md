# Theming

Set your brand once in the `theme` array of the [published config file](configuration.md), and every component follows
it, along with Laravel's markdown emails and notifications when they use the [package's theme](markdown.md). Values you
leave out keep their defaults.

```php
'theme' => [
    'primary' => '#4f46e5',
    'font' => 'Georgia',
    'radius' => 8,
],
```

| Value          | Styles                                                               | Default                     |
|----------------|----------------------------------------------------------------------|-----------------------------|
| `primary`      | Button background.                                                   | `#000000`                   |
| `primary_text` | Button text.                                                         | `#ffffff`                   |
| `text`         | Text of the email.                                                   | `#000000`                   |
| `background`   | Layout background.                                                   | `#f2f2f2`                   |
| `surface`      | Table and panel background, and the inside of outlined buttons.      | `#ffffff`                   |
| `muted`        | Table header and disabled button background.                         | `#eae9e9`                   |
| `border`       | Lines between table rows.                                            | `#dcdbdb`                   |
| `font`         | Font family of every component, followed by `sans-serif`.            | The reader's own font       |
| `radius`       | Button corner radius in pixels.                                      | `24`                        |
| `buttons`      | Button colors by name, each with a `background` and optional `text`. | See [Button colors][button] |
| `dark`         | The colors above in dark mode.                                       | See [Dark mode](#dark-mode) |

[button]: ../src/Components/Button/docs/README.md#colors

Every background property, in a template or in the config file, accepts the name of a theme color as well as a color of
its own, so a single component can look different and still follow your brand:

```blade
<x-email::content background="surface">
    ...
</x-email::content>
```

## Fonts

The default `font` is a list of the fonts phones and computers come with, so text looks native everywhere without
loading anything. To use a web font, name it first in `font` and set the address of its stylesheet in the Layout's
`font_link`:

```php
'theme' => [
    'font' => 'Roboto, Verdana',
],

'layout' => [
    'font_link' => 'https://fonts.googleapis.com/css2?family=Roboto&display=swap',
],
```

Many clients, such as Gmail, don't load web fonts and show the next font in the list, so follow it with one most
devices have. See [Fonts](../src/Components/Layout/docs/README.md#fonts) in the Layout docs for more.

## Dark mode

Emails switch to the theme's `dark` colors for readers in dark mode. Each color has a dark version by default, so when
you set one of your own, such as `primary`, set its dark version too:

```php
'theme' => [
    'primary' => '#4f46e5',

    'dark' => [
        'primary' => '#818cf8',
        'primary_text' => '#1e1b4b',

        'buttons' => [
            'blue' => ['background' => '#7dd3fc', 'text' => '#000000'],
        ],
    ],
],
```

| Value          | Default                                               |
|----------------|-------------------------------------------------------|
| `primary`      | `#ffffff`                                             |
| `primary_text` | `#000000`                                             |
| `text`         | `#f2f2f2`                                             |
| `background`   | `#121212`                                             |
| `surface`      | `#1e1e1e`                                             |
| `muted`        | `#2d2d2d`                                             |
| `border`       | `#404040`                                             |
| `buttons`      | `black` turns white, and `disabled` gets lighter text |

Only theme colors turn dark. A component with a background of its own, such as `background="#fef3c7"` or an image, looks
the same in both modes and keeps its dark text. So do buttons in a color without a dark version. To give a color a dark
version, add it to the theme and to `dark` under the same name, then use that name in your templates.

Your own HTML can follow the palette through the `dark-bg-<name>`, `dark-text-<name>` and `dark-border-<name>` classes,
with dashes in place of underscores, e.g. `dark-text-primary-text`:

```blade
<p class="dark-text-primary" style="color: #4f46e5;">Lorem ipsum</p>
```

Links of your own keep the color each client gives them, which can be hard to read on a dark background. Give them
`style="color: inherit;"` to take the color of the text around them.

The dark colors show in clients that support them, such as Apple Mail and Outlook on the web. Others, such as Gmail,
either keep the light colors or adjust them on their own. To send light emails only, set `dark_mode` to `false`.
