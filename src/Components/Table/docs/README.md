# Table

The Table component shows rows of data under a header row, such as the items of an order or a list of users. Its data
can be written as text, given as arrays or taken from a collection of models.

| Light                                            | Dark                                           |
|--------------------------------------------------|------------------------------------------------|
| ![A table of two users, light](images/light.png) | ![A table of two users, dark](images/dark.png) |

## Usage

Place it in the Layout, between other components:

```blade
<x-email::layout>
    <x-email::header />

    <x-email::table
        headers="First name, Last name, Email"
        rows="1:John|Doe|john@example.com, 2:Jane|Doe|jane@example.com"
    />
</x-email::layout>
```

The Table renders, with its font family and the [Spacer](../../Spacer/docs/README.md) markup shortened and only the
first row shown:

```html
<table class="table" style="width: 100%; table-layout: fixed;" role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
    <tr>
        <td>
            <table ...>...</table>
        </td>
    </tr>
    <tr>
        <td class="table__body" align="center" valign="top" style="padding: 8px;">
            <div style="overflow-x: auto;">
                <table class="table__data dark-bg-surface" align="center" cellpadding="0" cellspacing="0" border="0" bgcolor="#ffffff" style="background-color: #ffffff;">
                    <thead>
                        <tr>
                            <th scope="col" class="dark-bg-muted dark-text-text dark-border-border" align="center" bgcolor="#eae9e9" style="padding: 8px 16px; font-family: Segoe UI, ..., sans-serif; font-size: 14px; line-height: 20px; white-space: nowrap; background-color: #eae9e9; color: #000000; border-bottom: 2px solid #dcdbdb;">First name</th>
                            <th ...>Last name</th>
                            <th ...>Email</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="dark-text-text dark-border-border" align="left" style="padding: 8px 16px; font-family: Segoe UI, ..., sans-serif; font-size: 14px; line-height: 20px; white-space: nowrap; color: #000000; border-bottom: 1px solid #dcdbdb;">John</td>
                            <td ...>Doe</td>
                            <td ...>john@example.com</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </td>
    </tr>
    <tr>
        <td>
            <table ...>...</table>
        </td>
    </tr>
</table>
```

The rows sit in the middle of whatever the Table is in, as wide as their text needs.

## Attributes

| Attribute           | Default                          | Description                                                 |
|---------------------|----------------------------------|-------------------------------------------------------------|
| `background`        | `table.background` config        | Background of the rows, as a theme color's name or a color. |
| `header-background` | `table.header_background` config | Background of the header row.                               |
| `border-color`      | `table.border_color` config      | Color of the lines below the header and every row.          |
| `row-index`         | `table.row_index` config         | Whether a first column numbers the rows.                    |
| `model`             | none                             | Records that replace `headers` and `rows`.                   |
| `headers`           | none                             | Headers, as a comma-separated list or an array.             |
| `rows`              | none                             | Rows, as a comma-separated list or an array of arrays.      |

Every other attribute, such as `id`, `class` or `style`, goes on the outer table.

The config values live in `mail_components.php`:

```php
'table' => [
    'row_index' => false,
    'background' => 'surface',
    'header_background' => 'muted',
    'border_color' => 'border',
],
```

## Headers

`headers` is a list separated by commas. Each header starts with a capital letter, and underscores become spaces, so
`first_name` shows as "First name":

```blade
<x-email::table headers="first_name, last_name" rows="1:John|Doe" />
```

An array works too, and is the way to use a comma in a header:

```blade
<x-email::table :headers="['Name', 'City, country']" :rows="$rows" />
```

Without headers, the Table leaves out the header row and shows only the rows.

## Rows

As text, `rows` separates rows with commas and the values in a row with `|`. Anything before the first colon names the
row and is left out, so a row can start with a number or a key of your own:

```blade
<x-email::table headers="Time, Link" rows="1:10:30|https://example.com, 2:12:00|https://example.com/lunch" />
```

The name is optional, but a value with a colon in the first cell needs one, as `10:30|Lorem` without it reads as the
row `10` with the values `30` and `Lorem`. For commas or `|` in a value, give the rows as an array instead:

```php
$rows = [
    ['John', 'Doe', 'Rome, Italy'],
    ['Jane', 'Doe', 'Madrid, Spain'],
];
```

```blade
<x-email::table headers="First name, Last name, City" :rows="$rows" />
```

Values are matched to the headers by position, and a row with fewer values than the longest one gets empty cells at
its end. Numbers and anything that turns into text, such as a date, show as text. Everything is escaped, so HTML in a
value shows as written.

## Model

`model` takes a collection of records, such as Eloquent models, or an array of arrays. Every key of the records becomes
a header, in the order they first appear, and replaces `headers` and `rows`:

```php
return (new MailMessage)->view('emails.users', [
    'users' => User::all(['first_name', 'last_name', 'email']),
]);
```

```blade
<x-email::table :model="$users" />
```

Attributes the model hides, such as `password`, stay out of the table. Pick the columns when loading the records, or
with `$users->map->only(['first_name', 'email'])`, and rename a column with `as`, such as
`User::all(['first_name', 'email_verified_at as verified'])`. A record without one of the keys gets an empty cell.

## Row index

`row-index` adds a first column, headed `#`, that numbers the rows from 1:

```blade
<x-email::table row-index="true" :model="$users" />
```

`row-index="false"` or `:row-index="false"` leaves it out, even when the config turns it on.

## Colors

`background`, `header-background` and `border-color` take the name of a [theme](../../../../docs/theming.md) color,
such as `surface`, or any CSS color, such as `#fef3c7`. `transparent` leaves the color of whatever the Table is in.

Text takes a color that is easy to read on its background: the theme's text color named after the background when
there is one, such as `primary_text` on `primary`, or else the Layout's text color, or black or white when that one is
too hard to read. The header row picks its own the same way.

```blade
<x-email::table background="#fef3c7" header-background="primary" :model="$users" />
```

## Text

Cells use 14px text with 8px of space above and below and 16px on each side. Headers are bold and centered, and values
start where a line starts, on the left, or on the right in languages such as Arabic.

Text in a cell doesn't wrap. A table wider than the space it has can be scrolled sideways in the email clients that
allow it, and widens the email in the others, so keep tables to a few short columns.

## Spacing

A [Spacer](../../Spacer/docs/README.md) above and below the rows keeps the Table apart from what is around it, plus 8px
on every side. The Spacers take their height from the `spacer.height` config.

## Phones

The Table fits the screen. Rows wider than the screen can be scrolled sideways instead of stretching the email.

## Dark mode

A theme color turns dark with the email, along with the text on it. A color of its own, such as `#fef3c7`, stays the
same and keeps its readable text. See [Dark mode](../../../../docs/theming.md#dark-mode) for the palette.

## Plain text

In the plain-text version, every row is a block of its own, with each value on its own line after its header, such as
`First name: John`. Empty values are left out, and a numbered row starts with its number, such as `#1`. See
[Plain text](../../../../docs/writing-emails.md#plain-text) for how the version is made.

## Accessibility

Headers are marked as the headers of their columns, so screen readers read each one along with its cells. The tables
around the rows and the space above and below them are skipped.
