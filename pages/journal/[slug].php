<?php
/**
 * /journal/{slug}: one journal post. A dynamic route: it matches only when
 * there is a page record (toolbar → Pages → New page, type: Journal post).
 *
 * The cover image comes in the "cover" named size (lapis.config.php → imageSizes),
 * cropped around its focus point. The newsletter box is a switch in Settings → Appearance.
 */
?>
<x-layout>
    <article class="wrap page post">
        <a class="back" href="/journal">← Back to the journal</a>
        <p class="meta">{{ $page->date() }}</p>
        <h1>{{ $page->title }}</h1>
        <x-block name="lead" tag="p" class="lead" placeholder="An opening sentence…" />
        <x-block name="cover" type="image" class="cover" size="cover" alt="" />
        <x-block name="body" type="richtext" class="prose">
            <p>Click here and start writing the post.</p>
        </x-block>
        <?php if ($site->get('newsletter_box', true)): ?>
        <aside class="card newsletter-box">
            <x-block name="newsletter_box_text" tag="p" global>One e-mail a week: what is baking at the weekend, and which bread is coming back.</x-block>
            <a class="btn" href="/newsletter">Subscribe</a>
        </aside>
        <?php endif; ?>
    </article>
</x-layout>
