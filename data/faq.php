<?php

declare(strict_types=1);

use Lapis\Data\Columns\Select;
use Lapis\Data\Columns\Text;
use Lapis\Data\Columns\Textarea;
use Lapis\Data\Columns\Toggle;
use Lapis\Data\Table;

// A "C" collection (documents: true): schemaless JSON documents in the shared
// data_documents table. A new field needs no migration. Page: /faq.
return new Table(
    label: 'FAQ',
    columns: [
        'question' => new Text('Question', required: true),
        'answer' => new Textarea('Answer', required: true),
        'topic' => new Select('Topic', ['ordering' => 'Ordering and pick-up', 'products' => 'About the products', 'other' => 'Other'], default: 'ordering'),
        'featured' => new Toggle('Featured (on the home page too)'),
    ],
    title: 'question',
    sortable: true,
    documents: true,
);
