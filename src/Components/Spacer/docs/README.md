# Spacer

The Spacer component adds vertical space between the parts of an email. Email clients treat margins and `<br>` tags
differently, so it uses a table cell with a fixed height, which is the same everywhere. With a background, it doubles as
a line or a band of color.

| Light                                          | Dark                                         |
|------------------------------------------------|----------------------------------------------|
| ![Spacers and a line, light](images/light.png) | ![Spacers and a line, dark](images/dark.png) |

## Usage

Place it between components, or between the HTML inside of one:

```blade
<x-email::layout>
    <x-email::content background="surface">
        <h1>Hello John Doe!</h1>
        <x-email::spacer height="32" />
        <x-email::button url="https://example.com">Open</x-email::button>
    </x-email::content>

    <x-email::spacer />

    <x-email::content>Lorem ipsum dolor sit amet.</x-email::content>
</x-email::layout>
```

A Spacer renders:

```html
<table style="width: 100%;" role="presentation" aria-hidden="true" width="100%" cellpadding="0" cellspacing="0" border="0">
    <tr>
        <td height="16" style="height: 16px; background-color: transparent; mso-line-height-rule: exactly; font-size: 16px; line-height: 16px;">&nbsp;</td>
    </tr>
</table>
```

It is a block of its own, so use it between paragraphs, not in the middle of one. The margins of your own headings and
paragraphs add to its height. For exact space, remove them with `style="margin: 0;"`.

The Header, Footer, Grid, Hero, Table and Subcopy components use Spacers for the space around their content, so changes
to its config or a copy of it in your app affect them too.

## Attributes

| Attribute    | Default                    | Description                                         |
|--------------|----------------------------|-----------------------------------------------------|
| `height`     | `spacer.height` config     | Height in pixels, as a whole number without a unit. |
| `background` | `spacer.background` config | Background, as a theme color's name or a CSS color. |

Every other attribute, such as `id`, `class` or `style`, goes on the table.

The config values live in `mail_components.php`:

```php
'spacer' => [
    'height' => 16,
    'background' => 'transparent',
],
```

## Lines

Give a low Spacer a background to draw a line:

```blade
<x-email::spacer height="1" background="border" />
```

It is as wide as whatever it is in, so it spans the whole email directly in the Layout, and the text inside a Content
component. Add a Spacer above and below for room around it:

```blade
<x-email::spacer />
<x-email::spacer height="1" background="border" />
<x-email::spacer />
```

## Dark mode

Without a background, the color behind the Spacer shows in both modes. The name of a
[theme](../../../../docs/theming.md) color, such as `border`, turns dark with the email. A color of its own, such as
`#fef3c7`, stays the same. See [Dark mode](../../../../docs/theming.md#dark-mode) for the palette.

## Classic Outlook

Classic Outlook for Windows makes a cell at least as tall as a line of text. The Spacer sets an exact line height there,
so a low one, such as a line of `1` pixel, keeps its height.

## Plain text

In the plain-text version, a Spacer is an empty line, whatever its `height` or `background`. Several in a row add only
one. See [Plain text](../../../../docs/writing-emails.md#plain-text) for how the version is made.

## Accessibility

Screen readers skip the Spacer, also when it shows as a line. To separate topics for everyone, start the next one with a
heading.
