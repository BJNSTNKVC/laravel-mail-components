<?php

use Bjnstnkvc\MailComponents\Components\Button\View\Components\Button;
use Bjnstnkvc\MailComponents\Components\Content\View\Components\Content;
use Bjnstnkvc\MailComponents\Components\Footer\View\Components\Footer;
use Bjnstnkvc\MailComponents\Components\Grid\View\Components\Grid;
use Bjnstnkvc\MailComponents\Components\Header\View\Components\Header;
use Bjnstnkvc\MailComponents\Components\Hero\View\Components\Hero;
use Bjnstnkvc\MailComponents\Components\Image\View\Components\Image;
use Bjnstnkvc\MailComponents\Components\Layout\View\Components\Layout;
use Bjnstnkvc\MailComponents\Components\Spacer\View\Components\Spacer;
use Bjnstnkvc\MailComponents\Components\Subcopy\View\Components\Subcopy;
use Bjnstnkvc\MailComponents\Components\Table\View\Components\Table;

return [

    /*
    |--------------------------------------------------------------------------
    | Components
    |--------------------------------------------------------------------------
    |
    | Here you may specify which components are registered, keyed by the tag
    | name they are rendered with. Comment out any component you don't use
    | and it will no longer be loaded by the package.
    |
    */

    'components' => [
        'button' => Button::class,
        'content' => Content::class,
        'footer' => Footer::class,
        'grid' => Grid::class,
        'header' => Header::class,
        'hero' => Hero::class,
        'image' => Image::class,
        'layout' => Layout::class,
        'spacer' => Spacer::class,
        'subcopy' => Subcopy::class,
        'table' => Table::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Tag Prefix & Separator
    |--------------------------------------------------------------------------
    |
    | The prefix and separator make up the start of every component tag. By
    | default components are rendered as <x-email::button>, while setting the
    | separator to "-" renders them as <x-email-button> instead. The "mail::"
    | tags belong to Laravel's markdown mail, so they fall back to "email::".
    |
    */

    'prefix' => 'email',

    'separator' => '::',

    /*
    |--------------------------------------------------------------------------
    | Dark Mode
    |--------------------------------------------------------------------------
    |
    | This option determines whether emails switch to the theme's dark colors
    | for readers in dark mode, in the email clients that allow it. Disable
    | it to send every email in its light colors only.
    |
    */

    'dark_mode' => true,

    /*
    |--------------------------------------------------------------------------
    | Plain Text
    |--------------------------------------------------------------------------
    |
    | This option determines whether every email built from the Layout is
    | sent with a plain-text version, taken from the same template. Emails
    | that define a text view of their own keep it.
    |
    */

    'plain_text' => true,

    /*
    |--------------------------------------------------------------------------
    | Notification Template
    |--------------------------------------------------------------------------
    |
    | This option determines whether Laravel's notifications, such as the
    | password reset email, are sent with a template built from the package
    | components instead of Laravel's own. The install command enables it.
    |
    */

    'notifications' => false,

    /*
    |--------------------------------------------------------------------------
    | Theme
    |--------------------------------------------------------------------------
    |
    | Here you may define your brand's colors, font and corner radius, which
    | every component and the package's markdown theme follow. Colors may be
    | used by name in the settings below, such as "surface", and any value
    | you leave out keeps its default.
    |
    | The font is always followed by "sans-serif" and the radius is given in
    | pixels. Buttons may use any of the named colors, and adding "-t" to a
    | name outlines the button instead, such as "blue-t". The "dark" colors
    | replace the ones above in dark mode, and colors without a dark version
    | look the same in both modes.
    |
    */

    'theme' => [
        'primary' => '#000000',
        'primary_text' => '#ffffff',
        'text' => '#000000',
        'background' => '#f2f2f2',
        'surface' => '#ffffff',
        'muted' => '#eae9e9',
        'border' => '#dcdbdb',

        'font' => 'Segoe UI, -apple-system, BlinkMacSystemFont, Roboto, Helvetica, Arial',

        'radius' => 24,

        'buttons' => [
            'black' => ['background' => '#000000', 'text' => '#ffffff'],
            'white' => ['background' => '#ffffff', 'text' => '#000000'],
            'grey' => ['background' => '#736f6e', 'text' => '#ffffff'],
            'blue' => ['background' => '#0f7bb9', 'text' => '#ffffff'],
            'green' => ['background' => '#4b8233', 'text' => '#ffffff'],
            'yellow' => ['background' => '#ffdb58', 'text' => '#000000'],
            'brown' => ['background' => '#806517', 'text' => '#ffffff'],
            'orange' => ['background' => '#c05708', 'text' => '#ffffff'],
            'red' => ['background' => '#d62d30', 'text' => '#ffffff'],
            'pink' => ['background' => '#d6336c', 'text' => '#ffffff'],
            'purple' => ['background' => '#8d56e0', 'text' => '#ffffff'],
            'disabled' => ['background' => 'muted', 'text' => '#696564'],
        ],

        'dark' => [
            'primary' => '#ffffff',
            'primary_text' => '#000000',
            'text' => '#f2f2f2',
            'background' => '#121212',
            'surface' => '#1e1e1e',
            'muted' => '#2d2d2d',
            'border' => '#404040',

            'buttons' => [
                'black' => ['background' => '#ffffff', 'text' => '#000000'],
                'disabled' => ['background' => 'muted', 'text' => '#a3a3a3'],
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Layout
    |--------------------------------------------------------------------------
    |
    | These options control the Layout every email is wrapped in. The font
    | link is the address of a web font's stylesheet, loaded in every email,
    | while the background and color set the email's own colors.
    |
    */

    'layout' => [
        'font_link' => null,
        'background' => 'background',
        'color' => 'text',
    ],

    /*
    |--------------------------------------------------------------------------
    | Header
    |--------------------------------------------------------------------------
    |
    | These options control the Header at the top of an email. It shows the
    | logo, or the application's name without one, linked to the given URL
    | or the application's own. The logo's size is given in pixels.
    |
    */

    'header' => [
        'show' => true,
        'app_url' => null,
        'logo' => null,
        'width' => 75,
        'height' => 75,
    ],

    /*
    |--------------------------------------------------------------------------
    | Footer
    |--------------------------------------------------------------------------
    |
    | These options control the Footer at the bottom of an email and the
    | contact details it lists. Details you leave empty are not shown, and
    | the copyright line may be hidden on its own.
    |
    */

    'footer' => [
        'show' => true,
        'show_copyright' => true,
        'email' => null,
        'address' => null,
        'city' => null,
        'state' => null,
        'zip' => null,
        'country' => null,
        'phone' => null,
    ],

    /*
    |--------------------------------------------------------------------------
    | Content
    |--------------------------------------------------------------------------
    |
    | This option controls the background of the Content component, as the
    | name of a theme color or a CSS color.
    |
    */

    'content' => [
        'background' => 'transparent',
    ],

    /*
    |--------------------------------------------------------------------------
    | Grid
    |--------------------------------------------------------------------------
    |
    | These options control the background of the Grid component and the
    | space it leaves above and below its columns.
    |
    | Supported spacing: "top", "bottom", "top, bottom", "none"
    |
    */

    'grid' => [
        'background' => 'transparent',
        'spacing' => 'top, bottom',
    ],

    /*
    |--------------------------------------------------------------------------
    | Hero
    |--------------------------------------------------------------------------
    |
    | These options control the background of the Hero component, as a theme
    | color, a CSS color or an image, and its smallest height in pixels.
    |
    */

    'hero' => [
        'background' => 'transparent',
        'height' => 400,
    ],

    /*
    |--------------------------------------------------------------------------
    | Subcopy
    |--------------------------------------------------------------------------
    |
    | This option controls the background of the Subcopy component, as the
    | name of a theme color or a CSS color.
    |
    */

    'subcopy' => [
        'background' => 'transparent',
    ],

    /*
    |--------------------------------------------------------------------------
    | Table
    |--------------------------------------------------------------------------
    |
    | These options control the colors of the Table component's rows, header
    | and lines, and whether a first column numbers the rows.
    |
    */

    'table' => [
        'row_index' => false,
        'background' => 'surface',
        'header_background' => 'muted',
        'border_color' => 'border',
    ],

    /*
    |--------------------------------------------------------------------------
    | Image
    |--------------------------------------------------------------------------
    |
    | These options control the width of the Image component in pixels,
    | whether it fills the screen on phones and whether it is rendered as a
    | section of its own.
    |
    */

    'image' => [
        'width' => 600,
        'is_responsive' => false,
        'as_section' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Button
    |--------------------------------------------------------------------------
    |
    | These options control the size of the Button component in pixels and
    | its color, as the name of a button color from the theme or a CSS color.
    |
    */

    'button' => [
        'width' => 200,
        'height' => 40,
        'color' => 'primary',
    ],

    /*
    |--------------------------------------------------------------------------
    | Spacer
    |--------------------------------------------------------------------------
    |
    | These options control the height of the Spacer component in pixels and
    | its background, as the name of a theme color or a CSS color.
    |
    */

    'spacer' => [
        'height' => 16,
        'background' => 'transparent',
    ],

];
