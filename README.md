# Laravel Mail Components Library

A collection of pre-made simple Laravel Blade mail components.

## Installation & setup

The package needs PHP 8.3 or newer and Laravel 12 or 13.

You can install the package via composer:

    composer require bjnstnkvc/mail-components

The package will automatically register its service provider.

## Usage

### Config

Publish the components' config file with:

    php artisan vendor:publish --provider="Bjnstnkvc\MailComponents\MailComponentsServiceProvider" --tag=mail-config

This will publish a file called ```mail_components.php``` in your config-directory.

### Translations

Text the components write on their own, such as the copyright line in the Footer, comes from translation files. Publish
them with:

    php artisan vendor:publish --provider="Bjnstnkvc\MailComponents\MailComponentsServiceProvider" --tag=mail-lang

This copies them to `lang/vendor/mail-components`, where you can change the English text or add a folder for each
language your app uses, e.g. `lang/vendor/mail-components/es/footer.php`:

```php
return [
    'copyright' => '© :year :app. Todos los derechos reservados.',
];
```

| File         | Key         | English                                        |
|--------------|-------------|------------------------------------------------|
| `footer.php` | `copyright` | `Copyright © :year :app. All rights reserved.` |
| `header.php` | `logo`      | `:app logo`                                    |

`:year` is the current year and `:app` your app's name. The `logo` line describes the logo to screen readers, and shows
when images are blocked.

The text follows your app's locale, or the one a Mailable is sent in with the `locale` method, in the HTML and
plain-text versions alike. Languages without a translation use your app's fallback locale, then English.

### Styles

Components carry their styles inline, so emails look the same in clients that strip stylesheets, and there is nothing
to publish. Each one renders its own table, so you can place text and HTML of your own between and inside them.

### Theme

Set your brand once in the `theme` array of the published config file, and every component follows it. Values you leave
out keep their defaults.

```php
'theme' => [
    'primary' => '#4f46e5',
    'font' => 'Georgia',
    'radius' => 8,
],
```

| Value        | Styles                                                                  | Default                     |
|--------------|-------------------------------------------------------------------------|-----------------------------|
| primary      | Button background.                                                      | `#000000`                   |
| primary_text | Button text.                                                            | `#ffffff`                   |
| text         | Text of the email.                                                      | `#000000`                   |
| background   | Layout background.                                                      | `#f2f2f2`                   |
| surface      | Table and panel background, and the inside of outlined buttons.         | `#ffffff`                   |
| muted        | Table header and disabled button background.                            | `#eae9e9`                   |
| border       | Lines between table rows.                                               | `#dcdbdb`                   |
| font         | Font family of every component, followed by `sans-serif`.               | The reader's own font       |
| radius       | Button corner radius in pixels.                                         | `24`                        |
| buttons      | Button colors by name, each with a `background` and an optional `text`. | See [Button](#button)       |
| dark         | The colors above in dark mode.                                          | See [Dark mode](#dark-mode) |

Every background property, in a template or in the config file, accepts the name of a theme color as well as a color of
its own, so a single component can look different and still follow your brand:

```blade
<x-email::content background="surface">
    ...
</x-email::content>
```

### Dark mode

Emails switch to the theme's `dark` colors for readers in dark mode. Each color has a dark version by default, so when
you set one of your own, such as `primary`, set its dark version too:

```php
'theme' => [
    'primary' => '#4f46e5',

    'dark' => [
        'primary' => '#818cf8',
        'primary_text' => '#1e1b4b',

        'buttons' => [
            'blue' => ['background' => '#7dd3fc', 'text' => '#000000'],
        ],
    ],
],
```

| Value        | Default                                               |
|--------------|-------------------------------------------------------|
| primary      | `#ffffff`                                             |
| primary_text | `#000000`                                             |
| text         | `#f2f2f2`                                             |
| background   | `#121212`                                             |
| surface      | `#1e1e1e`                                             |
| muted        | `#2d2d2d`                                             |
| border       | `#404040`                                             |
| buttons      | `black` turns white, and `disabled` gets lighter text |

Only theme colors turn dark. A component with a background of its own, such as `background="#fef3c7"` or an image, looks
the same in both modes and keeps its dark text. So do buttons in a color without a dark version. To give a color a dark
version, add it to the theme and to `dark` under the same name, then use that name in your templates.

Your own HTML can follow the palette through the `dark-bg-<name>`, `dark-text-<name>` and `dark-border-<name>` classes,
with dashes in place of underscores, e.g. `dark-text-primary-text`:

```blade
<p class="dark-text-primary" style="color: #4f46e5;">Lorem ipsum</p>
```

The dark colors show in clients that support them, such as Apple Mail and Outlook on the web. Others, such as Gmail,
either keep the light colors or adjust them on their own. To send light emails only, set `dark_mode` to `false`.

### Classic Outlook

Classic Outlook for Windows renders emails with Word's engine, so the components add markup that only it reads. Buttons
keep their shape, color and corners, the Hero shows its background image, and the email stays 600px wide. There is
nothing to set up, and no other client is affected. A few things differ there:

- Buttons keep the size given by `width` and `height`, so set a `width` that fits a longer title.
- Buttons over a Hero's background image have square corners, as Outlook can't show one shape inside another.
- A Hero's background image is 600px wide, so place the Hero directly in the Layout.
- Web fonts don't show. Text uses the first font in the theme's `font` that Windows has, or Arial, so list one after the
  web font, e.g. `Roboto, Verdana`.

### Accessibility

Emails built from the components read naturally in a screen reader. Tables that only lay out the email, and the space
between sections, are never announced. A Table's headers are read along with its cells, and the Hero's title is a
heading. There is nothing to set up, but a few things depend on your content:

- **Language**: the email says it is written in your app's locale, so it is read with the right voice. A Mailable sent
  with the `locale` method uses that one. Languages such as Arabic and Hebrew are laid out from right to left. To write
  an email in another language, set `lang` on the Layout, e.g. `lang="es"`. Text the components write themselves keeps
  following the locale (see [Translations](#translations)).
- **Headings**: use `<h1>` for the title of the email, and `<h2>` and `<h3>` below it, instead of large or bold text.
  Readers jump from one heading to the next.
- **Images**: describe what an Image shows in its `alt`. Leave it out when the image is only decoration, and it is
  skipped.
- **Buttons and links**: use a text that makes sense on its own, such as "Verify Email Address" instead of "Click here".
- **Colors**: the default colors have a contrast of at least 4.5:1, in light and dark mode. Check the ones you set
  yourself, such as `primary` with `primary_text`, with a [contrast checker](https://webaim.org/resources/contrastchecker/).

### Plain text

Every email built from the Layout component is sent with a plain-text version too, for readers and clients that prefer
it. It comes from the same template, so there is nothing to write or set up. This content:

```blade
<x-email::content>
    <h1>Hello John Doe!</h1>
    <p>Please verify your email address, or read the <a href="https://example.com/docs">docs</a> first.</p>
    <x-email::button url="https://example.com/verify">Verify Email Address</x-email::button>
</x-email::content>
```

arrives as:

```text
Hello John Doe!

Please verify your email address, or read the docs (https://example.com/docs) first.

Verify Email Address: https://example.com/verify
```

Each component has a text version of its own. The Header shows your app's name and address, an Image its `alt` text, and
a Table lists each row with its headers. Your own HTML is turned into text as well, and anything hidden with the `hidden`
attribute or `display: none` is left out.

The template is rendered once more for the text, when the email is sent, so you won't see it in a browser preview or in
the `assertSeeInText` method of a Mailable. Emails that set a `text` view of their own keep it. To send HTML only, set
`plain_text` to `false` in the config file.

### Markdown emails and notifications

Laravel's [Markdown emails](https://laravel.com/docs/mail#markdown-mailables) and
[notifications](https://laravel.com/docs/notifications#mail-notifications), such as password reset and email
verification, can look like the components too. Set their theme in your `.env` file, and there is nothing to publish:

```dotenv
MAIL_MARKDOWN_THEME=mail-components::theme
```

If your `config/mail.php` file has a `markdown` section of its own, set its `theme` there instead:

```php
'markdown' => [
    'theme' => 'mail-components::theme',
],
```

To style a single email only, set the theme on the Mailable, or with the `theme` method on a notification's
`MailMessage`:

```php
public $theme = 'mail-components::theme';
```

The theme uses the same settings as the components, so your colors, font, corner radius, button size and dark mode apply
everywhere. Buttons accept every button color of the theme by name, and the same `-t` ending for an outline:

```blade
<x-mail::button url="https://example.com" color="blue-t">
Open
</x-mail::button>
```

Without a `color` they follow the Button component's default, while `success` is green and `error` is red. Panels use
the theme's `surface` and `border` colors. Classic Outlook shows these buttons with square corners and only as wide as
their text.

### Mail Components

In order to use the Mail components, use standard Blade Component syntax from
the [docs](https://laravel.com/docs/9.x/blade#rendering-components). By default, the Mail
components can be used with the `email` prefix.

Tags starting with `mail::`, such as `<x-mail::button>`, belong to Laravel's own markdown emails and notifications. The
package never registers them, so those emails keep working as Laravel ships them.

#### Layout

Layout component is a base of every mail. It centers the mail content in a 600px wide column, and stacks grid columns on
small screens in clients that support media queries.

List of all properties Layout component accepts is as follows:

| Property    | Description                                                                                                  |
|-------------|--------------------------------------------------------------------------------------------------------------|
| background  | Layout Background color (accepts all [color values](https://www.w3schools.com/cssref/css_colors_legal.asp)). |
| color       | Text color (defaults to the theme's `text`).                                                                 |
| title       | Layout title.                                                                                                |
| font        | Layout font url, for a web font (none by default).                                                           |
| font-family | Layout font family (defaults to the theme's `font`).                                                         |
| lang        | Language of the email (defaults to the app's locale).                                                        |
| dir         | Direction its text is read in, `ltr` or `rtl` (defaults to the one of the language).                         |

In order to render the component, use the following syntax:

```blade
<x-email::layout>
    ...
</x-email::layout>
```

If you'd like to add additional content to the `<head>` tag of the layout, use the following syntax:

```blade
<x-email::layout>
    <x-slot:head>
        ...
    </x-slot>
</x-email::layout>
```

#### Header

List of all properties Header component accepts is as follows:

| Property  | Description                                                       |
|-----------|-------------------------------------------------------------------|
| app-url   | Header logo app url (defaults to `APP_URL` property from `.env`). |
| logo      | Header logo (accepts image url or asset path as an argument).     |
| width     | Header logo width.                                                |
| height    | Header logo height.                                               |
| show-logo | Determine whether to show Header Logo (defaults to `true`).       |

In order to render the component, use the following syntax:

```blade
<x-email::header />
```

If you'd like to add additional content to the header, use the following syntax:

```blade
<x-email::header>
    ...
</x-email::header>
```

#### Footer

List of all properties Footer component accepts is as follows:

| Property       | Description                                                             |
|----------------|-------------------------------------------------------------------------|
| email          | Footer Email address.                                                   |
| country        | Footer country.                                                         |
| state          | Footer state.                                                           |
| city           | Footer city.                                                            |
| address        | Footer street address.                                                  |
| zip            | Footer zip code.                                                        |
| phone          | Footer phone number.                                                    |
| show           | Determine whether to display the Footer (defaults to `true`).           |
| show-copyright | Determine whether to display the Footer copyright (defaults to `true`). |

In order to render the component, use the following syntax:

```blade
<x-email::footer />
```

If you'd like to add additional content to the header, use the following syntax:

```blade
<x-email::footer>
    ...
</x-email::footer>
```

#### Content

Content component creates a boilerplate HTML structure suitable for any injected content outside of other Mail
components.

List of all properties Footer component accepts is as follows:

| Property   | Description               |
|------------|---------------------------|
| background | Content Background color. |

In order to render the component, use the following syntax:

```blade
<x-email::content>
    ...
</x-email::content>
```

#### Grid

Grid component creates a boilerplate HTML structure suitable for any injected 'grid-like' content. It can create up to 4
grid columns that are fully responsive.

List of all properties Grid component accepts is as follows:

| Property   | Description                                                  |
|------------|--------------------------------------------------------------|
| background | Grid Background color.                                       |
| columns    | Number of Grid Columns (defaults to `1`).                    |
| spacing    | Grid Grid spacing (options: `top`, `bottom`, `top, bottom`). |
| one        | Grid Column first Slot.                                      |
| two        | Grid Column second Slot.                                     |
| three      | Grid Column third Slot.                                      |
| four       | Grid Column fourth Slot.                                     |

In order to render a Grid component with different number of columns, simply add `columns` property to the component
followed by number of columns.

```blade
<x-email::grid columns="2">
    ...
</x-email::grid>
```

If your columns are containing simple text, you can pass them as a property as well using the following syntax:

```blade
<x-email::grid columns="2" one="Lorem ipsum dolor sit amet..." two="Lorem ipsum dolor sit amet..." />
```

![Grid Component content as a Property](docs/images/Grid%201.png)

However, if you'd like to inject more complex HTML, use the
standard [Blade Slot syntax](https://laravel.com/docs/9.x/blade#slots):

```blade
<x-email::grid columns="2">
    <x-slot:one>
        <h2>Column 1 Title</h2>
        <p>Column 1 paragraph</p>
    </x-slot>
    <x-slot:two>
        <h2>Column 2 Title</h2>
        <p>Column 2 paragraph</p>
    </x-slot>
</x-email::grid>
```

![Grid Component content as a Slot](docs/images/Grid%202.png)

#### Hero

Hero component creates a boilerplate HTML structure suitable for any injected 'hero-like' content.

List of all properties Hero component accepts is as follows:

| Property   | Description                             |
|------------|-----------------------------------------|
| background | Hero section background Image.          |
| height     | Hero section height (default is `400`). |
| title      | Hero section Title.                     |
| subtitle   | Hero section Subtitle.                  |
| button     | Hero section button.                    |
| button-url | Hero section button url.                |

In order to render a Hero component use the following syntax:

```blade
<x-email::hero background="https://via.placeholder.com/1200x800" title="Hello" subtitle="How are you doing?" button="Answer" button-url="{{ route('answer') }}" />
```

![Hero Component content as a property](docs/images/Hero%201.png)

However, if you'd like to inject more complex syntax, use the
standard [Blade Slot syntax](https://laravel.com/docs/9.x/blade#slots):

```blade
<x-email::hero background="https://via.placeholder.com/1200x800">
    <x-slot:title>
        <h1>Title</h1>
    </x-slot>

    <x-slot:subtitle>
        <ol>
            <li>Item 1</li>
            <li>Item 2</li>
            <li>Item 3</li>
        </ol>
    </x-slot>

    <x-slot:button>
        <x-email::button url="#">Button</x-email::button>
    </x-slot>
</x-email::hero>
```

![Hero Component content as a Slot](docs/images/Hero%202.png)

#### Subcopy

List of all properties Subcopy component accepts is as follows:

| Property   | Description               |
|------------|---------------------------|
| background | Subcopy Background color. |

In order to render the component, use the following syntax:

```blade
<x-email::subcopy>
    ...
</x-email::subcopy>
```

#### Table

List of all properties Table component accepts is as follows:

| Property          | Description                                       |
|-------------------|---------------------------------------------------|
| background        | Table background color.                           |
| header-background | Table Header background color.                    |
| border-color      | Color of the lines between rows.                  |
| row-index         | Determine whether to show table row index column. |
| model             | Table Eloquent model.                             |
| columns           | Table headers.                                    |
| headers           | Table columns.                                    |

Table component comes with three ways in which you can populate the table with data:

###### String

```blade
<x-email::table headers="First Name, Last Name, Email" columns="1:John|Doe|john.doe@example.com, 2:Jane|Doe|jane.doe@example.com" />
```

###### Array

```php
$headers = ['First Name', 'Last Name', 'Email'];
$columns = [
    ['John', 'Doe', 'john.doe@example.com'],
    ['Jane', 'Doe', 'jane.doe@example.com'],
];
```

```blade
<x-email::table row-index="false" :headers="$headers" :columns="$columns" />
```

In both cases, following table would be generated:

![Hero Component content as a Slot](docs/images/Table%201.png)

###### Model

Let's say we have users table with the following data:

| id | first_name | last_name | email                | email_verified_at   | created_at          | updated_at          | role_id |
|----|------------|-----------|----------------------|---------------------|---------------------|---------------------|---------|
| 1  | John       | Doe       | john.doe@example.com | 2022-09-01 12:00:00 | 2022-09-30 22:00:00 | 2022-09-01 12:00:00 | 2       |
| 2  | Jane       | Doe       | jane.doe@example.com | 2022-09-01 10:00:00 | 2022-09-30 23:00:00 | 2022-09-01 12:00:00 | 3       |

passed from the controller:

```php
return view('welcome', [
    'users' => User::all();
]);
```

In order to use it with Table component, following syntax is used:

```blade
<x-email::table :model="$users" />
```

will generate following table:

![Table content using string or an array](docs/images/Table%202.png)

Table generated with model will create a header for each property of the model. For example, if we'd pass following
data:

```php
return view('welcome', [
    'users' => User::get([
        'first_name', 
        'last_name', 
        'email', 
        'email_verified_at as verified_at'
    ]);
]);
```

to the same blade from the example above, we'll ge the following output:

![Table content using model](docs/images/Table%203.png)

Table component comes with an option to render the content with Row Index cell by adding `row-index` property and
setting it to `true`.

```blade
<x-email::table row-index="true" :model="$users" />
```

Component above will render following table:

![Table content with row index](docs/images/Table%204.png)

#### Image

List of all properties Image component accepts is as follows:

| Property      | Description                                                           |
|---------------|-----------------------------------------------------------------------|
| src           | Image source.                                                         |
| alt           | Description of the image (screen readers skip an image without one).  |
| width         | Image width (defaults to `auto`).                                     |
| height        | Image height (defaults to `auto`).                                    |
| is-responsive | Determine whether the Image is Responsive (defaults to `false`).      |
| as-section    | Determine whether to display Image as a section (defaults to `true`). |

In order to render the component, use the following syntax:

```blade
<x-email::image />
```

By default, rendered image will not take more than it's width, no matter the screen size. If you add `is-responsive`
property, and set it to `true`, image will take full screen width on smaller size screens.

![Image responsiveness](docs/images/Image.gif)

Image component by default is rendered as a mail section, meaning `img` tag is wrapped
within [Mail Content component](#content) which will result in an image taking its own table row.

In case you'd like to include an image as a part of another component or simply render it as it is, add `is-section`
property and set it to `false`.

#### Button

List of all properties Button component accepts is as follows:

| Property   | Description                                                       |
|------------|-------------------------------------------------------------------|
| url        | Button link.                                                      |
| title      | Button title.                                                     |
| width      | Button width (defaults to `200`).                                 |
| height     | Button height (defaults to `40`).                                 |
| color      | Button color (defaults to `primary`).                             |
| text-color | Button text color (defaults to the one that goes with the color). |
| radius     | Corner radius in pixels (defaults to the theme's `radius`).       |

In order to render the component, use the following syntax:

```blade
<x-email::button />
```

If your Button is containing simple text/title, you can pass is as a property using the following syntax:

```blade
<x-email::button title="Button"/>
```

However, if you'd like to inject more complex HTML, use the
standard [Blade Slot syntax](https://laravel.com/docs/9.x/blade#slots):

```blade
<x-email::button>
    <em>Button</em>
</x-email::button>
```

The `color` property accepts `primary`, `black`, `white`, `grey`, `blue`, `green`, `yellow`, `brown`, `orange`, `red`,
`pink`, `purple` and `disabled`. Add `-t` to a name for an outlined button, such as `blue-t`. Its text has the color
of the outline, unless that is too pale to read, as with `yellow-t`. Change these colors or add your own in the
[theme](#theme):

```php
'theme' => [
    'buttons' => [
        'accent' => ['background' => '#be185d', 'text' => '#ffffff'],
    ],
],
```

```blade
<x-email::button url="https://example.com" color="accent-t">Button</x-email::button>
```

For a color used only once, pass it directly. Its text takes the theme's `primary_text`, or black or white when that is
hard to read on the color. Set `text-color` to choose another:

```blade
<x-email::button url="https://example.com" color="#fde68a" text-color="#78350f">Button</x-email::button>
```

#### New Line

List of all properties New Line component accepts is as follows:

| Property   | Description                      |
|------------|----------------------------------|
| height     | New Line Break height.           |
| background | New Line Break background color. |

In order to render the component, use the following syntax:

```blade
<x-email::new-line />
```

## Examples

#### Verify Email

Let's say we want to create a Verification Email that gets sent when the user successfully registers.

First, we'll create a Mail class using following artisan command:

    php artisan make:mail VerificationMail

Command above will create a `VerificationMail.php` Mail class with the same name in `app\Mail` directory.

Next step would be to attach data that we'll use to the class.

```php
class VerificationMail extends Mailable
{
    /**
     * Create a new message instance.
     */
    public function __construct(public User $user, public string $email, public string $token)
    {
        // 
    }
    
    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            from   : new Address('example@example.com', 'Example'),
            subject: 'Verify Email',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'mail.verification-mail',
        );
    }
}
```

Next step would be to create a [view](https://laravel.com/docs/9.x/mail#configuring-the-view). For this example, we'll
create `verify-email.blade.php` file in `resources/views/emails` directory.

Finally, we'll use Mail Components to create an HTML for aforementioned email.

Let's start with creating our basic Layout with Header and Footer. Blade syntax below:

```blade
<x-email::layout title="Verify Email">
    <x-email::header />
    
    <x-email::footer />
</x-email::layout>
```

will render following HTML:

![Verify Email Example 1](docs/images/Example%201.png)

Next, we'll add email content:

```blade
<x-email::layout title="Verify Email">
    <x-email::header />
    
    <x-email::content background="#FFFFFF">
        <h1>Hello, {{ $user->first_name }}!</h1>
        <p>Please click the button below to verify your email address.</p>
        <x-email::button url="{{ route('verify.email', ['user' => $user, 'token' => $token]) }}">Verify Email Address</x-email::button>
        <p>If you did not create an account, no further action is required.</p>
    </x-email::content>
    
    <x-email::footer />
</x-email::layout>
```

which will generate following HTML:

![Verify Email Example 2](docs/images/Example%202.png)

We'll add a Subcopy with verification link as a string in case the user has trouble verifying an email via button.

```blade
<x-email::layout title="Verify Email">
    <x-email::header />
    
    <x-email::content background="#FFFFFF">
        <h1>Hello, User!</h1>
        <p>Please click the button below to verify your email address.</p>
        <x-email::button url="{{ route('verify.email', ['user' => $user, 'token' => $token]) }}">Verify Email Address</x-email::button>
        <p>If you did not create an account, no further action is required.</p>
    </x-email::content>
    
    <x-email::subcopy>
        If you're having trouble clicking the "Verify Email Address" button, copy and paste the URL below into your web browser:
        <strong>{{ route('verify.email', ['user' => $user, 'token' => $token]) }}</strong>
    </x-email::subcopy>
    
    <x-email::footer />
</x-email::layout>
```

now, our email looks as follows:

![Verify Email Example 3](docs/images/Example%203.png)

## Customisation

### Config

- **prefix** - *Mail Components prefix, defaults to 'email' (E.g. <x-email::button>). Together with the separator it can't
  form `mail::`, which belongs to Laravel, so the components use `email::` instead.*


- **separator** - *Mail Components separator, defaults to '::' (E.g. <x-email::button>).*


- **plain_text** - *Determines whether emails are sent with a plain-text version (defaults to `true`). See
  [Plain text](#plain-text).*


- **theme** - *Array containing the colors, font and corners of every component. See [Theme](#theme).*


- **layout** - *Array containing Mail Components Layout settings.*
    - **font_link** - *Link to a web font, whose name goes in the theme's `font` (
      E.g. https://fonts.googleapis.com/css2?family=Roboto&display=swap).*
    - **background** - *Layout Component background color (defaults to the theme's `background`).*
    - **color** - *Text color (defaults to the theme's `text`).*


- **header** - *Array containing Mail Components Header settings.*
    - **show** - *Determines whether the Header Mail Component will be visible (defaults to `true`).*
    - **logo** - *Header logo (url or path to the asset).*
    - **width** - *Header logo width (if none passed, it'll take logo image width).*
    - **height** - *Header logo height (if none passed, it'll take logo image width).*


- **footer** - *Array containing Mail Components Footer settings.*
    - **show** - *Determines whether the Footer Mail Component will be visible (defaults to `true`).*
    - **show_copyright** - *Determines whether the Footer Mail Component copyright line will be visible (defaults
      to `true`).*
    - **address** - *Street address of your business.*
    - **city** - *City of your business.*
    - **state** - *State of your business.*
    - **zip** - *Zip code of your business.*
    - **phone** - *Phone number of your business.*


- **content** - *Array containing Mail Components Content settings.*
    - **background** - *Content Component background color.*


- **grid** - *Array containing Mail Components Grid settings.*
    - **background** - *Grid Component background color.*
    - **spacing** - *Renders spacing between Grid and other components (
      options: `none`, `top`, `bottom`, `top, bottom`).*


- **hero** - *Array containing Mail Components Hero settings.*
    - **background** - *Hero Component background color.*
    - **height** - *Hero Component height.*


- **subcopy** - *Array containing Mail Components Subcopy settings.*
    - **background** - *Subcopy Component background color.*


- **table** - *Array containing Mail Components Table settings.*
    - **row_index** - *Determines whether the Table component will be rendered with Row index column.*
    - **background** - *Table Component background color (defaults to the theme's `surface`).*
    - **header_background** - *Table Component header background color (defaults to the theme's `muted`).*
    - **border_color** - *Color of the lines between rows (defaults to the theme's `border`).*


- **image** - *Array containing Mail Components Image settings.*
    - **is_responsive** - *Determines whether the Image component will be responsive.*
    - **as_section** - *Determines whether the Image component will be rendered as a section or as plain image.*


- **button** - *Array containing Mail Components Button settings.*
    - **width** - *Button width (defaults to `200`).*
    - **height** - *Button height (defaults to `40`).*
    - **color** - *Button color (defaults to the theme's `primary`).*


- **new_line** - *Array containing Mail Components New Line settings.*
    - **height** - *New Line height (defaults to `16`).*
    - **background** - *New Line background color*

> **Note:** You might need to clear config cache using `php artisan cache:clear` command after you make changes
> to `.env` file.

### Publishing

When a component needs to change beyond its options, copy it into your app:

    php artisan mail-components:publish Header Footer Table

Leave the names out to copy every component your config lists:

    php artisan mail-components:publish

Each copied component gets three files, e.g. for the Button:

| File                                                    | What it is                                                                     |
|---------------------------------------------------------|--------------------------------------------------------------------------------|
| `app/View/Components/Mail/Button.php`                   | The class with the component's options                                         |
| `resources/views/components/mail/button.blade.php`      | The HTML                                                                       |
| `resources/views/components/mail/text/button.blade.php` | The [plain-text version](#plain-text). Delete it to have the HTML read instead |

The command also points the component at its copy in `config/mail_components.php`, publishing that file first if your app
doesn't have it. Your emails keep their tags, and look the same until you change the copy. Components that use it inside
their own templates, such as the Button in the Hero, pick up your copy too.

Files you already have are kept, and `--force` overwrites them with the package's.

### Restoring

Go back to the package's components with:

    php artisan mail-components:restore Header Footer Table

Leave the names out to restore every copied component:

    php artisan mail-components:restore

Your copies stay in the app, so publishing the component again brings them back. To remove them as well, changes included,
add `--delete`:

    php artisan mail-components:restore Header Footer Table --delete

> **Note:** Both commands clear the compiled views. If your app caches its config, run `php artisan config:clear` too, and
> `php artisan queue:restart` if it sends emails from a queue.

## Local development

Everything needed to work on the package runs in Docker. Start the containers with:

    docker compose up -d

Include the browser used by browser tests with:

    docker compose --profile browser up -d

Open a shell in the PHP container with:

    docker compose exec php sh

Install the PHP dependencies with:

    docker compose exec php composer install

Once they are installed, the PHP container serves a Testbench app on http://localhost:8000, or on the `APP_PORT` set in `.env`. Try components by hand in a playground of your own, kept in `workbench/` and set up in a `testbench.yaml` that takes the place of the committed `testbench.yaml.dist`. Git ignores both, so the playground stays local and never has to match the tests, which bring the emails they need.

Run the tests, the tests with coverage, or the browser tests with:

    docker compose exec php composer test
    docker compose --profile coverage run --rm coverage composer test:coverage
    docker compose exec php composer test:browser

The tests with coverage fail unless every line in `src` is covered. Browse the report in `build/coverage/index.html` to see what is missing.

Browser tests need the browser container running. Watch them live through noVNC on http://localhost:7900, or on the `SELENIUM_VNC_PORT` set in `.env`.

Test against Laravel 12 or 13 by switching the installed version:

    docker compose exec php composer update --with "laravel/framework:^12.0"
    docker compose exec php composer update --with "laravel/framework:^13.0"

Stop the containers with:

    docker compose --profile browser down

To use other ports, or a user ID other than `1000`, copy `.env.example` to `.env` and change the values there.

## License

The MIT License (MIT). Please see [License File](LICENSE) for more information.
