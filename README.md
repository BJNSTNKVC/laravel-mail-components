# Laravel Mail Components

Blade components for Laravel emails that look the same in every inbox, from Gmail and Apple Mail to classic Outlook.
They carry their styles inline, follow your brand from one theme, turn dark with the reader, and send a plain-text
version along with every email.

<picture>
    <source
        media="(prefers-color-scheme: dark)"
        srcset="docs/images/dark.png"
    >
    <img
        src="docs/images/light.png"
        alt="An email with a header, a table of items, a button, small print and a footer"
    >
</picture>

## Requirements

- PHP 8.3 or later
- Laravel 12 or 13

## Quick start

Install the package:

```bash
composer require bjnstnkvc/mail-components
```

Make Laravel's markdown emails and notifications match the components:

```bash
php artisan mail-components:install
```

Create a Mailable with a view of its own:

```bash
php artisan make:mail OrderShipped --view=mail.order-shipped
```

Write the email in `resources/views/mail/order-shipped.blade.php`:

```blade
<x-email::layout
    title="Your order"
    preview="Your order is on its way."
>
    <x-email::header />

    <x-email::content background="surface">
        <h1>Hello John Doe!</h1>
        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Your order is on its way.</p>

        <x-email::button url="https://example.com/orders/1">
            Track Order
        </x-email::button>
    </x-email::content>

    <x-email::footer />
</x-email::layout>
```

The email goes out with your app's name at the top, a button that keeps its shape in classic Outlook, dark colors for
readers in dark mode and a plain-text version, with nothing else to set up. Text and HTML of your own can go between
and inside the components.

## Components

| Component                                        | Renders                                                          |
|--------------------------------------------------|------------------------------------------------------------------|
| [Layout](src/Components/Layout/docs/README.md)   | The base of every email, a 600px column with its preview text.   |
| [Header](src/Components/Header/docs/README.md)   | Your logo, or your app's name, linked to your app.               |
| [Footer](src/Components/Footer/docs/README.md)   | Your contact details above a copyright line.                     |
| [Content](src/Components/Content/docs/README.md) | A section for text and HTML of your own.                         |
| [Grid](src/Components/Grid/docs/README.md)       | Up to four columns, which stack on phones.                       |
| [Hero](src/Components/Hero/docs/README.md)       | A large banner with a heading, text and a button.                |
| [Subcopy](src/Components/Subcopy/docs/README.md) | Small print, such as the address of a button's link.             |
| [Table](src/Components/Table/docs/README.md)     | Rows of data under a header row, from text, arrays or models.    |
| [Image](src/Components/Image/docs/README.md)     | A picture that fits the email and the screen.                    |
| [Button](src/Components/Button/docs/README.md)   | A link that looks like a button in every client.                 |
| [Spacer](src/Components/Spacer/docs/README.md)   | Vertical space, or a line, with the same height in every client. |

## Guides

- [Installation](docs/installation.md): what the install command does, setting it up by hand, and AI assistants.
- [Writing emails](docs/writing-emails.md): a whole email step by step, plain text, accessibility and classic Outlook.
- [Configuration](docs/configuration.md): the config file, its defaults, the tags and the translations.
- [Theming](docs/theming.md): colors, fonts, corners and dark mode.
- [Markdown emails and notifications](docs/markdown.md): the markdown theme and the notification template.
- [Publishing components](docs/publishing.md): copying a component into your app to change it freely.
- [Upgrading to 2.0](docs/upgrading.md): every breaking change since 1.x and what to do about it.

## Changelog

See the [changelog](CHANGELOG.md) for what changed in each release.

## Contributing

See [contributing](CONTRIBUTING.md) to run the package locally and open a pull request.

## License

The MIT License (MIT). See the [license file](LICENSE) for more information.
