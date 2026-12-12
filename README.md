# Laravel Mail Components Library

A collection of pre-made simple Laravel Blade mail components.

## Installation & setup

The package needs PHP 8.3 or newer and Laravel 12 or 13.

You can install the package via composer:

    composer require bjnstnkvc/mail-components

The package will automatically register its service provider. Then make Laravel's markdown emails and notifications
match the components with:

    php artisan mail-components:install

This publishes the `mail_components.php` config file if your app doesn't have it, and turns on the
[notification template](#notification-template) there. It also sets the
[markdown theme](#markdown-emails-and-notifications) in `config/mail.php`, adding a `markdown` section to the file when
it has none, or publishing Laravel's file first when your app doesn't have it. The theme stays the default of
`MAIL_MARKDOWN_THEME`, so the command warns you when your `.env` file sets another one. Running it again changes
nothing, and a setting it can't find is left for you to change by hand, with a message saying which one. If your app
caches its config, run `php artisan config:clear` afterwards.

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

The [notification template](#notification-template) uses Laravel's own lines instead, so it follows the translations
your app has for Laravel's notifications.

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
verification, can look like the components too. `php artisan mail-components:install` sets their theme for you, or set
it in your `.env` file yourself, and there is nothing to publish:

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

#### Notification template

The theme styles Laravel's own notification template, so its logo and footer still come from Laravel's layout. To send
notifications with a template built from the components instead, with the Header and Footer as you set them up, turn it
on in the config file, or let `php artisan mail-components:install` do it:

```php
'notifications' => true,
```

Every notification that uses Laravel's template, such as password reset and email verification, then goes out with the
Layout, Header, Content, Button, Subcopy and Footer components, also when you preview it by returning its `MailMessage`
from a route. The greeting, lines, button, sign-off and the address below the button stay where Laravel puts them:

```php
return (new MailMessage)
    ->greeting('Hello John Doe!')
    ->line('Please verify your email address, or read the **docs** first.')
    ->action('Verify Email Address', 'https://example.com/verify')
    ->salutation('Thanks, Freddie');
```

Lines keep their markdown, such as `**bold**` and `[links](https://example.com)`, and the button is green for `success()`
notifications and red for `error()` ones. The text comes from Laravel's own lines, such as `Hello!` and `Regards,`, so
the translations your app has for Laravel's notifications apply as they are. The plain-text version is built from the
components, like the text of every other email.

The template doesn't need the markdown theme, as the components bring their own styles. Notifications that set a
template of their own with the `markdown`, `view` or `template` method keep it.

### Mail Components

In order to use the Mail components, use standard Blade Component syntax from
the [docs](https://laravel.com/docs/9.x/blade#rendering-components). By default, the Mail
components can be used with the `email` prefix.

Tags starting with `mail::`, such as `<x-mail::button>`, belong to Laravel's own markdown emails and notifications. The
package never registers them, so those emails keep working as Laravel ships them.

#### Layout

```blade
<x-email::layout title="Welcome" preview="Your account is ready.">
    ...
</x-email::layout>
```

The base of every email, which centers your content in a 600px wide column and sets its background, font, language and
the preview text inboxes show next to the subject.
See the [Layout docs](src/Components/Layout/docs/README.md) for everything it does.

#### Header

```blade
<x-email::header logo="https://example.com/logo.png" width="120" height="30" />
```

Your logo, or your app's name when there is no logo, linked to your app, with room for text of your own below it.
See the [Header docs](src/Components/Header/docs/README.md) for everything it does.

#### Footer

```blade
<x-email::footer email="john@example.com" address="123 Main Street" city="Rome" country="Italy" phone="+1 555 0100" />
```

Your contact details, linked so readers can write, find or call you, above a copyright line.
See the [Footer docs](src/Components/Footer/docs/README.md) for everything it does.

#### Content

```blade
<x-email::content background="surface">
    <h1>Hello John Doe!</h1>
    <p>Lorem ipsum dolor sit amet.</p>
</x-email::content>
```

A section for text and HTML of your own, which centers it, keeps space around it and can have a background.
See the [Content docs](src/Components/Content/docs/README.md) for everything it does.

#### Grid

```blade
<x-email::grid columns="2" one="Lorem ipsum dolor sit amet." two="Consectetur adipiscing elit." />
```

Up to four columns side by side, from attributes or slots, which stack below each other on phones.
See the [Grid docs](src/Components/Grid/docs/README.md) for everything it does.

#### Hero

```blade
<x-email::hero title="Welcome, John Doe" subtitle="Lorem ipsum dolor sit amet." button="Get started" button-url="https://example.com/start" />
```

A large banner with a heading, a line of text and a button, centered on a background color or image.
See the [Hero docs](src/Components/Hero/docs/README.md) for everything it does.

#### Subcopy

```blade
<x-email::subcopy>
    <p>If the button doesn't work, copy this address into your browser: https://example.com/verify</p>
</x-email::subcopy>
```

Small print in smaller, centered text with room around it, such as the address of a link in case its button doesn't work.
See the [Subcopy docs](src/Components/Subcopy/docs/README.md) for everything it does.

#### Table

```blade
<x-email::table headers="First name, Last name, Email" rows="1:John|Doe|john@example.com, 2:Jane|Doe|jane@example.com" />
```

Rows of data under a header row, written as text, given as arrays or taken from a collection of models.
See the [Table docs](src/Components/Table/docs/README.md) for everything it does.

#### Image

```blade
<x-email::image src="https://example.com/hills.png" alt="Green hills under a sunny sky" width="300" />
```

A picture in a section of its own, or inside other components with `as-section="false"`. Without a `width`, it is as
wide as the email. See the [Image docs](src/Components/Image/docs/README.md) for everything it does.

#### Button

```blade
<x-email::button url="https://example.com" color="blue">Open</x-email::button>
```

A link that looks like a button in every client, in one of the theme's colors or a color of your own. Add `-t` to a name
for an outline, such as `blue-t`. See the [Button docs](src/Components/Button/docs/README.md) for everything it does.

#### Spacer

```blade
<x-email::spacer height="32" />
```

Vertical space between or inside components, which has the same height in every client. With a background, it doubles as
a line. See the [Spacer docs](src/Components/Spacer/docs/README.md) for everything it does.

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


- **notifications** - *Determines whether Laravel's notifications use the template built from the components (defaults
  to `false`). See [Notification template](#notification-template).*


- **theme** - *Array containing the colors, font and corners of every component. See [Theme](#theme).*


- **layout** - *Array containing Mail Components Layout settings.*
    - **font_link** - *Link to a web font, whose name goes in the theme's `font` (
      E.g. https://fonts.googleapis.com/css2?family=Roboto&display=swap).*
    - **background** - *Layout Component background color (defaults to the theme's `background`).*
    - **color** - *Text color (defaults to the theme's `text`).*


- **header** - *Array containing Mail Components Header settings.*
    - **show** - *Determines whether the Header shows the logo or app name (defaults to `true`).*
    - **app_url** - *Address the logo or app name opens (defaults to `APP_URL`).*
    - **logo** - *Full address of the logo image (defaults to none, which shows the app name).*
    - **width** - *Header logo width in pixels (defaults to `75`).*
    - **height** - *Header logo height in pixels (defaults to `75`).*


- **footer** - *Array containing Mail Components Footer settings.*
    - **show** - *Determines whether the Footer Mail Component will be visible (defaults to `true`).*
    - **show_copyright** - *Determines whether the Footer Mail Component copyright line will be visible (defaults
      to `true`).*
    - **email** - *Email address of your business.*
    - **address** - *Street address of your business.*
    - **city** - *City of your business.*
    - **state** - *State of your business.*
    - **zip** - *Zip code of your business.*
    - **country** - *Country of your business.*
    - **phone** - *Phone number of your business.*


- **content** - *Array containing Mail Components Content settings.*
    - **background** - *Content background color.*


- **grid** - *Array containing Mail Components Grid settings.*
    - **background** - *Grid Component background color.*
    - **spacing** - *Space above and below the Grid's columns (options: `none`, `top`, `bottom`, `top, bottom`).*


- **hero** - *Array containing Mail Components Hero settings.*
    - **background** - *Hero Component background, as a color or an image address.*
    - **height** - *Hero Component smallest height in pixels.*


- **subcopy** - *Array containing Mail Components Subcopy settings.*
    - **background** - *Subcopy background color.*


- **table** - *Array containing Mail Components Table settings.*
    - **row_index** - *Whether the Table component numbers its rows.*
    - **background** - *Table Component background color (defaults to the theme's `surface`).*
    - **header_background** - *Table Component header background color (defaults to the theme's `muted`).*
    - **border_color** - *Color of the lines between rows (defaults to the theme's `border`).*


- **image** - *Array containing Mail Components Image settings.*
    - **width** - *Image width in pixels when none is given (defaults to `600`, the width of the email).*
    - **is_responsive** - *Determines whether the Image component will be responsive.*
    - **as_section** - *Determines whether the Image component will be rendered as a section or as plain image.*


- **button** - *Array containing Mail Components Button settings.*
    - **width** - *Button width in pixels (defaults to `200`).*
    - **height** - *Button height in pixels (defaults to `40`).*
    - **color** - *Button color (defaults to the theme's `primary`).*


- **spacer** - *Array containing Mail Components Spacer settings.*
    - **height** - *Spacer height in pixels (defaults to `16`).*
    - **background** - *Spacer background color.*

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
