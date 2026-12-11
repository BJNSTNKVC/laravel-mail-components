<?php

use Bjnstnkvc\MailComponents\Components\Button\View\Components\Button;
use Bjnstnkvc\MailComponents\Components\Content\View\Components\Content;
use Bjnstnkvc\MailComponents\Components\Footer\View\Components\Footer;
use Bjnstnkvc\MailComponents\Components\Grid\View\Components\Grid;
use Bjnstnkvc\MailComponents\Components\Header\View\Components\Header;
use Bjnstnkvc\MailComponents\Components\Hero\View\Components\Hero;
use Bjnstnkvc\MailComponents\Components\Image\View\Components\Image;
use Bjnstnkvc\MailComponents\Components\Layout\View\Components\Layout;
use Bjnstnkvc\MailComponents\Components\NewLine\View\Components\NewLine;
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
        'new-line' => NewLine::class,
        'subcopy' => Subcopy::class,
        'table' => Table::class,
    ],

    // Mail Components prefix (E.g. <x-email::button>). The 'mail::' tags belong to Laravel, so 'email::' takes their place.
    'prefix' => 'email',

    // Mail Components separator (E.g. <x-email::button>).
    'separator' => '::',

    // Mail Layout component settings.
    'layout' => [
        'font_link' => 'https://fonts.googleapis.com/css2?family=Roboto&display=swap',
        'font_family' => 'Roboto',
        'background' => '#F2F2F2',
    ],

    // Mail Header component settings.
    'header' => [
        'show' => true,
        'app_url' => config('app.url'),
        'logo' => 'https://via.placeholder.com/100x100',
        'width' => 75,
        'height' => 75,
    ],

    // Mail Footer component info.
    'footer' => [
        'show' => true,
        'show_copyright' => true,
        'address' => null,
        'city' => null,
        'state' => null,
        'zip' => null,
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
        'background' => 'rgba(255, 255, 255, 1)',
        'header_background' => 'rgba(115, 111, 110, 0.15)',
    ],

    // Mail Image component settings.
    'image' => [
        'is_responsive' => false,
        'as_section' => true,
    ],

    // Mail Button component settings.
    'button' => [
        'width' => 200,
        'height' => 40,
        'color' => 'black',
    ],

    // Mail New Line component settings.
    'new_line' => [
        'height' => 16,
        'as_table' => false,
        'background' => 'transparent',
    ],
];
