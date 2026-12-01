<?php

declare(strict_types=1);

use Lapis\Forms\FieldGroup;
use Lapis\Forms\Fields\Checkbox;
use Lapis\Forms\Fields\Date;
use Lapis\Forms\Fields\Email;
use Lapis\Forms\Fields\Number;
use Lapis\Forms\Fields\Radio;
use Lapis\Forms\Fields\Select;
use Lapis\Forms\Fields\Text;
use Lapis\Forms\Fields\Textarea;
use Lapis\Forms\Fields\Url;
use Lapis\Forms\Form;

// Feedback: every field type in one place.
// The submissions are in the toolbar's Submissions panel (CSV download too) and are deleted after a year.
return new Form(
    title: 'Feedback',
    fields: [
        'rating' => new Radio('How did you like it?', ['5' => 'Loved it', '4' => 'Liked it', '3' => 'It was all right', '2' => 'Not much'], required: true),
        'what' => new Select('What did you try?', ['bread' => 'Bread', 'pastry' => 'A pastry', 'cake' => 'A cake', 'coffee' => 'Coffee']),
        'visits' => new Number('How many times have you been here?'),
        'last_visit' => new Date('When were you here last?'),
        'message' => new Textarea('What should we do differently?', rows: 4, max: 2000),
        'name' => new Text('Name (optional)', autocomplete: 'name'),
        'email' => new Email('E-mail (if you want an answer)'),
        'link' => new Url('Where did you write about us? (a link, optional)', placeholder: 'https://'),
        'may_publish' => new Checkbox('My feedback may appear on the site without my name'),
    ],
    groups: [
        new FieldGroup(['name', 'email'], class: 'two'),
        new FieldGroup(['visits', 'last_visit'], class: 'two'),
    ],
    submit: 'Send',
    submitClass: 'btn',
    successTitle: 'Thank you for the feedback!',
    successText: 'We read every one, behind the counter too.',
    successClass: 'done',
    successTitleClass: 'big',
    notifySetting: 'email',
    retentionDays: 365,
    rateLimit: 3,
);
