@verbatim
## Mail Components

`bjnstnkvc/mail-components` provides Blade components for Laravel emails. They carry their styles inline, follow one
theme from the config, turn dark with the reader, keep their shape in classic Outlook and send a plain-text version
along with every email.

### Components

- `<x-email::layout>` is the base of every email. Every other component goes inside it.
- `<x-email::header>` shows the app's logo, or its name, linked to the app. It goes first.
- `<x-email::footer>` shows contact details and a copyright line. It goes last.
- `<x-email::content>` is a section for text and HTML of your own.
- `<x-email::grid>` places up to four columns side by side, which stack on phones.
- `<x-email::hero>` is a large banner with a heading, text and a button.
- `<x-email::subcopy>` is small print, such as the address of a button's link.
- `<x-email::table>` shows rows of data under a header row, from text, arrays or models.
- `<x-email::image>` shows a picture that fits the email and the screen.
- `<x-email::button>` is a link drawn as a button in every client.
- `<x-email::spacer>` adds vertical space, or a line with a background.

The tag prefix and separator come from the `prefix` and `separator` values in `config/mail_components.php`, so follow
them when an app has changed them, e.g. `<x-brand-button>`.

### Rules

- Write emails as Mailables with a `view`, and start the view with `<x-email::layout>`. Never use `<x-mail::...>` tags
  for these components: they belong to Laravel's markdown emails and notifications.
- Use the components for layout instead of writing tables, wrappers or buttons by hand. Text and HTML of your own can
  go between and inside them.
- Style your own HTML with the `style` attribute. Email clients strip classes and stylesheets, so do not use Tailwind,
  CSS variables, flexbox, grid, JavaScript or a `<style>` tag of your own outside the Layout's `head` slot.
- Prefer theme color names, such as `background="surface"`, to colors of your own: theme colors turn dark with the
  email, while a hex color stays the same in dark mode. Give your own links `style="color: inherit;"`.
- Use full addresses for images and links, e.g. `asset('images/logo.png')` or `route('orders.show', $order)`. Images
  should be PNG, JPG or GIF, never SVG.
- `width`, `height` and `radius` take whole numbers without a unit, e.g. `width="120"`. `"120px"` is an error.
- Options such as `show-logo`, `row-index` or `is-responsive` take `"true"` or `"false"`, or a bound value such as
  `:show="false"`. Leave them out to use the config default.
- Text in attributes is escaped. Put HTML in the slots instead, e.g. `<x-slot:title>` on a Hero.
- Use a Spacer for room between sections and buttons instead of `<br>` or empty paragraphs, and a Grid to place buttons
  side by side.
- Set the Layout's `preview` for the text inboxes show next to the subject. Do not add a hidden preheader yourself.
- Every email built from the Layout gets a plain-text version from the same template. Do not write a `text` view for
  it, and give images an `alt` so the text version can describe them.
- For Laravel's markdown emails and notifications, run `php artisan mail-components:install` instead of publishing and
  rewriting Laravel's mail views.
- Set defaults such as colors, the logo or the footer's address once in `config/mail_components.php`, not on every
  tag. To change a component beyond its attributes, run `php artisan mail-components:publish <Name>`.

### Example

```blade
<x-email::layout
    title="Your order"
    preview="Your order is on its way."
>
    <x-email::header />

    <x-email::content background="surface">
        <h1>Hello {{ $user->name }}!</h1>
        <p>Your order is on its way.</p>

        <x-email::button :url="route('orders.show', $order)">
            Track Order
        </x-email::button>
    </x-email::content>

    <x-email::table
        headers="Item, Quantity"
        :rows="$order->items->map(fn ($item) => [$item->name, $item->quantity])->all()"
    />

    <x-email::subcopy>
        <p>Lorem ipsum dolor sit amet.</p>
    </x-email::subcopy>

    <x-email::footer />
</x-email::layout>
```

For every attribute of each component, use the `mail-components-development` skill.
@endverbatim
