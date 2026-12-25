<?php

declare(strict_types=1);

use Lapis\LapisConfig;
use Lapis\Media\ImageSize;
use Lapis\Seo\OgImageStyle;
use Lapis\Seo\SchemaOrg;
use Lapis\Settings\Fields\Color;
use Lapis\Settings\Fields\Email;
use Lapis\Settings\Fields\Image;
use Lapis\Settings\Fields\Menu;
use Lapis\Settings\Fields\Rows;
use Lapis\Settings\Fields\Select;
use Lapis\Settings\Fields\Text;
use Lapis\Settings\Fields\Textarea;
use Lapis\Settings\Fields\Toggle;
use Lapis\Settings\Fields\Url;

/*
 * Crumb Bakery: a made-up bakery, the demo site of Lapis.
 * Every name, address and phone number is made up.
 */
return new LapisConfig(
    locale: 'en',

    // Global settings (Tempest-config style), toolbar → Settings. In templates: {{ $site->phone }}
    settings: [
        'site_name' => new Text('Site name', default: 'Crumb Bakery', help: 'This name appears in browser tabs, search results and the footer.'),
        'logo' => new Text('Logo text', default: 'Crumb'),
        'site_description' => new Textarea(
            'Default description',
            default: 'Sourdough bread, butter pastries and seasonal cakes, baked fresh every morning.',
            help: 'Search engines and social networks can use this text when a page has no description.',
        ),
        'og_image' => new Image('Sharing image'),

        // The fallback menu: $cms->menu() gives this until pages are marked "Show in the menu".
        'menu' => new Menu('Main menu', default: [
            ['label' => 'Products', 'url' => '/products'],
            ['label' => 'About us', 'url' => '/#about'],
            ['label' => 'Journal', 'url' => '/journal'],
            ['label' => 'Opening hours', 'url' => '/opening-hours'],
        ]),

        'phone' => new Text('Phone', default: '555 0123', group: 'Contact details'),
        'email' => new Email('E-mail', default: 'hello@crumb.example', help: 'Pre-orders arrive here too.', group: 'Contact details'),
        'address' => new Text('Address', default: '3 Sourdough Lane, Old Town', group: 'Contact details'),
        'hours' => new Text('Opening hours, short', default: 'Tue–Fri 7–18, Sat 7–13', group: 'Contact details'),

        'accent' => new Color('Accent color', default: '#9a4a1c', help: 'Buttons, links, focus.', group: 'Appearance'),
        'newsletter_box' => new Toggle('Newsletter box under journal posts', default: true, group: 'Appearance'),
        'social' => new Rows(
            'Social links',
            fields: [
                'label' => new Text('Name'),
                'url' => new Url('Address'),
            ],
            default: [['label' => 'Instagram', 'url' => 'https://instagram.com/']],
            help: 'Shown in the footer.',
            group: 'Appearance',
        ),
        'featured' => new Select('Featured category on the home page', ['bread' => 'Bread', 'pastry' => 'Pastries', 'cake' => 'Cakes'], default: 'bread', group: 'Appearance'),
    ],

    // Page types. Also from file names: pages/[slug].{type}.php, pages/_types/{type}.php
    pageTypes: [
        'page' => 'Page',
        'post' => 'Journal post',
        'landing' => 'Campaign page',
    ],

    // Named image sizes: <x-block type="image" size="card" />
    imageSizes: [
        'card' => new ImageSize(640, 480, fit: 'cover'),
        'cover' => new ImageSize(1200, 560, fit: 'cover'),
    ],

    // JSON-LD on the home page; journal posts get BlogPosting.
    schema: new SchemaOrg(type: 'Bakery'),
    articleTypes: ['post'],

    // The automatic sharing image (pages without their own), in the bakery's colors.
    ogImage: new OgImageStyle(background: '#f6ecdd', color: '#2b2118', accent: '#9a4a1c'),
);
