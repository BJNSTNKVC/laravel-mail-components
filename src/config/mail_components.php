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
    | Mail Components
    |--------------------------------------------------------------------------
    |
    | Here you may specify which components you would like to use as well
    | as their default behaviours.
    |
    */

    // List of all Components that are going to be loaded. Feel free to comment out the components you don't need.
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

    // Mail Components prefix (E.g. <x-email::button>). The 'mail::' tags belong to Laravel, so 'email::' takes their place.
    'prefix' => 'email',

    // Mail Components separator (E.g. <x-email::button>).
    'separator' => '::',

    // Switch to the theme's dark colors for readers in dark mode, in the email clients that allow it.
    'dark_mode' => true,

    // Send a plain-text version with every email built from the Layout component, unless the email has its own.
    'plain_text' => true,

    // Send Laravel's notifications, such as password resets, with a template built from the components.
    'notifications' => false,

    // Your brand. Components below can use its colors by name (E.g. 'surface'). Values you leave out keep their defaults.
    'theme' => [
        'primary' => '#000000',
        'primary_text' => '#ffffff',
        'text' => '#000000',
        'background' => '#f2f2f2',
        'surface' => '#ffffff',
        'muted' => '#eae9e9',
        'border' => '#dcdbdb',

        // Font family, followed by 'sans-serif' in every email.
        'font' => 'Segoe UI, -apple-system, BlinkMacSystemFont, Roboto, Helvetica, Arial',

        // Corner radius in pixels.
        'radius' => 24,

        // Button colors besides 'primary'. Adding '-t' to a name outlines the button instead (E.g. 'blue-t').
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

        // The colors above in dark mode. Colors without a dark version look the same in both modes.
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

    // Mail Layout component settings.
    'layout' => [
        'font_link' => null,
        'background' => 'background',
        'color' => 'text',
    ],

    // Mail Header component settings.
    'header' => [
        'show' => true,
        'app_url' => null,
        'logo' => null,
        'width' => 75,
        'height' => 75,
    ],

    // Mail Footer component info.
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

    // Mail Content component settings.
    'content' => [
        'background' => 'transparent',
    ],

    // Mail Grid component settings.
    'grid' => [
        'background' => 'transparent',
        'spacing' => 'top, bottom',
    ],

    // Mail Hero component settings.
    'hero' => [
        'background' => 'transparent',
        'height' => 400,
    ],

    // Mail Subcopy component settings.
    'subcopy' => [
        'background' => 'transparent',
    ],

    // Mail Table component settings.
    'table' => [
        'row_index' => false,
        'background' => 'surface',
        'header_background' => 'muted',
        'border_color' => 'border',
    ],

    // Mail Image component settings.
    'image' => [
        'width' => 600,
        'is_responsive' => false,
        'as_section' => true,
    ],

    // Mail Button component settings.
    'button' => [
        'width' => 200,
        'height' => 40,
        'color' => 'primary',
    ],

    // Mail Spacer component settings.
    'spacer' => [
        'height' => 16,
        'background' => 'transparent',
    ],
];
