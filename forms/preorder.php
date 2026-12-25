<?php

declare(strict_types=1);

use Lapis\Forms\FieldGroup;
use Lapis\Forms\Fields\Date;
use Lapis\Forms\Fields\Tel;
use Lapis\Forms\Fields\Text;
use Lapis\Forms\Fields\Textarea;
use Lapis\Forms\Form;

// Pre-order, at the bottom of the home page and on campaign pages. The notification goes to
// Settings → E-mail (when mail is set up); the submissions are in the toolbar's Submissions panel.
return new Form(
    title: 'Pre-order',
    fields: [
        'name' => new Text('Name', required: true, autocomplete: 'name'),
        'phone' => new Tel('Phone', required: true),
        'day' => new Date('Pickup date', required: true),
        'order' => new Textarea('What would you like?', required: true, rows: 4, placeholder: 'e.g. 1 rye loaf, 4 croissants'),
    ],
    groups: [new FieldGroup(['name', 'phone'], class: 'two')],
    submit: 'Reserve',
    submitClass: 'btn',
    successTitle: 'The demo saved your pre-order.',
    successText: 'This is a test. You do not need to collect or pay for anything.',
    successClass: 'done',
    successTitleClass: 'big',
    notifySetting: 'email',
    retentionDays: 90,
);
