<?php
/**
 * /newsletter: subscribing. The data goes into a Tempest model (app/Models/Subscriber.php,
 * an "A" table); the page's own #[Post] function takes the form:
 *
 * - validate(): with form fields (Lapis\Forms\Fields) and their messages; invalid
 *   input renders the page again with 422, $errors and $old;
 * - #[Middleware(new RateLimit(…))]: at most 5 submissions per IP every 10 minutes.
 */

use App\Models\Subscriber;
use Lapis\Forms\Fields\Email;
use Lapis\Forms\Fields\Select;
use Lapis\Forms\Fields\Text;
use Lapis\Middleware\RateLimit;
use Lapis\Routing\Get;
use Lapis\Routing\Middleware;
use Lapis\Routing\Post;
use Tempest\Http\Request;
use Tempest\Http\Responses\Redirect;

use function Lapis\validate;

$load = #[Get] fn ($cms) => [
    'count' => Subscriber::count()->execute(),
    'thanks' => $cms->query('thanks') !== null,
];

$subscribe = #[Post, Middleware(new RateLimit(5, 600, methods: ['POST'], name: 'newsletter'))] function (Request $request) {
    $values = validate($request, [
        'name' => new Text('Name', required: true, max: 80),
        'email' => new Email('E-mail', required: true),
        'interest' => new Select('Interest', ['bread' => 'Bread', 'sweet' => 'Cakes', 'events' => 'Tastings and workshops']),
    ]);

    Subscriber::create(...[...$values, 'interest' => (string) $values['interest'], 'created_at' => gmdate('Y-m-d H:i:s')]);

    return new Redirect('/newsletter?thanks=1');
};
?>
<x-layout title="Newsletter">
    <section class="wrap page narrow">
        <x-block name="title" tag="h1">The weekly bread letter</x-block>
        <x-block name="lead" tag="p" class="lead">A short e-mail every Thursday: what is baking at the weekend, and when the next tasting is. Unsubscribe any time.</x-block>
        <p :if="$count > 1" class="meta">{{ $count }} subscribers so far</p>
        <?php if ($thanks): ?>
        <div class="card done-inline"><p class="big">Thank you!</p><p>The next letter goes to you too.</p></div>
        <?php else: ?>
        <form method="post" class="card">
            <?php if (isset($errors)): ?><p class="form-error" role="alert">{{ $error }}</p><?php endif; ?>
            <label>Name
                <input name="name" :value="$old['name'] ?? ''" autocomplete="name" :aria-invalid="isset($errors['name']) ? 'true' : null">
            </label>
            <?php if (isset($errors['name'])): ?><span class="form-error">{{ $errors['name'] }}</span><?php endif; ?>
            <label>E-mail
                <input name="email" type="email" :value="$old['email'] ?? ''" autocomplete="email" :aria-invalid="isset($errors['email']) ? 'true' : null">
            </label>
            <?php if (isset($errors['email'])): ?><span class="form-error">{{ $errors['email'] }}</span><?php endif; ?>
            <label>What interests you most?
                <select name="interest">
                    <option value="">Everything</option>
                    <option value="bread">Bread</option>
                    <option value="sweet">Cakes</option>
                    <option value="events">Tastings and workshops</option>
                </select>
            </label>
            <button class="btn">Subscribe</button>
        </form>
        <?php endif; ?>
    </section>
</x-layout>
