---
name: mail-components-development
description: Build Laravel emails with the bjnstnkvc/mail-components Blade components, including layouts, headers, footers, sections, grids, heroes, tables, images, buttons, spacers, theming, dark mode, plain text, markdown emails and notifications.
---

# Mail Components Development

## When to use this skill

Use this skill when writing or changing the view of a Mailable or notification in an app that requires
`bjnstnkvc/mail-components`, or when changing how its emails look across the app.

## Setup

- `composer require bjnstnkvc/mail-components` registers the components. They render straight away, with nothing to
  publish, build or link.
- `php artisan mail-components:install` makes Laravel's markdown emails and notifications match the components. It
  sets the markdown theme to `mail-components::theme` and turns on the notification template.
- `php artisan vendor:publish --tag=mail-config` publishes `config/mail_components.php`, and `--tag=mail-lang`
  publishes the translations to `lang/vendor/mail-components`.

## Tags

Tags are `<x-{prefix}{separator}{name}>`, `<x-email::button>` with the default `prefix` of `email` and `separator` of
`::`. Read both from `config/mail_components.php` when the app has published it. The `components` value lists the
registered components, keyed by name: `button`, `content`, `footer`, `grid`, `header`, `hero`, `image`, `layout`,
`spacer`, `subcopy` and `table`.

Tags starting with `mail::`, such as `<x-mail::button>`, belong to Laravel's markdown emails. The package never
registers them, and a prefix and separator that form `mail::` fall back to `email::`.

## Writing an email

Create a Mailable with a view of its own, and pass it what the email needs:

```bash
php artisan make:mail OrderShipped --view=mail.order-shipped
```

```php
public function __construct(public Order $order)
{
    //
}

public function content(): Content
{
    return new Content(
        view: 'mail.order-shipped',
    );
}
```

The view starts with the Layout, and the other components go inside it in the order they show:

```blade
<x-email::layout
    title="Your order"
    preview="Your order is on its way."
>
    <x-email::header />

    <x-email::content background="surface">
        <h1>Hello {{ $order->user->name }}!</h1>
        <p>Your order is on its way.</p>

        <x-email::button :url="route('orders.show', $order)">
            Track Order
        </x-email::button>
    </x-email::content>

    <x-email::subcopy>
        <p>
            If you're having trouble clicking the button, copy this address into your web browser:
            <a href="{{ route('orders.show', $order) }}" style="color: inherit;">{{ route('orders.show', $order) }}</a>
        </p>
    </x-email::subcopy>

    <x-email::footer />
</x-email::layout>
```

Every component renders a table of its own, 100% as wide as whatever it is in, so text and HTML of your own can go
between and inside them, and components nest in each other. Sections follow each other without a gap.

These apply to every component:

- Attributes a component does not define, such as `id`, `class` or `style`, go on its outer table, or on the `<img>`
  of an Image and the `<a>` of a Button.
- Colors and backgrounds take the name of a theme color, such as `surface`, `muted`, `border` or `primary`, or any hex,
  `rgb()` or `hsl()` color. `transparent` shows the color behind the component.
- `width`, `height`, `radius` and `columns` take whole numbers without a unit. `"32px"` is an error.
- Switches take `"true"` or `"false"`, or a bound value such as `:show="false"`, which turns them off instead of falling
  back to the config. An attribute left out or bound to `null` takes the config default.
- Text in attributes is escaped, so HTML in it shows as written. Use the slot of the same name for HTML.

## Layout

The base of every email. It renders the `<html>`, `<head>` and `<body>`, and centers its content in a 600px column that
shrinks on phones.

| Attribute     | Default                    | Description                                                       |
|---------------|----------------------------|-------------------------------------------------------------------|
| `background`  | `layout.background` config | Background of the email.                                          |
| `color`       | `layout.color` config      | Text color of the email.                                          |
| `title`       | The app's name             | Title of the email, which screen readers announce.                |
| `preview`     | None                       | Plain text inboxes show next to the subject.                      |
| `font`        | `layout.font_link` config  | Web font to load, as the address of its stylesheet or a `<link>`. |
| `font-family` | `theme.font` config        | Font family of the email, followed by `sans-serif`.               |
| `lang`        | The app's locale           | Language the email is written in, such as `es`.                   |
| `dir`         | The one of the language    | Direction its text is read in: `ltr` or `rtl`.                    |

- The `head` slot adds markup to the `<head>`, such as a `<style>` with media queries. Keep the main styles inline, as
  some clients ignore the `<head>`.
- `:font="false"` leaves out the web font set in the config. Follow a web font with one most devices have, e.g.
  `font-family="Roboto, Verdana"`, as Gmail and classic Outlook don't load web fonts.
- The Layout adds no space to the sides, so wrap longer text in a Content.

## Header

Your logo, or the app's name when there is no logo, linked to the app, inside a Content between two Spacers.

| Attribute   | Default                                 | Description                                                       |
|-------------|-----------------------------------------|-------------------------------------------------------------------|
| `app-url`   | `header.app_url` config, then `app.url` | Address the logo or name opens. An empty one leaves out the link. |
| `logo`      | `header.logo` config                    | Full address of the logo image. Without one, the name shows.      |
| `width`     | `header.width` config                   | Width of the logo in pixels.                                      |
| `height`    | `header.height` config                  | Height of the logo in pixels, used as given in classic Outlook.   |
| `show-logo` | `header.show` config                    | Whether the logo or name shows.                                   |

The slot follows the logo, in a Content of its own. Set `width` and `height` in the proportions of the image, and use
a PNG or JPG, as SVG doesn't show in every client.

```blade
<x-email::header
    :logo="asset('images/logo.png')"
    width="120"
    height="30"
/>
```

## Footer

Contact details, each linked so readers can write, find or call you, above a copyright line with the year and the app's
name.

| Attribute        | Default                        | Description                           |
|------------------|--------------------------------|---------------------------------------|
| `email`          | `footer.email` config          | Email address readers can write to.   |
| `country`        | `footer.country` config        | Country, last in the address.         |
| `state`          | `footer.state` config          | State, after the zip code.            |
| `city`           | `footer.city` config           | City, after the street address.       |
| `address`        | `footer.address` config        | Street address, first in the address. |
| `zip`            | `footer.zip` config            | Zip code, after the city.             |
| `phone`          | `footer.phone` config          | Phone number, shown as written.       |
| `show`           | `footer.show` config           | Whether the footer shows.             |
| `show-copyright` | `footer.show_copyright` config | Whether the copyright line shows.     |

- Set the details once in the config, so every email shows them, and use a bare `<x-email::footer />` in templates.
- An empty attribute, such as `email=""`, leaves that detail out even when the config has one.
- The address links to a Google Maps search, and the phone to a `tel:` link. The slot comes before the details.

## Content

A section for text and HTML of your own. It centers its content, keeps 8px above and below and 16px on the sides, and
uses 16px text in the email's font and color.

| Attribute    | Default                     | Description                |
|--------------|-----------------------------|----------------------------|
| `background` | `content.background` config | Background of the section. |

- Align text to a side on your own HTML, e.g. `<p style="text-align: left;">`, as the section itself stays centered.
- Change the text size of a whole section with `style="font-size: 14px;"`.
- Headings, paragraphs and lists keep the margins each client gives them, so set them with `style` when they matter.
- Start a section with a heading, such as `<h2>`, and use one `<h1>` per email.

## Grid

Up to four columns of equal width, which stack below 576px. Classic Outlook keeps them side by side.

| Attribute    | Default                  | Description                                                         |
|--------------|--------------------------|---------------------------------------------------------------------|
| `background` | `grid.background` config | Background of the grid.                                             |
| `columns`    | `1`                      | Number of columns, from `1` to `4`. Any other number is an error.   |
| `spacing`    | `grid.spacing` config    | Space around the columns: `top`, `bottom`, `top, bottom` or `none`. |
| `one`        | None                     | Text of the first column, in place of the `one` slot.               |
| `two`        | None                     | Text of the second column.                                          |
| `three`      | None                     | Text of the third column.                                           |
| `four`       | None                     | Text of the fourth column.                                          |

- The slots `one` to `four` take HTML and other components. The first column falls back to the Grid's own slot.
- `align` and `style` on a slot go on its column, e.g. `<x-slot:two align="left">`.
- Keep a space or a line break after a closing slot tag, as `</x-slot:one>Text` breaks the view.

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

## Hero

A large banner with a heading, a line of text and a button, centered on a background color or image.

| Attribute    | Default                  | Description                                                     |
|--------------|--------------------------|-----------------------------------------------------------------|
| `background` | `hero.background` config | Background, as a theme color's name, a CSS color or an image.   |
| `height`     | `hero.height` config     | Smallest height in pixels. `0` makes it as tall as its text.    |
| `title`      | None                     | Heading text, an `<h1>`, in place of the `title` slot.          |
| `subtitle`   | None                     | Text below the heading, in place of the `subtitle` slot.        |
| `button`     | None                     | Text of a Button below the text, in place of the `button` slot. |
| `button-url` | None                     | Address the button opens. Needed with `button`.                 |

- An address as `background`, such as `https://example.com/hero.jpg`, covers the Hero with that image. Place a Hero with
  an image directly in the Layout, as classic Outlook draws it 600px wide.
- Text on a color takes one that is easy to read, such as `primary_text` on `primary`. Text on an image keeps the
  Layout's text color, so give your own HTML a color in a slot on dark images.
- A `title` slot renders as it is, so it brings its own heading, e.g. `<h1 style="margin: 0;">`.
- For a button in another color, put an `<x-email::button>` in the `button` slot. On a `primary` background, pick a
  color other than `primary`.

## Subcopy

Small print, such as the address of a button's link, in 12px centered text with room above and below.

| Attribute    | Default                     | Description                |
|--------------|-----------------------------|----------------------------|
| `background` | `subcopy.background` config | Background of the section. |

Align text on your own HTML, as with the Content, and give links `style="color: inherit;"`.

## Table

Rows of data under a header row, with lines between the rows, in 14px text that does not wrap.

| Attribute           | Default                          | Description                                            |
|---------------------|----------------------------------|--------------------------------------------------------|
| `background`        | `table.background` config        | Background of the rows.                                |
| `header-background` | `table.header_background` config | Background of the header row.                          |
| `border-color`      | `table.border_color` config      | Color of the lines below the header and every row.     |
| `row-index`         | `table.row_index` config         | Whether a first column, headed `#`, numbers the rows.  |
| `model`             | None                             | Records that replace `headers` and `rows`.             |
| `headers`           | None                             | Headers, as a comma-separated list or an array.        |
| `rows`              | None                             | Rows, as a comma-separated list or an array of arrays. |

- As text, `headers` is separated by commas, and `first_name` shows as "First name".
- As text, `rows` separates rows with commas and values with `|`. Anything before the first colon names the row and is
  left out, so `rows="1:John|Doe, 2:Jane|Doe"` has two rows. A first value with a colon, such as `10:30`, needs a name.
- Pass arrays for values with commas, `|` or colons: `:headers="['Name', 'City']"` and `:rows="[['John', 'Rome']]"`.
- `model` takes a collection of Eloquent models or an array of arrays, and every key becomes a header. Hidden attributes
  stay out, so pick the columns, e.g. `User::all(['first_name', 'email'])`.
- Values are matched to headers by position and escaped. A Table with no headers and no rows renders nothing.
- Keep tables to a few short columns, as wide ones widen the email in some clients.

```blade
<x-email::table
    headers="first_name, last_name, email"
    rows="1:John|Doe|john@example.com, 2:Jane|Doe|jane@example.com"
/>

<x-email::table
    row-index="true"
    :model="$users"
/>
```

## Image

A picture that fits the email, as a section of its own or inside other HTML.

| Attribute       | Default                      | Description                                                       |
|-----------------|------------------------------|-------------------------------------------------------------------|
| `src`           | Required                     | Full address of the image.                                        |
| `alt`           | None                         | Description of what the image shows. Leave it out for decoration. |
| `width`         | `image.width` config         | Width in pixels. Without one, the image is as wide as the email.  |
| `height`        | None                         | Height in pixels, used as given in classic Outlook.               |
| `is-responsive` | `image.is_responsive` config | Whether the image fills the screen on phones.                     |
| `as-section`    | `image.as_section` config    | Whether the image is a section of its own, or the `<img>` alone.  |

- As a section, the image is at most 568px wide, and 600px otherwise. A wider `width` shrinks along with its `height`.
- Use `as-section="false"` to place an image inside a Content, a Grid column or your own HTML.
- Use PNG, JPG or GIF, as SVG and WebP don't show in every client. Upload images twice as large as their `width` for
  sharp screens.

```blade
<x-email::image
    :src="asset('images/hills.png')"
    alt="Green hills under a sunny sky"
    width="300"
    is-responsive="true"
/>
```

## Button

A link drawn as a button in every client, classic Outlook included. It opens in a new tab.

| Attribute    | Default                          | Description                                                       |
|--------------|----------------------------------|-------------------------------------------------------------------|
| `url`        | Required                         | Full address the button opens.                                    |
| `title`      | None                             | Label of a button without a slot.                                 |
| `width`      | `button.width` config            | Width in pixels inside the 2px border.                            |
| `height`     | `button.height` config           | Height in pixels inside the border.                               |
| `color`      | `button.color` config            | Name of a button color, with `-t` for an outline, or a CSS color. |
| `text-color` | The one that goes with the color | Color of the label.                                               |
| `radius`     | `theme.radius` config            | Corner radius in pixels, where `0` gives square corners.          |

- `color` takes `primary`, `black`, `white`, `grey`, `blue`, `green`, `yellow`, `brown`, `orange`, `red`, `pink`,
  `purple`, `disabled`, names added to the theme's `buttons`, and any of them with `-t`, e.g. `blue-t`.
- The slot is the label and takes HTML. A label longer than the button wraps, and classic Outlook never grows the
  button, so give longer labels a `width` that fits.
- Buttons are centered. Move one to a side with `<div align="left">` around it, as `text-align` doesn't move it.
- Buttons one after another stack without a gap. Add a Spacer between them, or place them side by side with a Grid.
- A `url` of `null` is an error.

```blade
<x-email::button
    :url="route('subscriptions.confirm', $subscription)"
    width="300"
    color="green"
>
    Confirm your subscription
</x-email::button>
```

## Spacer

Vertical space with the same height in every client, or a line when it has a background.

| Attribute    | Default                    | Description               |
|--------------|----------------------------|---------------------------|
| `height`     | `spacer.height` config     | Height in pixels.         |
| `background` | `spacer.background` config | Background of the spacer. |

```blade
<x-email::spacer height="32" />

<x-email::spacer
    height="1"
    background="border"
/>
```

## Theming

The `theme` array in `config/mail_components.php` sets the colors, font and corners of every component, and of
Laravel's markdown emails when they use the package's theme:

| Value          | Styles                                                               | Default               |
|----------------|----------------------------------------------------------------------|-----------------------|
| `primary`      | Button background.                                                   | `#000000`             |
| `primary_text` | Button text.                                                         | `#ffffff`             |
| `text`         | Text of the email.                                                   | `#000000`             |
| `background`   | Layout background.                                                   | `#f2f2f2`             |
| `surface`      | Table and panel background, and the inside of outlined buttons.      | `#ffffff`             |
| `muted`        | Table header and disabled button background.                         | `#eae9e9`             |
| `border`       | Lines between table rows.                                            | `#dcdbdb`             |
| `font`         | Font family of every component, followed by `sans-serif`.            | The reader's own font |
| `radius`       | Button corner radius in pixels.                                      | `24`                  |
| `buttons`      | Button colors by name, each with a `background` and optional `text`. | Every button color    |
| `dark`         | The colors above in dark mode.                                       | A dark palette        |

```php
'theme' => [
    'primary' => '#4f46e5',

    'buttons' => [
        'accent' => ['background' => '#be185d', 'text' => '#ffffff'],
    ],

    'dark' => [
        'primary' => '#818cf8',
        'primary_text' => '#1e1b4b',
    ],
],
```

- Only theme colors turn dark. A color of its own, such as `background="#fef3c7"`, stays the same in both modes and
  keeps its dark text. To give it a dark version, add it to the theme and to `dark` under the same name.
- When setting a color such as `primary`, set its dark version too, and check the contrast of each pair.
- Your own HTML follows the dark palette through the `dark-bg-<name>`, `dark-text-<name>` and `dark-border-<name>`
  classes, with dashes for underscores, e.g. `<p class="dark-text-primary" style="color: #4f46e5;">`.
- Set `dark_mode` to `false` to send light emails only.

## Plain text

Every email built from the Layout is sent with a plain-text version made from the same template, when the email is
sent. Headings, paragraphs and links turn into text, a Button into its label and address, an Image into its `alt` and
a Table into its rows with their headers. Anything with `hidden` or `display: none` is left out.

- Do not write a `text` view for these emails. An email that sets one keeps it.
- The text version doesn't show in a browser preview or in a Mailable's `assertSeeInText`.
- Set `plain_text` to `false` in the config to send HTML only.

## Markdown emails and notifications

- `MAIL_MARKDOWN_THEME=mail-components::theme`, set by `mail-components:install`, styles Laravel's markdown emails
  with the same theme. `<x-mail::button>` there takes every button color of the theme, e.g. `color="blue-t"`.
- With `'notifications' => true` in the config, also set by the install command, notifications that use Laravel's
  template, such as password reset and email verification, go out with the Layout, Header, Content, Button, Subcopy
  and Footer. Keep building them with `MailMessage` methods such as `greeting`, `line`, `action` and `salutation`.
- Do not mix the components into markdown emails, as Laravel writes their plain text itself and shows the components'
  HTML there. Write the email with a `view` instead.

## Config

`config/mail_components.php` sets the defaults each attribute overrides: `components`, `prefix`, `separator`,
`dark_mode`, `plain_text`, `notifications`, `theme`, and one section per component, such as `header.logo`,
`footer.email`, `button.color` or `spacer.height`. Change a value there to change every email, and an attribute to
change one component. Run `php artisan config:clear` after changing it when the config is cached, and
`php artisan view:clear` after changing the `prefix` or `separator`.

Text the components write themselves, such as the copyright line (`footer.copyright`) and the logo's description
(`header.logo`), comes from the `mail-components` translations and follows the app's locale.

## Changing a component

When attributes and the theme are not enough, copy a component into the app with
`php artisan mail-components:publish Button`. It copies the class to `app/View/Components/Mail`, the view to
`resources/views/components/mail` and the plain-text view to `resources/views/components/mail/text`, and points the
config at the copy. Tags stay the same, and components using it inside their own templates pick up the copy too.
`php artisan mail-components:restore Button` switches back, and `--delete` removes the copies.

## Common mistakes

- Using `<x-mail::...>` tags, which are Laravel's markdown components, instead of `<x-email::...>`.
- Leaving out the `<x-email::layout>`, which also leaves out the dark colors, the phone styles and the plain-text
  version.
- Styling with classes, Tailwind, CSS variables, flexbox or grid, which email clients drop, instead of `style`.
- Writing units in sizes, such as `width="120px"`, or `width="auto"` on an Image.
- Relative image or link addresses, such as `/images/logo.png`, which don't load away from the app.
- Hex colors on backgrounds that should turn dark, instead of a theme color's name.
- Putting buttons next to each other and expecting them side by side, instead of using a Grid.
- Using 1.x names: the `new-line` component (now `spacer`), the Table's `columns` (now `rows`), `as-table` and the
  Layout's `is-markdown`.
- Repeating the footer's details or the logo on every tag instead of setting them once in the config.
