# Image

The Image component shows a picture, such as a photo or an illustration. On its own it is a section of the email, with
the image centered and room above and below it. It can also go inside other components, next to their text.

| Light                                                           | Dark                                                          |
|-----------------------------------------------------------------|---------------------------------------------------------------|
| ![An image between a heading and text, light](images/light.png) | ![An image between a heading and text, dark](images/dark.png) |

## Usage

Place it in the Layout, between the sections it belongs to:

```blade
<x-email::layout>
    <x-email::content background="surface">
        <h1>Hello John Doe!</h1>
    </x-email::content>

    <x-email::image src="https://example.com/hills.png" alt="Green hills under a sunny sky" />

    <x-email::content>
        <p>Lorem ipsum dolor sit amet.</p>
    </x-email::content>
</x-email::layout>
```

The Image renders inside a [Content](../../Content/docs/README.md):

```html
<img class="img" style="display: block; width: 568px; max-width: 100%; height: auto; border: 0;" src="https://example.com/hills.png" alt="Green hills under a sunny sky" width="568" border="0">
```

## Attributes

| Attribute       | Default                      | Description                                                       |
|-----------------|------------------------------|-------------------------------------------------------------------|
| `src`           |                              | Full address of the image. Required.                              |
| `alt`           | none                         | Description of what the image shows. Leave it out for decoration. |
| `width`         | `image.width` config         | Width in pixels, as a whole number without a unit.                |
| `height`        | none                         | Height in pixels, as a whole number without a unit.               |
| `is-responsive` | `image.is_responsive` config | Whether the image fills the screen on phones, `true` or `false`.  |
| `as-section`    | `image.as_section` config    | Whether the image is a section of its own, `true` or `false`.     |

Every other attribute, such as `id`, `class` or `style`, goes on the `<img>` tag.

The config values live in `mail_components.php`:

```php
'image' => [
    'width' => 600,
    'is_responsive' => false,
    'as_section' => true,
],
```

## Source

Use the full address of an image anyone can open, such as `https://example.com/hills.png`, since the email is read away
from your app. `asset('images/hills.png')` gives one for a file in your `public` folder:

```blade
<x-email::image :src="asset('images/hills.png')" alt="Green hills under a sunny sky" />
```

A PNG, JPG or GIF shows in every client; SVG and WebP do not.

## Size

Without a `width`, the image is as wide as the email allows: 568px as a section, which keeps 16px on both sides, and
600px inside other components. The `image.width` config changes that default. Set `width` to the size the image should
have:

```blade
<x-email::image src="https://example.com/icon.png" alt="Freddie waving" width="120" height="60" />
```

Most clients keep the proportions of the image on their own and only use the `width`, so a wide image shrinks to fit a
phone. Classic Outlook uses the `width` and `height` as given, so set both in the proportions of the image there, or
only the `width`.

A `width` wider than the email, such as `1200`, becomes 568px or 600px, and the `height` shrinks with it, so the image
can't stretch the email in classic Outlook, which doesn't shrink images on its own. For sharp images on high-resolution
screens, upload an image twice as large as its `width`.

## Phones

An image narrower than the screen keeps its size on phones. To make it fill the screen there, as a photo often should,
set `is-responsive`:

```blade
<x-email::image src="https://example.com/photo.png" alt="Lorem ipsum" width="300" is-responsive="true" />
```

Below 576px, it takes the whole width of the section and keeps its proportions. Set the config's `is_responsive` to
`true` to do this for every Image.

## Inside other components

Turn the section off with `as-section="false"`, or `:as-section="false"`, to place the image inside other components or
your own HTML. Only the `<img>` tag renders, and it follows the alignment of the text around it:

```blade
<x-email::content>
    <p>Lorem ipsum dolor sit amet.</p>
    <x-email::image src="https://example.com/icon.png" alt="Freddie waving" width="120" as-section="false" />
</x-email::content>
```

Set the config's `as_section` to `false` to make this the default.

## Dark mode

Images look the same in both modes, and the color behind a section shows around them. An image with a transparent
background, such as a dark logo, can be hard to see in dark mode, so give it a background of its own. See
[Dark mode](../../../../docs/theming.md#dark-mode) for the palette.

## Plain text

In the plain-text version, the image is its `alt` text, as a block of its own, or inside the text around it with
`as-section="false"`. An image without `alt` leaves nothing. See
[Plain text](../../../../docs/writing-emails.md#plain-text) for how the version is made.

## Accessibility

Screen readers read the `alt` text in place of the image, and skip the image when it has none. Describe what the image
shows and why it is there, such as "Green hills under a sunny sky", rather than "image" or its file name. Leave `alt` out
for an image that is only decoration. Clients that block images show the `alt` text instead, so keep what readers need
to act on in the text, not only in an image.
