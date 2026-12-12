# Header

The Header component opens an email with your logo, or your app's name when there is no logo, linked to your app. Text
and HTML of your own can follow below it.

| Light                                            | Dark                                           |
|--------------------------------------------------|------------------------------------------------|
| ![A header with a logo, light](images/light.png) | ![A header with a logo, dark](images/dark.png) |

## Usage

Place it first in the Layout:

```blade
<x-email::layout>
    <x-email::header logo="https://example.com/logo.png" width="120" height="30" />

    <x-email::content>
        <p>Lorem ipsum dolor sit amet.</p>
    </x-email::content>
</x-email::layout>
```

The logo renders inside a [Content](../../Content/docs/README.md), between two [Spacers](../../Spacer/docs/README.md):

```html
<a class="header__link" href="https://example.com" style="color: inherit; font-size: 20px; font-weight: 700; text-decoration: none;">
    <img class="logo" src="https://example.com/logo.png" alt="Laravel logo" width="120" height="30" border="0" style="display: block; width: 120px; max-width: 100%; height: auto; margin: 0 auto; border: 0;">
</a>
```

Without a `logo`, the link holds your app's name, `config('app.name')`, instead of the image.

## Attributes

| Attribute   | Default                                 | Description                                                       |
|-------------|-----------------------------------------|-------------------------------------------------------------------|
| `app-url`   | `header.app_url` config, then `app.url` | Address the logo or name opens. An empty one leaves out the link. |
| `logo`      | `header.logo` config                    | Full address of the logo image. Without one, the name shows.      |
| `width`     | `header.width` config                   | Width of the logo in pixels, as a whole number without a unit.    |
| `height`    | `header.height` config                  | Height of the logo in pixels, as a whole number without a unit.   |
| `show-logo` | `header.show` config                    | Whether the logo or name shows, as `true` or `false`.             |

Every other attribute, such as `id`, `class` or `style`, goes on the table.

The config values live in `mail_components.php`:

```php
'header' => [
    'show' => true,
    'app_url' => null,
    'logo' => null,
    'width' => 75,
    'height' => 75,
],
```

## Logo

Use the full address of an image anyone can open, such as `https://example.com/logo.png`, since the email is read away
from your app. `asset('images/logo.png')` gives one for a file in your `public` folder:

```blade
<x-email::header :logo="asset('images/logo.png')" width="120" height="30" />
```

Set `width` and `height` in the proportions of the image. Most clients keep those proportions on their own and only use
the `width`, so a logo too wide for a phone shrinks to fit. Classic Outlook uses both as given. A PNG or JPG shows in
every client; SVG does not.

## Content

The slot follows the logo, in a Content of its own, with the same space between the two as around them:

```blade
<x-email::header>
    <p style="margin: 0;">Lorem ipsum dolor sit amet.</p>
</x-email::header>
```

To show only the slot, turn the logo off with `show-logo="false"`, or `:show-logo="false"`. Set the config's `show` to
`false` to leave it out of every Header.

## Dark mode

The app's name and the slot take the email's text color, which turns light in dark mode. The logo stays as it is, so
pick one that is readable on both the light and dark background, or give it a background of its own. See
[Dark mode](../../../../docs/theming.md#dark-mode) for the palette.

## Plain text

In the plain-text version, the header is your app's name followed by the address, such as
`Laravel: https://example.com`, then the slot. See [Plain text](../../../../docs/writing-emails.md#plain-text) for how
the version is made.

## Accessibility

Screen readers announce the logo as a link named after its `alt`, "Laravel logo", which also shows when images are
blocked. Change that text in the `header.php` [translations](../../../../docs/configuration.md#translations).
