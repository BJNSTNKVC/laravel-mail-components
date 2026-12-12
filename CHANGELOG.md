# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [2.0.0] - 2026-12-12

### Added

- A changelog recording notable changes for each release.
- Text and HTML of your own can go between components, and components can go inside each other, as each one renders its own table.
- A `theme` in the config file sets the colors, font and corner radius of every component in one place. Background properties accept its color names too, e.g. `background="surface"`.
- The Button component's `color` accepts any hex, `rgb()` or `hsl()` color, names added to the theme's `buttons`, and `-t` after every name for an outline.
- Dark mode. Emails switch to the theme's `dark` colors in the email clients that allow it, and components with a background of their own stay readable. Set `dark_mode` to `false` in the config file to turn it off.
- Classic Outlook for Windows shows buttons with their shape, color and rounded corners, the Hero component's background image, and the email at its 600px width.
- A `mail-components::theme` theme for Laravel's markdown emails and notifications, which makes them look like the components in light and dark mode. It comes from the package, uses the same settings as the components and needs no publishing. Turn it on with `php artisan mail-components:install` or `MAIL_MARKDOWN_THEME=mail-components::theme`.
- Laravel's markdown button accepts every button color of the theme, e.g. `color="blue-t"`, when using the package's theme.
- A plain-text version of every email built from the Layout component, made from the same template when the email is sent. Emails with a `text` view of their own keep it. Set `plain_text` to `false` in the config file to turn it off.
- `mail-components:publish` copies a component's plain-text version along with its class and view, so an unchanged copy sends the same email as the package. Without that file, the text is read from the copy's HTML.
- Emails say which language they are written in, so screen readers use the right voice. The language is the app's locale, or the one a Mailable is sent in, and languages such as Arabic and Hebrew are laid out from right to left. Set the `lang` and `dir` attributes of the Layout component to change them.
- Text the components write on their own, such as the Footer component's copyright line and the description of the Header component's logo, comes from translation files under the `mail-components` namespace, which apps can publish with the `mail-lang` tag to change or translate. Languages without a translation use English.
- The Table component's headers are marked as such, so screen readers read them along with the cells.
- `text-color` and `radius` attributes for the Button component, `color` for the Layout component and `border-color` for the Table component.
- `:font="false"` on the Layout component leaves out the web font set in the config.
- A `preview` attribute for the Layout component sets the preview text inboxes show next to the subject.
- A notification template built from the components. Set `notifications` to `true` in the config file, and Laravel's notifications, such as password reset and email verification, show the Header and Footer as you set them up, keep Laravel's text and its translations, and get a plain-text version built from the components, instead of having to rewrite Laravel's template by hand.
- `mail-components:install` command, which turns on the notification template and sets the markdown theme in `config/mail.php`, publishing the config files it needs first, so markdown emails and notifications match the components after a single command. It warns when the `.env` file sets another markdown theme, and tells you what to change by hand when it can't find a setting.
- A docs page for the Layout component.
- A docs page for the Spacer component.
- A docs page for the Content component.
- A docs page for the Button component.
- A docs page for the Header component.
- A docs page for the Footer component.
- A docs page for the Subcopy component.
- A docs page for the Image component.
- A docs page for the Grid component.
- A docs page for the Hero component.
- A docs page for the Table component.
- Guides for installation, writing emails, configuration, theming, markdown emails and notifications, and publishing components, and a contributing guide for working on the package locally.
- An upgrade guide listing every breaking change since 1.x and what to do about it.
- AI guidelines and a `mail-components-development` skill for [Laravel Boost](https://github.com/laravel/boost), so AI assistants use the components and their attributes as documented.

### Changed

- The package needs PHP 8.3 or newer and Laravel 12 or 13.
- `components:publish` and `components:restore` are now `mail-components:publish` and `mail-components:restore`, so they no longer clash with the commands of the form components package.
- Copied component classes go to `app/View/Components/Mail` instead of `app/View/Components/Form`, where they could overwrite copies of the form components.
- Publishing a component again keeps the files the app already has, points the config at them and adds the ones that are missing. Component names the package doesn't have stop both commands with an error.
- Each component has its own folder under `src/Components`, with its class in `View/Components`, its view in `resources/views` and its tests in `Tests`.
- Component classes moved from `Bjnstnkvc\MailComponents\View\Components\Mail` to `Bjnstnkvc\MailComponents\Components\<Name>\View\Components`, e.g. `Bjnstnkvc\MailComponents\Components\Button\View\Components\Button`. A config file published before needs the new class names.
- Component tags start with `email::` instead of `mail::`, e.g. `<x-email::button>`. A config file published before needs `'prefix' => 'email'`, and a prefix and separator that form `mail::` fall back to `email::`. Run `php artisan view:clear` after upgrading, so emails compiled before stop using the old tags.
- Component views are named `mail-components::<name>` instead of `mail-components::mail.<name>`.
- Components carry their styles inline, so emails look the same in clients that strip stylesheets. The Layout component's `<style>` tag holds only client fixes and the media queries that adapt emails to phones.
- A `mail-components.css` stylesheet published before applies to Laravel's markdown emails only, so changes made to it no longer affect the components. To follow the config instead, change the markdown theme from `mail-components` to `mail-components::theme` and delete the file.
- Headings, paragraphs, lists and links of your own keep the styles email clients give them, as the stylesheet that reset them is gone. Classes such as `clr-red`, `bg-white` and `btn-black` no longer style your own HTML, so use the `style` attribute or the Button component instead.
- The Button component renders a table around its link, so buttons next to each other stack. Use the Grid component to place them side by side.
- Outlined buttons, such as `blue-t`, have an outline in their own color, instead of a white one. Their text has the same color, unless it is too pale to read.
- The `blue`, `green`, `orange`, `pink` and `purple` buttons are darker, text is black on `yellow`, white on `grey` and darker on `disabled`, so every default button color is readable. A config file published before keeps its colors.
- Buttons in a color without a text color of its own use black or white text when the theme's `primary_text` is hard to read on it.
- Buttons without a color use the theme's `primary`, which is black by default.
- The Button component's `title` is plain text, also when it comes from the Hero component's `button`, so HTML in it shows as written. Use the slot for HTML.
- The Button component's `width`, `height` and `radius` take whole numbers only, also in the config file, and a `url` of `null` is an error instead of a button that opens nothing.
- Emails use the font of the reader's device instead of loading Roboto from Google Fonts. To keep it, set the theme's `font` to `Roboto` and the layout's `font_link` to its address.
- The layout's `font_family` config value is now the theme's `font`. In a config file published before, the colors of the layout, table and button sections win over the theme, so set them to the names in the package's config, such as `'color' => 'primary'`, to follow it.
- The content of the Header and Footer components has the same spacing on every screen size.
- The Header component shows the app's name, linked to the app, instead of a placeholder logo from `via.placeholder.com`, a service that no longer exists. Set its `logo` attribute or the config's `header.logo` to show a logo.
- The Header component's logo keeps the proportions of its image and shrinks to fit narrow screens, so `height` applies only in classic Outlook. `width` and `height` take whole numbers only, also in the config file.
- The Header component's `app_url` config value is `null`, which falls back to the app's `APP_URL`, instead of reading it in the config file. An empty `app-url` leaves out the link.
- The Footer component's address links to a Google Maps search for the whole address, instead of a `maps/place` address with raw spaces that left out the state.
- An empty attribute on the Footer component, such as `email=""`, leaves that detail out, instead of falling back to the config.
- The New Line component is now called Spacer, as it adds vertical space, so `<x-email::new-line>` becomes `<x-email::spacer>`. In a config file published before, rename `new-line` in `components` and the `new_line` section to `spacer`.
- A Spacer with a `height` of `0` adds no space, instead of falling back to the config.
- The Image component is as wide as the email when it has no `width`, or the new `image.width` config, instead of the size of its file, so classic Outlook no longer shows it unsized. `width` and `height` take whole numbers only.
- The Image component keeps the proportions of its file in every client but classic Outlook, which uses `height` as given.
- The Grid component takes 1 to 4 `columns`, and any other number is an error instead of leaving columns out without a word. Text in its `one`, `two`, `three` and `four` attributes is escaped, so use slots for HTML.
- Text on the Hero component's background takes a color that is easy to read on it, such as the theme's `primary_text` on `primary`, instead of always the Layout's text color. On phones, its text fills the width of the screen, and `height` takes whole numbers only.
- The Table component's `columns` attribute is now `rows`, as it holds the rows.
- Text in the Table component takes a color that is easy to read on its background and on its header's, instead of always the Layout's text color.
- A Table with no headers and no rows renders nothing, and one with rows but no headers leaves out the header row.
- The README is a short landing page with light and dark artwork, a quick start and links to each component's docs and the guides.
- The config file explains each value in a comment block in the style of Laravel's own config files.
- Component classes take every attribute as a promoted constructor parameter, with Laravel's `#[Config]` attribute on those the config file sets, so a published copy shows each attribute and its default in one place.
- An attribute bound to `null`, such as `:width="null"`, takes its value from the config like one left out, and so does an empty one, unless it can be empty, such as the Footer component's details. A `width` or `height` of `0` on the Button and Header components is kept, instead of falling back to the config.

### Removed

- `mail-styles` publish tag and the `mail-components.css` stylesheet behind it, as the `mail-components::theme` theme replaces them.
- `is-markdown` attribute of the Layout component, as it no longer prints the stylesheet.
- `as-table` attribute and `as_table` config value of the New Line component, as the Spacer component that replaces it always renders its own table.

### Fixed

- Text placed between components no longer moves to the top of the email.
- Background colors are no longer sent to email clients as image addresses.
- Transparent, `rgb()` and `hsl()` backgrounds no longer end up in the `bgcolor` attribute, which takes only hex colors, so email clients that read it show the right color.
- The Image component no longer sends `auto` as its width or height, which isn't a valid size in email.
- Screen readers no longer announce the tables that lay out an email as data, and skip the space between sections and the dot in the Footer component.
- The Layout component's background shows in clients that ignore the one on the `<body>` tag, such as Gmail.
- The Layout component's `font` accepts a `<link>` tag, instead of showing it as text.
- Wide images and tables no longer stretch the email past the screen on phones.
- Long links and words in the Content and Subcopy components break instead of running past the edge of the email.
- In classic Outlook, web fonts no longer turn text into Times New Roman, text inside components keeps its size and color, links in the Footer component have the color of the text around them, and the Spacer component is no taller than its `height`.
- The Button component's `width` takes effect below `200` too.
- `:show-logo="false"` hides the Header component's logo, instead of falling back to the config.
- The Header component escapes its `app-url` and `logo` once, so quotes and `&` in an address no longer break the link or the image.
- Attributes such as `id`, `class` and `style` on the Header component reach its table, instead of being dropped.
- In classic Outlook, the Header component's link has the color of the text around it.
- The Footer component shows its `country`, and reads `email` and `country` from the config, which now has both.
- The Footer component's phone link keeps a leading `+`, so numbers with a country code dial the right place.
- `:show="false"` and `:show-copyright="false"` hide the Footer component or its copyright line, instead of falling back to the config.
- The Footer component escapes its details once, so quotes and `&` in them no longer break its links.
- Attributes such as `id`, `class` and `style` on the Footer component reach its table, instead of being dropped.
- The Footer component has the same space between its parts when some are left out, instead of a double gap above the copyright line.
- The Button component escapes its `url`, so quotes in an address no longer break the link.
- `target` and `rel` attributes on the Button component replace its own, instead of being added a second time.
- The Spacer component no longer renders two `style` attributes like New Line did, which made browsers drop the one setting its line height.
- Attributes such as `id`, `class` and `style` on the Spacer component reach its table, instead of being dropped.
- `:is-responsive="false"` and `:as-section="false"` turn off the Image component's switches, instead of falling back to the config.
- The Image component escapes its `src` and `alt` once, so quotes and `&` in them no longer break the image.
- In classic Outlook, images wider than the email no longer stretch it.
- The Grid component renders columns given as attributes, such as `one="Lorem ipsum"`, instead of failing, as its docs showed.
- A Grid with more `columns` than slots renders the missing ones empty, instead of failing.
- Attributes such as `align` on a Grid column's slot replace the column's own, instead of being added a second time.
- In classic Outlook, a font size set on the Grid component with `style` reaches its columns.
- Long links and words in a Grid column break instead of running past its edge.
- The Hero component's `background` takes an image address, as its docs showed, as well as a color, and classic Outlook shows the image too.
- The Hero component escapes its `background` once, so `&` in an image address no longer breaks the image, and its `title` and `subtitle` show HTML as written instead of printing it. Use slots for HTML.
- Attributes such as `id`, `class` and `style` on the Hero component reach its table, instead of being dropped.
- Empty `title`, `subtitle` and `button` slots of the Hero component leave no space behind.
- Long links and words in the Hero component break instead of running past the edge of the email.
- The Table component splits a row on its first colon only, so values with a colon, such as times and addresses, show in full.
- A Table row with fewer values than headers fills the rest with empty cells, instead of repeating its text in every cell.
- `:row-index="false"` hides the Table component's numbers, instead of falling back to the config.
- The Table component escapes its `headers` and `rows` once, so `&` and quotes in them no longer show as `&amp;`.
- Attributes such as `id`, `class` and `style` on the Table component reach its table, instead of being dropped.
- Laravel's markdown emails and notifications, such as password reset and email verification, render with Laravel's own components again, instead of the ones from the package.
- Buttons in Laravel's markdown emails have a background when using the package's theme.
- Components used inside other components, such as the Button in the Hero, follow the copies an app has published.
- Copying and restoring components works on Linux and macOS, where the Windows-style paths of the commands didn't resolve.
- Passing component names to the publish and restore commands no longer fails.
- Publishing a component in an app without a config file publishes the config first, instead of changing the package's own copy in `vendor`.
- Publishing and restoring clear the compiled views, so emails rendered before switch to the right component.
- Restoring without any copied components no longer fails.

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

[Unreleased]: https://github.com/BJNSTNKVC/laravel-mail-components/compare/2.0.0...HEAD
[2.0.0]: https://github.com/BJNSTNKVC/laravel-mail-components/compare/1.1.5...2.0.0
[1.1.5]: https://github.com/BJNSTNKVC/laravel-mail-components/compare/1.1.4...1.1.5
[1.1.4]: https://github.com/BJNSTNKVC/laravel-mail-components/compare/1.1.3...1.1.4
[1.1.3]: https://github.com/BJNSTNKVC/laravel-mail-components/compare/1.1.2...1.1.3
[1.1.2]: https://github.com/BJNSTNKVC/laravel-mail-components/compare/1.1.1...1.1.2
[1.1.1]: https://github.com/BJNSTNKVC/laravel-mail-components/compare/1.1.0...1.1.1
[1.1.0]: https://github.com/BJNSTNKVC/laravel-mail-components/compare/1.0.0...1.1.0
[1.0.0]: https://github.com/BJNSTNKVC/laravel-mail-components/releases/tag/1.0.0
