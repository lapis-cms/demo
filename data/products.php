<?php

declare(strict_types=1);

use Lapis\Data\Columns\Image;
use Lapis\Data\Columns\Integer;
use Lapis\Data\Columns\RichText;
use Lapis\Data\Columns\Select;
use Lapis\Data\Columns\Slug;
use Lapis\Data\Columns\Text;
use Lapis\Data\Columns\Toggle;
use Lapis\Data\Table;

// A "B" data table, Tempest-config style: Lapis creates and migrates it (data_products).
// Editing: toolbar → Data. Pages: /products, /products/{slug}; JSON: /api/products.
return new Table(
    label: 'Products',
    columns: [
        'name' => new Text('Name', required: true, max: 80),
        'slug' => new Slug(label: 'Path', from: 'name'),
        'category' => new Select('Category', ['bread' => 'Bread', 'pastry' => 'Pastries', 'cake' => 'Cakes'], required: true, index: true),
        'price' => new Integer('Price (Ft)', required: true),
        'size' => new Text('Size', help: 'E.g. 1 kg, 1 piece, 6 slices'),
        'days' => new Text('When to get it', default: 'every day', help: 'E.g. Tue, Thu, Sat'),
        'allergens' => new Text('Allergens', help: 'E.g. gluten, milk, egg'),
        'image' => new Image('Image'),
        'description' => new RichText('Description'),
        'active' => new Toggle('Shown', default: true, index: true),
    ],
    title: 'name',
    sortable: true,
);
