# Layout

The Layout component is the base of every email. It renders the whole document: the `<head>` with the title, web font
and dark colors, and a `<body>` that centers your content in a 600px wide column, which shrinks to fit phones. Every
other component goes inside it.

| Light                                         | Dark                                        |
|-----------------------------------------------|---------------------------------------------|
| ![Email in a Layout, light](images/light.png) | ![Email in a Layout, dark](images/dark.png) |

## Usage

Wrap the content of the email:

```blade
<x-email::layout title="Welcome">
    <x-email::content>
        <h1>Hello John Doe!</h1>
        <p>Lorem ipsum dolor sit amet.</p>
    </x-email::content>
</x-email::layout>
```

This renders, shortened to its structure:

```html
<html lang="en" dir="ltr">
    <head>
        <title>Welcome</title>
        <style type="text/css">...</style>
    </head>
    <body bgcolor="#f2f2f2" style="...">
        <div role="article" aria-label="Welcome" lang="en" dir="ltr">
            <table role="presentation" width="100%" bgcolor="#f2f2f2" style="...">
                <tr>
                    <td align="center" valign="top">
                        <table class="wrapper" role="presentation" width="600" style="...">
                            <tr>
                                <td align="center" valign="top" style="...">
                                    <!-- Your content -->
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </div>
    </body>
</html>
```

Text and HTML of your own can go directly in the Layout too, between the components. It is centered, and takes the
email's font and text color. The Layout adds no space to the sides, so wrap longer text in a Content component.

## Attributes

| Attribute     | Default                    | Description                                                       |
|---------------|----------------------------|-------------------------------------------------------------------|
| `background`  | `layout.background` config | Background of the email, as a theme color's name or a CSS color.  |
| `color`       | `layout.color` config      | Text color, as a theme color's name or a CSS color.               |
| `title`       | The app's name             | Title of the email, which screen readers announce.                |
| `preview`     | None                       | Text inboxes show next to the subject.                            |
| `font`        | `layout.font_link` config  | Web font to load, as the address of its stylesheet or a `<link>`. |
| `font-family` | `theme.font` config        | Font family of the email, followed by `sans-serif`.               |
| `lang`        | The app's locale           | Language the email is written in, such as `es`.                   |
| `dir`         | The one of the language    | Direction its text is read in: `ltr` or `rtl`.                    |

Every other attribute, such as `id`, `class` or `style`, goes on the 600px wide table around your content.

The config values live in `mail_components.php`. The Layout's own section looks like this:

```php
'layout' => [
    'font_link' => null,
    'background' => 'background',
    'color' => 'text',
],
```

## Slots

| Slot   | Description                                                    |
|--------|----------------------------------------------------------------|
| `slot` | Content of the email.                                          |
| `head` | Markup added to the `<head>`, such as a `<style>` of your own. |

```blade
<x-email::layout>
    <x-slot:head>
        <style>
            @media (max-width: 575px) {
                .large { font-size: 24px !important; }
            }
        </style>
    </x-slot:head>

    <p class="large" style="font-size: 32px;">Lorem ipsum</p>
</x-email::layout>
```

Some clients ignore the `<head>`, so use it to adapt the email and keep its main styles in `style` attributes.

## Preview text

Inboxes show a line of text next to each subject. Without a `preview`, they take the first text of the email, which is
often the description of your logo. Set it to tell readers why the email matters before they open it:

```blade
<x-email::layout title="Verify your email" preview="Confirm your address to finish setting up your account.">
    ...
</x-email::layout>
```

To use values of your own, pass a variable with `:preview="$preview"`. It is plain text, so HTML in it shows as written.

The text is hidden once the email is open, and screen readers and the plain-text version skip it. Inboxes cut it off at
different lengths, often after 40 to 100 characters, so start with what matters most. When it is shorter than 150
characters, the Layout adds invisible ones after it, which keep the first words of the email from showing up behind it.
Some inboxes, such as Apple Mail, may show a summary of their own instead.

## Colors

The background covers the whole email. It sits on a table around your content as well as on the `<body>`, since clients
such as Gmail and Outlook.com drop the one on the `<body>`.

Both colors take the name of a [theme](../../../../docs/theming.md) color, or any hex, `rgb()` or `hsl()` color:

```blade
<x-email::layout background="surface">
    ...
</x-email::layout>
```

### Dark mode

In dark mode, theme colors switch to their dark versions, for the Layout and everything inside it. A background of its
own, such as `background="#fef3c7"`, looks the same in both modes and keeps its dark text. To give it a dark version,
add it to the theme. The Layout prints the dark colors the email uses and no others, which keeps its `<style>` tag small
enough for Gmail. See [Dark mode](../../../../docs/theming.md#dark-mode) for the palette and for turning it off.

## Fonts

The components inside the Layout take its `font-family`. Without one, they use the `font` of the theme, which is the
font of the reader's device by default.

To use a web font, name it in `font-family` and load it with `font`. Give `font` the address of a stylesheet:

```blade
<x-email::layout
    font="https://fonts.googleapis.com/css2?family=Roboto"
    font-family="Roboto, Verdana"
>
    ...
</x-email::layout>
```

It also takes the `<link>` tag font services give you to copy. Use single quotes inside of it, or pass it as a variable
with `:font="$font"`. The tag is printed as given, so never build it from text your users enter.

To load the font in every email, set `font_link` in the config. An email that doesn't need it leaves it out with
`:font="false"`.

Many clients, such as Gmail, don't load web fonts and show the next font in `font-family`, so list one most devices
have. Classic Outlook skips the web font too, and uses the first font of the family that Windows has, or Arial.

## Language and direction

The email says it is written in your app's locale, or the one a Mailable is sent in with the `locale` method, so screen
readers use the right voice. Set `lang` when an email is in another language. Text the components write on their own
keeps following the locale.

Arabic, Hebrew and other languages read from right to left are laid out that way, with columns starting on the right.
Set `dir` to change it.

## Phones

The column is 600px wide and shrinks on smaller screens. Below 576px, the columns of a Grid stack, and responsive Images
take the full width. These two changes need a media query, so clients that strip the `<style>` tag keep the columns side
by side and the images at their own size. The column itself is styled inline and shrinks everywhere.

## Classic Outlook

Classic Outlook for Windows ignores `max-width`, so it gets a table of its own that keeps the column 600px wide. The
Layout also gives nested tables its text color and size there, and stops Windows display scaling from enlarging images.
See [Classic Outlook](../../../../docs/writing-emails.md#classic-outlook) for what looks different.

## Plain text

Emails built from the Layout are sent with a plain-text version, made from the same template. The Layout adds nothing to
it, so it holds your content alone, without the `title` and `preview`. See
[Plain text](../../../../docs/writing-emails.md#plain-text) for how it is made and for turning it off.

## Accessibility

The `title` names the document and the content inside of it, so screen readers announce what the email is about. The
tables that lay it out are marked with `role="presentation"` and never announced. The language and direction are set on
the `<html>` tag and once more around the content, since webmail clients remove the first.
