# Footer

The Footer component closes an email with your contact details, each linked so readers can write, find or call you, and
a copyright line. Text and HTML of your own can come first.

| Light                                                     | Dark                                                    |
|-----------------------------------------------------------|---------------------------------------------------------|
| ![A footer with contact details, light](images/light.png) | ![A footer with contact details, dark](images/dark.png) |

## Usage

Place it last in the Layout:

```blade
<x-email::layout>
    <x-email::content>
        <p>Lorem ipsum dolor sit amet.</p>
    </x-email::content>

    <x-email::footer
        email="john@example.com"
        address="123 Main Street"
        city="Rome"
        country="Italy"
        phone="+1 555 0100"
    />
</x-email::layout>
```

Each part renders inside a [Content](../../Content/docs/README.md), with a [Spacer](../../Spacer/docs/README.md) around
them:

```html
<a class="footer__link" href="mailto:john@example.com" style="color: inherit; text-decoration: none;">john@example.com</a>
```

```html
<a class="footer__link" href="https://www.google.com/maps/search/?api=1&amp;query=123%20Main%20Street%2C%20Rome%2C%20Italy" style="color: inherit; text-decoration: none;">123 Main Street, Rome, Italy</a>
<span aria-hidden="true">•</span>
<a class="footer__link" href="tel:+15550100" dir="ltr" style="color: inherit; text-decoration: none;">+1 555 0100</a>
```

Details you leave out are not shown, and a footer without any shows only the copyright line.

## Attributes

| Attribute        | Default                        | Description                                             |
|------------------|--------------------------------|---------------------------------------------------------|
| `email`          | `footer.email` config          | Email address readers can write to.                     |
| `country`        | `footer.country` config        | Country, last in the address.                           |
| `state`          | `footer.state` config          | State, after the zip code.                              |
| `city`           | `footer.city` config           | City, after the street address.                         |
| `address`        | `footer.address` config        | Street address, first in the address.                   |
| `zip`            | `footer.zip` config            | Zip code, after the city.                               |
| `phone`          | `footer.phone` config          | Phone number, shown as written.                         |
| `show`           | `footer.show` config           | Whether the footer shows, as `true` or `false`.         |
| `show-copyright` | `footer.show_copyright` config | Whether the copyright line shows, as `true` or `false`. |

An empty attribute, such as `email=""`, leaves that detail out, even when the config has one. Every other attribute, such
as `id`, `class` or `style`, goes on the table.

The config values live in `mail_components.php`, so every email shows the same details without repeating them:

```php
'footer' => [
    'show' => true,
    'show_copyright' => true,
    'email' => null,
    'address' => null,
    'city' => null,
    'state' => null,
    'zip' => null,
    'country' => null,
    'phone' => null,
],
```

## Address

The address joins the parts you set with commas, in the order `address`, `city`, `zip`, `state` and `country`, such as
`123 Main Street, Rome, 00100, Lazio, Italy`. It links to a Google Maps search for the same text.

## Phone

The number shows as you write it, and its link keeps only the digits and a leading `+`, so `+1 (555) 010-0` dials
`+15550100`. Write it with the country code so readers abroad can call it too. It stays left to right in emails written
from right to left. A dot separates it from the address, which screen readers skip.

## Content

The slot comes first, in a Content of its own, with the same space between it and the details as around them:

```blade
<x-email::footer email="john@example.com">
    <p style="margin: 0;">Lorem ipsum dolor sit amet.</p>
</x-email::footer>
```

Turn the copyright line off with `show-copyright="false"`, or the whole footer with `show="false"`. Both also take
`:show-copyright="false"` and `:show="false"`. Set the config's `show` or `show_copyright` to `false` to leave them out
of every Footer.

## Dark mode

The details, their links and the slot take the email's text color, which turns light in dark mode. In classic Outlook,
which colors links on its own, the links get the text color too. See [Dark mode](../../../../docs/theming.md#dark-mode)
for the palette.

## Plain text

In the plain-text version, the footer is the slot, the email address, the address and phone on one line, and the
copyright line, each in a paragraph of its own:

```text
john@example.com

123 Main Street, Rome, Italy • +1 555 0100

Copyright © 2026 Laravel. All rights reserved.
```

See [Plain text](../../../../docs/writing-emails.md#plain-text) for how the version is made.

## Accessibility

Screen readers announce each detail as a link named after its text, and skip the dot between the address and phone.
The copyright line reads "Copyright © 2026 Laravel. All rights reserved.", with the current year and your app's name.
Change or translate it in the `footer.php` [translations](../../../../docs/configuration.md#translations).
