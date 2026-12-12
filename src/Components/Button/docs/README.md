# Button

The Button component is a link that looks like a button. It keeps its size, color and rounded corners in every email
client, classic Outlook included, and follows the colors of your theme.

| Light                                                   | Dark                                                  |
|---------------------------------------------------------|-------------------------------------------------------|
| ![Buttons in different colors, light](images/light.png) | ![Buttons in different colors, dark](images/dark.png) |

## Usage

Give it an address and a label:

```blade
<x-email::layout>
    <x-email::content>
        <p>Lorem ipsum dolor sit amet.</p>
        <x-email::button url="https://example.com">Open</x-email::button>
    </x-email::content>
</x-email::layout>
```

The button renders, with its font family shortened and the markup for classic Outlook left out:

```html
<table role="presentation" cellpadding="0" cellspacing="0" border="0" style="border-collapse: separate;">
    <tr>
        <td class="dark-bg-primary dark-border-primary" align="center" valign="middle" width="200" height="40" bgcolor="#000000" style="width: 200px; height: 40px; background-color: #000000; border: 2px solid #000000; border-radius: 24px;">
            <a class="button btn-primary dark-text-primary-text" style="display: block; padding: 8px 10px; font-family: Segoe UI, ..., sans-serif; font-size: 16px; font-weight: 700; line-height: 24px; color: #ffffff; text-decoration: none; word-break: normal;" rel="noopener" target="_blank" href="https://example.com">
                Open
            </a>
        </td>
    </tr>
</table>
```

The Hero component uses it for its own button, so changes to its config or a copy of it in your app affect that one too.

## Attributes

| Attribute    | Default                          | Description                                                       |
|--------------|----------------------------------|-------------------------------------------------------------------|
| `url`        | Required                         | Full address the button opens, such as `https://example.com`.     |
| `title`      | None                             | Label of a button without a slot.                                 |
| `width`      | `button.width` config            | Width in pixels, as a whole number without a unit.                |
| `height`     | `button.height` config           | Height in pixels, as a whole number without a unit.               |
| `color`      | `button.color` config            | Name of a button color, with `-t` for an outline, or a CSS color. |
| `text-color` | The one that goes with the color | Color of the label, as a theme color's name or a CSS color.       |
| `radius`     | `theme.radius` config            | Corner radius in pixels, where `0` gives square corners.          |

Every other attribute, such as `id`, `class` or `style`, goes on the link. It opens in a new tab, which `target="_self"`
changes.

The config values live in `mail_components.php`:

```php
'button' => [
    'width' => 200,
    'height' => 40,
    'color' => 'primary',
],
```

## Label

A short label can go in `title`. It is plain text, so HTML in it shows as written. Use the slot for HTML of your own:

```blade
<x-email::button url="https://example.com" title="Open" />

<x-email::button url="https://example.com">
    <em>Open</em>
</x-email::button>
```

With both, the slot is shown.

## Size and place

The `width` and `height` are the space inside the button's 2px border. A label longer than the button wraps between
words and makes it taller, so set a `width` that fits. A single word that is too long makes the button wider instead of
breaking. On screens narrower than the button, it shrinks to fit.

```blade
<x-email::button url="https://example.com" width="300" height="48">Confirm your subscription</x-email::button>
```

The button is centered in the Layout and in components such as Content. To move it to a side, wrap it in a `<div>` with
an `align` attribute, as `text-align` doesn't move it:

```blade
<div align="left">
    <x-email::button url="https://example.com">Open</x-email::button>
</div>
```

Buttons one after another stack without a gap, so add a [Spacer](../../Spacer/docs/README.md) between them. To place
them side by side, use a [Grid](../../Grid/docs/README.md).

## Colors

`color` accepts `primary`, `black`, `white`, `grey`, `blue`, `green`, `yellow`, `brown`, `orange`, `red`, `pink`,
`purple` and `disabled`. Other names show as `primary`. `disabled` only changes how the button looks, so its link still
works.

Add `-t` to a name for an outlined button. Its inside has the theme's `surface` color, and its label the color of the
outline, unless that is too pale to read, as with `yellow-t`:

```blade
<x-email::button url="https://example.com" color="blue">Open</x-email::button>
<x-email::button url="https://example.com" color="blue-t">Open</x-email::button>
```

Change these colors or add your own in the [theme](../../../../docs/theming.md):

```php
'theme' => [
    'buttons' => [
        'accent' => ['background' => '#be185d', 'text' => '#ffffff'],
    ],
],
```

```blade
<x-email::button url="https://example.com" color="accent">Open</x-email::button>
```

For a color used only once, pass any hex, `rgb()` or `hsl()` color. Its label takes the theme's `primary_text`, or black
or white when that is hard to read on the color. Set `text-color` to choose another:

```blade
<x-email::button url="https://example.com" color="#fde68a" text-color="#78350f">Open</x-email::button>
```

## Dark mode

The `primary`, `black` and `disabled` buttons have a dark version, as do their outlines. The others, and colors of their
own, look the same in both modes. To give a button color a dark version, add it to the theme's `dark` colors under the
same name:

```php
'theme' => [
    'dark' => [
        'buttons' => [
            'accent' => ['background' => '#f9a8d4', 'text' => '#000000'],
        ],
    ],
],
```

A `text-color` of its own shows in light mode only on buttons with a dark version, as it could be hard to read on the
dark one. Use the name of a theme color to keep it in both. See [Dark mode](../../../../docs/theming.md#dark-mode) for
the palette.

## Classic Outlook

Classic Outlook for Windows ignores padding and rounded corners on links, so it gets the button as a shape of its own,
with the same address, label and colors. A few things differ there:

- The button never grows, so set a `width` and `height` that fit the whole label.
- Attributes such as `style` and `id` don't apply, as they go on the link other clients show.
- Over a Hero's background image, the corners are square, as Outlook can't show one shape inside another.

## Plain text

In the plain-text version, a button is its label followed by the address, such as `Open: https://example.com`. See
[Plain text](../../../../docs/writing-emails.md#plain-text) for how the version is made.

## Accessibility

Screen readers announce the button as a link with its label, and skip the table around it. Use a label that makes sense
on its own, such as "Verify Email Address" instead of "Click here". An image in the slot needs an `alt` text when it is
the only label.

The default colors have a contrast of at least 4.5:1 in both modes. Check colors of your own with a
[contrast checker](https://webaim.org/resources/contrastchecker/), above all when you set `text-color`.
