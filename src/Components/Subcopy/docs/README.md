# Subcopy

The Subcopy component is a section for small print, such as the address of a link in case its button doesn't work. Its
text is smaller than the rest of the email, centered, and has room above and below it.

| Light                                             | Dark                                            |
|---------------------------------------------------|-------------------------------------------------|
| ![A subcopy with a link, light](images/light.png) | ![A subcopy with a link, dark](images/dark.png) |

## Usage

Place it in the Layout, after the content it belongs to:

```blade
<x-email::layout>
    <x-email::content background="surface">
        <p>Please verify your email address.</p>
        <x-email::button url="https://example.com/verify">Verify Email Address</x-email::button>
    </x-email::content>

    <x-email::subcopy>
        <p>If the button doesn't work, copy this address into your browser: https://example.com/verify</p>
    </x-email::subcopy>
</x-email::layout>
```

The Subcopy renders, with its font family and the [Spacer](../../Spacer/docs/README.md) markup shortened:

```html
<table class="subcopy" style="width: 100%; table-layout: fixed; background-color: transparent; font-size: 12px;" role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
    <tr>
        <td>
            <table ...>...</table>
        </td>
    </tr>
    <tr>
        <td class="subcopy__content" align="center" valign="top" style="padding: 8px 16px; font-family: Segoe UI, ..., sans-serif; line-height: 1.6; word-break: break-word;">
            <p>If the button doesn't work, copy this address into your browser: https://example.com/verify</p>
        </td>
    </tr>
    <tr>
        <td>
            <table ...>...</table>
        </td>
    </tr>
</table>
```

It is as wide as whatever it is in, so it fills the whole email directly in the Layout. A Spacer above and below the text
keeps it apart from the sections around it, and takes its height from the `spacer.height` config.

## Attributes

| Attribute    | Default                     | Description                                         |
|--------------|-----------------------------|-----------------------------------------------------|
| `background` | `subcopy.background` config | Background, as a theme color's name or a CSS color. |

Every other attribute, such as `id`, `class` or `style`, goes on the table.

The config value lives in `mail_components.php`:

```php
'subcopy' => [
    'background' => 'transparent',
],
```

## Text

Text is 12px large and centered. Change the size with `style`:

```blade
<x-email::subcopy style="font-size: 14px;">
    <p>Lorem ipsum dolor sit amet.</p>
</x-email::subcopy>
```

To align text to a side, set it on your own HTML, as the alignment of the section itself stays centered:

```blade
<x-email::subcopy>
    <p style="text-align: left;">Lorem ipsum dolor sit amet.</p>
</x-email::subcopy>
```

A link or word too long for one line, such as the address of a page, breaks instead of stretching the email on phones.
Links keep the color each email client gives them, which can be hard to read in dark mode. Give them the text color with
`style="color: inherit;"`:

```blade
<x-email::subcopy>
    <p>Copy this address into your browser: <a href="https://example.com/verify" style="color: inherit;">https://example.com/verify</a></p>
</x-email::subcopy>
```

## Dark mode

Without a background, the color behind the Subcopy shows in both modes. The name of a
[theme](../../../../docs/theming.md) color, such as `surface`, turns dark with the email, and the text inside turns
light. A color of its own, such as `#fef3c7`, stays the same and keeps its dark text. See
[Dark mode](../../../../docs/theming.md#dark-mode) for the palette.

## Plain text

In the plain-text version, the subcopy is a block of its own, with an empty line before and after it. Paragraphs and
links inside are turned into text too. See [Plain text](../../../../docs/writing-emails.md#plain-text) for how the
version is made.

## Accessibility

Screen readers skip the table and the space around the text, and read only what is inside. Small text is harder to
read, so keep what readers need to act on in the content above it, and check that text is easy to read on a background
of your own.
