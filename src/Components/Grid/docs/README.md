# Grid

The Grid component places up to four columns side by side, such as features, products or buttons. Each column takes an
equal share of the width, and on phones the columns stack below each other, so nothing gets too narrow to read.

| Light                                                               | Dark                                                              |
|---------------------------------------------------------------------|-------------------------------------------------------------------|
| ![Three columns of text above two buttons, light](images/light.png) | ![Three columns of text above two buttons, dark](images/dark.png) |

## Usage

Place it in the Layout, with the content of each column in a slot:

```blade
<x-email::layout>
    <x-email::grid columns="2" background="surface">
        <x-slot:one>
            <h2>Lorem ipsum</h2>
            <p>Dolor sit amet, consectetur adipiscing elit.</p>
        </x-slot:one>
        <x-slot:two>
            <h2>Dolor sit</h2>
            <p>Sed do eiusmod tempor incididunt ut labore.</p>
        </x-slot:two>
    </x-email::grid>
</x-email::layout>
```

Plain text can go in attributes instead:

```blade
<x-email::grid columns="2" one="Lorem ipsum dolor sit amet." two="Consectetur adipiscing elit." />
```

That one renders, with its font family and the [Spacer](../../Spacer/docs/README.md) markup shortened:

```html
<table class="grid grid-col-2" style="width: 100%; table-layout: fixed; background-color: transparent; font-size: 16px;" role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
    <tr>
        <td class="grid__space" colspan="2">
            <table ...>...</table>
        </td>
    </tr>
    <tr>
        <td class="grid__column" style="width: 50%; padding: 0 8px; font-family: Segoe UI, ..., sans-serif; line-height: 1.6; word-break: break-word;" width="50%" align="center" valign="top">
            Lorem ipsum dolor sit amet.
        </td>
        <td class="grid__column" style="width: 50%; padding: 0 8px; font-family: Segoe UI, ..., sans-serif; line-height: 1.6; word-break: break-word;" width="50%" align="center" valign="top">
            Consectetur adipiscing elit.
        </td>
    </tr>
    <tr>
        <td class="grid__space" colspan="2">
            <table ...>...</table>
        </td>
    </tr>
</table>
```

It is as wide as whatever it is in, so it fills the whole email directly in the Layout. The columns are cells of one
table, so classic Outlook keeps them side by side too.

## Attributes

| Attribute    | Default                  | Description                                                         |
|--------------|--------------------------|---------------------------------------------------------------------|
| `background` | `grid.background` config | Background, as a theme color's name or a CSS color.                 |
| `columns`    | `1`                      | Number of columns, from `1` to `4`.                                 |
| `spacing`    | `grid.spacing` config    | Space around the columns: `top`, `bottom`, `top, bottom` or `none`. |
| `one`        | none                     | Text of the first column, in place of the slot.                     |
| `two`        | none                     | Text of the second column.                                          |
| `three`      | none                     | Text of the third column.                                           |
| `four`       | none                     | Text of the fourth column.                                          |

Every other attribute, such as `id`, `class` or `style`, goes on the table.

The config values live in `mail_components.php`:

```php
'grid' => [
    'background' => 'transparent',
    'spacing' => 'top, bottom',
],
```

## Columns

`columns` sets how many columns render, and each one is as wide as the others: half the width for two, a third for
three and a quarter for four. Any other number, such as `5`, is an error. Columns beyond that number are left out, and a
column without content stays empty, so the others keep their width.

The first column is the `one` slot or attribute, or the Grid's own slot when neither is given:

```blade
<x-email::grid>
    <p>Lorem ipsum dolor sit amet.</p>
</x-email::grid>
```

Text in an attribute is escaped, so HTML in it shows as written. Use a slot for HTML and other components, such as
buttons next to each other:

```blade
<x-email::grid columns="2">
    <x-slot:one>
        <x-email::button url="https://example.com/accept">Accept</x-email::button>
    </x-slot:one>
    <x-slot:two>
        <x-email::button url="https://example.com/decline" color="grey">Decline</x-email::button>
    </x-slot:two>
</x-email::grid>
```

Attributes on a slot go on its column, so one column can have a style or alignment of its own:

```blade
<x-email::grid columns="2">
    <x-slot:one>
        <x-email::image src="https://example.com/icon.png" alt="Freddie waving" width="120" as-section="false" />
    </x-slot:one>
    <x-slot:two align="left" style="font-size: 14px;">
        <p>Lorem ipsum dolor sit amet.</p>
    </x-slot:two>
</x-email::grid>
```

Columns keep 8px of space on both sides, so two next to each other are 16px apart.

## Spacing

A [Spacer](../../Spacer/docs/README.md) above and below the columns keeps the Grid apart from the sections around it, and
takes its height from the `spacer.height` config. Set `spacing` to keep only one of them, or none:

```blade
<x-email::grid columns="2" spacing="none" one="Lorem ipsum" two="Dolor sit amet" />
```

## Phones

Below 576px, the columns stack below each other and fill the width of the screen, with 16px between them. Four columns
turn into two rows of two from 414px, and stack below that. Classic Outlook only runs on desktops, so it keeps the
columns side by side.

## Text

Text is 16px large and centered. Change the size of every column with `style`, or of one column with `style` on its
slot:

```blade
<x-email::grid columns="2" style="font-size: 14px;" one="Lorem ipsum" two="Dolor sit amet" />
```

To align text to a side, set `align` on the slot, or `text-align` on your own HTML:

```blade
<x-email::grid columns="2">
    <x-slot:one align="left">Lorem ipsum</x-slot:one>
    <x-slot:two>
        <p style="text-align: left;">Dolor sit amet</p>
    </x-slot:two>
</x-email::grid>
```

A link or word too long for its column, such as the address of a page, breaks instead of stretching the email. Links
keep the color each email client gives them, which can be hard to read in dark mode. Give them the text color with
`style="color: inherit;"`.

## Dark mode

Without a background, the color behind the Grid shows in both modes. The name of a
[theme](../../../../docs/theming.md) color, such as `surface`, turns dark with the email, and the text inside turns
light. A color of its own, such as `#fef3c7`, stays the same and keeps its dark text. See
[Dark mode](../../../../docs/theming.md#dark-mode) for the palette.

## Plain text

In the plain-text version, each column is a block of its own, one below the other, with an empty line between them.
Empty columns leave nothing. See [Plain text](../../../../docs/writing-emails.md#plain-text) for how the version is
made.

## Accessibility

Screen readers skip the table and the space around the columns, and read the columns in order, first to last. Phones
stack them in that order too, so put what readers should see first in the first column. Start a column with a heading,
such as `<h2>`, when it is a topic of its own, and check that text is easy to read on a background of your own.
