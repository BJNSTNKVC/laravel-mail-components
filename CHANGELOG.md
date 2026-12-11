# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Added

- A changelog recording notable changes for each release.

### Changed

- The package needs PHP 8.3 or newer and Laravel 12 or 13.
- `components:publish` and `components:restore` need the config file to be published first, as they no longer fall back to changing the package's own copy in `vendor`.
- Each component has its own folder under `src/Components`, with its class in `View/Components`, its view in `resources/views` and its tests in `Tests`.
- Component classes moved from `Bjnstnkvc\MailComponents\View\Components\Mail` to `Bjnstnkvc\MailComponents\Components\<Name>\View\Components`, e.g. `Bjnstnkvc\MailComponents\Components\Button\View\Components\Button`. A config file published before needs the new class names.
- Component tags start with `email::` instead of `mail::`, e.g. `<x-email::button>`. A config file published before needs `'prefix' => 'email'`, and a prefix and separator that form `mail::` fall back to `email::`. Run `php artisan view:clear` after upgrading, so emails compiled before stop using the old tags.
- Component views are named `mail-components::<name>` instead of `mail-components::mail.<name>`.

### Fixed

- Laravel's markdown emails and notifications, such as password reset and email verification, render with Laravel's own components again, instead of the ones from the package.
- Buttons in Laravel's markdown emails have a background when using the `mail-components` theme.
- Components used inside other components, such as the Button in the Hero, follow the copies an app has published.
- `components:publish` and `components:restore` work on Linux and macOS, where their Windows-style paths didn't resolve.
- Passing component names to `components:publish` and `components:restore` no longer fails.
- The Layout component finds its stylesheet when Composer installs packages outside the default `vendor` folder.

## [1.1.5] - 2024-11-25

### Added

- `as-table` attribute for the New Line component, which renders it as its own table, so it can add space inside a `<td>`.
- `as_table` config value for the New Line component, which doesn't have an effect yet.

## [1.1.4] - 2024-08-29

### Added

- `head` slot for the Layout component, which adds content to the `<head>` of the email.
- `is-markdown` attribute for the Layout component, which leaves everything but the media queries out of its `<style>` tag.
- Attributes on the Grid component's slots.

### Changed

- Publishing the config file is optional. Values that aren't published come from the package.
- The Layout component prints the stylesheet in the `<head>` of the email, instead of linking to `css/mail-components.css`.
- The Laravel components the package uses are declared as Composer requirements, from Laravel 7 to 12.

### Fixed

- `components:restore` reads the config of this package, instead of the one of Form Components.
- The phone number link in the Footer component no longer ends with a stray `}`.

## [1.1.3] - 2023-10-22

### Added

- `show` attribute for the Footer component, which turns the whole footer on or off. Its `show` config value takes effect too.

### Changed

- The Footer component's address and phone are empty by default, instead of showing placeholder text.

### Fixed

- Syntax error in the config file, present since 1.1.1.
- `components:publish` looks for the component classes in the correct folder.
- Width of the Table component on small screens.

## [1.1.2] - 2023-02-25

### Changed

- README covers the Header component's `app-url` attribute.

## [1.1.1] - 2023-02-25

### Added

- `app-url` attribute and `app_url` config value for the Header component, which set where its logo links to.

### Changed

- The Footer component's email defaults to the `mail_components.footer.email` config value, instead of `mail.from.address`.
- The Button component prints its `url` as given, without escaping it.

## [1.1.0] - 2022-11-13

### Fixed

- The `mail-styles` tag publishes the stylesheet to `resources/views/vendor/mail/html/themes` only, and no longer to `public/css` too.

## [1.0.0] - 2022-10-02

### Added

- Button, Content, Footer, Grid, Header, Hero, Image, Layout, New Line, Subcopy and Table components.
- `mail-components` theme for Laravel's markdown emails.
- `components:publish` and `components:restore` commands, which copy components into an app and switch back to the package ones.

[Unreleased]: https://github.com/BJNSTNKVC/laravel-mail-components/compare/1.1.5...HEAD
[1.1.5]: https://github.com/BJNSTNKVC/laravel-mail-components/compare/1.1.4...1.1.5
[1.1.4]: https://github.com/BJNSTNKVC/laravel-mail-components/compare/1.1.3...1.1.4
[1.1.3]: https://github.com/BJNSTNKVC/laravel-mail-components/compare/1.1.2...1.1.3
[1.1.2]: https://github.com/BJNSTNKVC/laravel-mail-components/compare/1.1.1...1.1.2
[1.1.1]: https://github.com/BJNSTNKVC/laravel-mail-components/compare/1.1.0...1.1.1
[1.1.0]: https://github.com/BJNSTNKVC/laravel-mail-components/compare/1.0.0...1.1.0
[1.0.0]: https://github.com/BJNSTNKVC/laravel-mail-components/releases/tag/1.0.0
