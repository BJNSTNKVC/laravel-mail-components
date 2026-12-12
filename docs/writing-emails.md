# Writing Emails

Components go in the view of a Mailable, like any other Blade component. Every email starts with a
[Layout](../src/Components/Layout/docs/README.md), and the other components go inside it in the order they show.

## A whole email

Create a Mailable with a view of its own:

```bash
php artisan make:mail VerifyEmail --view=mail.verify-email
```

Pass it what the email needs:

```php
class VerifyEmail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(public User $user, public string $url)
    {
        //
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Verify Email Address',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'mail.verify-email',
        );
    }
}
```

Start `resources/views/mail/verify-email.blade.php` with the Layout, the Header and the Footer. The `preview` is the
line inboxes show next to the subject:

```blade
<x-email::layout
    title="Verify Email Address"
    preview="One click and your account is ready."
>
    <x-email::header />

    <x-email::footer />
</x-email::layout>
```

Add the message in a Content between them, with a Button for the link:

```blade
<x-email::content background="surface">
    <h1>Hello {{ $user->name }}!</h1>
    <p>Please click the button below to verify your email address.</p>

    <x-email::button :url="$url">
        Verify Email Address
    </x-email::button>

    <p>If you did not create an account, no further action is required.</p>
</x-email::content>
```

Finish with a Subcopy below it, for readers whose client doesn't open the button:

```blade
<x-email::subcopy>
    <p>
        If you're having trouble clicking the button, copy this address into your web browser:
        <a href="{{ $url }}" style="color: inherit;">{{ $url }}</a>
    </p>
</x-email::subcopy>
```

Send it like any other Mailable:

```php
Mail::to($user)->send(new VerifyEmail($user, $url));
```

## Your own HTML

Components carry their styles inline, so emails look the same in clients that strip stylesheets. Each one renders a
table of its own, so you can place text and HTML of your own between and inside them, and nest components in each
other.

Headings, paragraphs, lists and links of your own keep the styles email clients give them. Style them with the `style`
attribute, and follow the theme's dark colors with the classes in [Dark mode](theming.md#dark-mode).

Tags start with `email::` by default, as tags starting with `mail::`, such as `<x-mail::button>`, belong to Laravel's
own markdown emails and notifications. The package never registers them, so those emails keep working as Laravel ships
them. See [Tags](configuration.md#tags) to change the prefix.

## Plain text

Every email built from the Layout is sent with a plain-text version too, for readers and clients that prefer it. It
comes from the same template, so there is nothing to write or set up. This content:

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

Each component has a text version of its own. The Header shows your app's name and address, an Image its `alt` text,
and a Table lists each row with its headers. Your own HTML is turned into text as well, and anything hidden with the
`hidden` attribute or `display: none` is left out.

The template is rendered once more for the text, when the email is sent, so you won't see it in a browser preview or in
the `assertSeeInText` method of a Mailable. Emails that set a `text` view of their own keep it. To send HTML only, set
`plain_text` to `false` in the [config file](configuration.md).

## Accessibility

Emails built from the components read naturally in a screen reader. Tables that only lay out the email, and the space
between sections, are never announced. A Table's headers are read along with its cells, and the Hero's title is a
heading. There is nothing to set up, but a few things depend on your content:

- **Language**: the email says it is written in your app's locale, so it is read with the right voice. A Mailable sent
  with the `locale` method uses that one. Languages such as Arabic and Hebrew are laid out from right to left. To write
  an email in another language, set `lang` on the Layout, e.g. `lang="es"`. Text the components write themselves keeps
  following the locale (see [Translations](configuration.md#translations)).
- **Headings**: use `<h1>` for the title of the email, and `<h2>` and `<h3>` below it, instead of large or bold text.
  Readers jump from one heading to the next.
- **Images**: describe what an Image shows in its `alt`. Leave it out when the image is only decoration, and it is
  skipped.
- **Buttons and links**: use a text that makes sense on its own, such as "Verify Email Address" instead of "Click here".
- **Colors**: the default colors have a contrast of at least 4.5:1, in light and dark mode. Check the ones you set
  yourself, such as `primary` with `primary_text`, with a
  [contrast checker](https://webaim.org/resources/contrastchecker/).

## Classic Outlook

Classic Outlook for Windows renders emails with Word's engine, so the components add markup that only it reads. Buttons
keep their shape, color and corners, the Hero shows its background image, and the email stays 600px wide. There is
nothing to set up, and no other client is affected. A few things differ there:

- Buttons keep the size given by `width` and `height`, so set a `width` that fits a longer title.
- Buttons over a Hero's background image have square corners, as Outlook can't show one shape inside another.
- A Hero's background image is 600px wide, so place the Hero directly in the Layout.
- Web fonts don't show. Text uses the first font in the theme's `font` that Windows has, or Arial, so list one after the
  web font, e.g. `Roboto, Verdana`.
