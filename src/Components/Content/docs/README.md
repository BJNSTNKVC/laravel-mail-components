# Content

The Content component is a section for text and HTML of your own. It centers what you put inside, keeps space around it,
and takes the email's font and text color. With a background, it sets the section apart from the rest of the email.

| Light                                           | Dark                                          |
|-------------------------------------------------|-----------------------------------------------|
| ![Sections of content, light](images/light.png) | ![Sections of content, dark](images/dark.png) |

## Usage

Place it in the Layout, with your HTML and other components inside:

```blade
<x-email::layout>
    <x-email::content background="surface">
        <h1>Hello John Doe!</h1>
        <p>Lorem ipsum dolor sit amet.</p>
        <x-email::button url="https://example.com">Read more</x-email::button>
    </x-email::content>

    <x-email::content>
        <p>Consectetur adipiscing elit.</p>
    </x-email::content>
</x-email::layout>
```

The second one renders, with its font family shortened:

```html
<table class="content" style="width: 100%; table-layout: fixed; background-color: transparent; font-size: 16px;" role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
    <tr>
        <td class="content__body" align="center" valign="top" style="padding: 8px 16px; font-family: Segoe UI, ..., sans-serif; line-height: 1.6; word-break: break-word;">
            <p>Consectetur adipiscing elit.</p>
        </td>
    </tr>
</table>
```

It is as wide as whatever it is in, so it fills the whole email directly in the Layout. Sections follow each other
without a gap, so add a [Spacer](../../Spacer/docs/README.md) for more room between them, or inside one.

The Header, Footer and Image components use it for their own content, so changes to its config or a copy of it in your
app affect them too.

## Attributes

| Attribute    | Default                     | Description                                         |
|--------------|-----------------------------|-----------------------------------------------------|
| `background` | `content.background` config | Background, as a theme color's name or a CSS color. |

Every other attribute, such as `id`, `class` or `style`, goes on the table.

The config value lives in `mail_components.php`:

```php
'content' => [
    'background' => 'transparent',
],
```

## Text

Text is 16px large and centered. Change the size of a whole section with `style`:

```blade
<x-email::content style="font-size: 14px;">
    <p>Lorem ipsum dolor sit amet.</p>
</x-email::content>
```

To align text to a side, set it on your own HTML, as the alignment of the section itself stays centered:

```blade
<x-email::content>
    <p style="text-align: left;">Lorem ipsum dolor sit amet.</p>
</x-email::content>
```

Headings, paragraphs and lists keep the size and margins email clients give them, which differ a little from one to the
next. Set them in a `style` attribute when they matter, e.g. `style="margin: 0;"`.

A link or word too long for one line, such as the address of a page, breaks instead of stretching the email on phones.

## Dark mode

Without a background, the color behind the Content shows in both modes. The name of a
[theme](../../../../docs/theming.md) color, such as `surface`, turns dark with the email, and the text inside turns
light. A color of its own, such as `#fef3c7`, stays the same and keeps its dark text. See
[Dark mode](../../../../docs/theming.md#dark-mode) for the palette.

## Plain text

In the plain-text version, the content is a block of its own, with an empty line before and after it. Headings,
paragraphs and links inside are turned into text too. See [Plain text](../../../../docs/writing-emails.md#plain-text)
for how the version is made.

## Accessibility

Screen readers skip the table and read only what is inside. Start a section with a heading, such as `<h2>`, so readers
can jump to it, and check that text is easy to read on a background of your own.
