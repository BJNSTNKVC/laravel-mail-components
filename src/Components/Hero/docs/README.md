# Hero

The Hero component is the large banner at the top of an email: a heading, a line of text and a button, centered on a
background color or image. It keeps its height however short the text is, and grows when the text needs more room.

| Light                                                          | Dark                                                         |
|----------------------------------------------------------------|--------------------------------------------------------------|
| ![A hero with a heading and a button, light](images/light.png) | ![A hero with a heading and a button, dark](images/dark.png) |

## Usage

Place it in the Layout, usually right after the Header:

```blade
<x-email::layout>
    <x-email::header />

    <x-email::hero
        background="surface"
        title="Welcome, John Doe"
        subtitle="Lorem ipsum dolor sit amet."
        button="Get started"
        button-url="https://example.com/start"
    />
</x-email::layout>
```

The Hero renders, with its font family, the [Spacer](../../Spacer/docs/README.md) and the
[Button](../../Button/docs/README.md) markup shortened:

```html
<table class="hero dark-bg-surface" style="width: 100%; table-layout: fixed; height: 400px; background-color: #ffffff; font-size: 16px;" role="presentation" width="100%" height="400" cellpadding="0" cellspacing="0" border="0" bgcolor="#ffffff">
    <tr>
        <td align="center" valign="middle" height="400">
            <table ...>...</table>
            <table class="hero__container dark-text-text" role="presentation" width="75%" cellpadding="0" cellspacing="0" border="0" style="width: 75%; color: #000000;">
                <tr>
                    <td class="hero__title" align="center" style="padding: 0 16px; font-family: Segoe UI, ..., sans-serif; line-height: 1.6; word-break: break-word;">
                        <h1 style="margin: 0; font-size: 32px; font-weight: 700; line-height: 1.25;">Welcome, John Doe</h1>
                    </td>
                </tr>
                <tr>
                    <td>
                        <table ...>...</table>
                    </td>
                </tr>
                <tr>
                    <td class="hero__subtitle" align="center" style="padding: 0 16px; font-family: Segoe UI, ..., sans-serif; line-height: 1.6; word-break: break-word;">
                        <p style="margin: 0;">Lorem ipsum dolor sit amet.</p>
                    </td>
                </tr>
                <tr>
                    <td>
                        <table ...>...</table>
                    </td>
                </tr>
                <tr>
                    <td class="hero__button" align="center" style="padding: 0 16px; font-family: Segoe UI, ..., sans-serif; line-height: 1.6;">
                        <table ...>...</table>
                    </td>
                </tr>
            </table>
            <table ...>...</table>
        </td>
    </tr>
</table>
```

It is as wide as whatever it is in, so it fills the whole email directly in the Layout. Its text sits in the middle
three quarters of that width.

## Attributes

| Attribute    | Default                  | Description                                                   |
|--------------|--------------------------|---------------------------------------------------------------|
| `background` | `hero.background` config | Background, as a theme color's name, a CSS color or an image. |
| `height`     | `hero.height` config     | Smallest height in pixels, as a whole number.                 |
| `title`      | none                     | Heading text, in place of the `title` slot.                   |
| `subtitle`   | none                     | Text below the heading, in place of the `subtitle` slot.      |
| `button`     | none                     | Text of the button, in place of the `button` slot.            |
| `button-url` | none                     | Address the button opens. Needed with `button`.               |

Every other attribute, such as `id`, `class` or `style`, goes on the table.

The config values live in `mail_components.php`:

```php
'hero' => [
    'background' => 'transparent',
    'height' => 400,
],
```

## Background

A color is the name of a [theme](../../../../docs/theming.md) color, such as `surface` or `primary`, or any CSS color,
such as `#1e3a8a` or `rgb(30, 58, 138)`. The text takes a color that is easy to read on it: the theme's text color
named after the background when there is one, such as `primary_text` on `primary`, or else the Layout's text color, or
black or white when that one is too hard to read.

```blade
<x-email::hero background="primary" title="Welcome, John Doe" />
```

An address turns the background into an image instead. It covers the whole Hero, centered, and is cropped where its
shape differs from the Hero's. Use a full address, such as `https://example.com/hero.jpg`, or `cid:` for an image
embedded in the email:

```blade
<x-email::hero background="https://example.com/hero.jpg" height="300" title="Welcome, John Doe" />
```

Until the image loads, and in clients that block images, the Layout's background shows behind the text. Text over an
image keeps the Layout's text color, so pick a light image, or give your own HTML a color in a slot:

```blade
<x-email::hero background="https://example.com/night.jpg">
    <x-slot:title>
        <h1 style="margin: 0; color: #ffffff;">Welcome, John Doe</h1>
    </x-slot:title>
</x-email::hero>
```

## Height

`height` is the Hero's smallest height, `400` pixels by default, and its text is centered within it. Longer text makes
the Hero taller instead of being cut off, and a `height` of `0` makes it only as tall as its text:

```blade
<x-email::hero height="0" title="Welcome, John Doe" />
```

A [Spacer](../../Spacer/docs/README.md) above and below the text keeps it apart from the edges, and another one sits
between the title, subtitle and button. They take their height from the `spacer.height` config.

## Text

The `title` is a 32px bold heading, an `<h1>`, and the `subtitle` a paragraph of 16px text. Both are escaped, so HTML
in them shows as written. For HTML of your own, such as a list or another heading, use slots of the same names:

```blade
<x-email::hero background="surface">
    <x-slot:title>
        <h2 style="margin: 0;">Lorem ipsum</h2>
    </x-slot:title>

    <x-slot:subtitle>
        <ol>
            <li>Lorem ipsum</li>
            <li>Dolor sit amet</li>
        </ol>
    </x-slot:subtitle>
</x-email::hero>
```

A slot renders as it is, so a `title` slot has to bring its own heading. Parts left out, or empty, leave no space behind.

Text is centered and breaks long words and links. Links keep the color each email client gives them, which can be hard
to read on a background or in dark mode. Give them the text color with `style="color: inherit;"`.

## Button

`button` and `button-url` render a [Button](../../Button/docs/README.md) below the text, in the colors of its config:

```blade
<x-email::hero title="Welcome, John Doe" button="Get started" button-url="https://example.com/start" />
```

A Button without `button-url` is an error. For a button in another color or size, put it in the `button` slot:

```blade
<x-email::hero background="primary" title="Welcome, John Doe">
    <x-slot:button>
        <x-email::button url="https://example.com/start" color="white">Get started</x-email::button>
    </x-slot:button>
</x-email::hero>
```

On a background in the theme's `primary` color, a button in the same color barely shows, so pick another one there.

## Phones

Below 576px, the text fills the whole width of the screen, keeping 16px on both sides. The Hero keeps its height.

## Classic Outlook

Classic Outlook for Windows shows background images only inside a shape, so the Hero draws one around its text. The
shape is always 600px wide, the width of the email, so place a Hero with an image directly in the Layout, not inside
another component. Outlook can't show a shape inside another, so a button over an image has square corners there.
Colors behind the text work as everywhere else.

## Dark mode

Without a background, the color behind the Hero shows in both modes. A theme color turns dark with the email, along
with the text on it. A color of its own, such as `#1e3a8a`, stays the same and keeps its readable text. An image stays
as it is, with the Layout's light background behind it and the Layout's light text color, so the text stays readable
on images made for light mode. See [Dark mode](../../../../docs/theming.md#dark-mode) for the palette.

## Plain text

In the plain-text version, the title, the subtitle and the button are blocks of their own, one below the other, with
the button's text followed by its address. The background is left out. See
[Plain text](../../../../docs/writing-emails.md#plain-text) for how the version is made.

## Accessibility

Screen readers skip the tables and the space in the Hero, and read the title as the email's main heading, then the
subtitle and the button. Use the `title` attribute once per email, as a second Hero gives a second main heading. The
background image is decoration, so put anything readers need in the text, and check that the text is easy to read on
it.
