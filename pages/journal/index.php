<?php
/**
 * /journal: the "post" pages (the workshop journal), with an htmx "More posts" button.
 *
 * The same URL gives the whole page and the fragment: $cms->htmx('more') is
 * true when htmx sent the request for the #more button. Fragments never go into the page cache.
 */
$perPage = 2;
$offset = max(0, (int) $cms->query('from', 0));
$posts = $cms->pages(under: 'journal', type: 'post', limit: $perPage, offset: $offset);
$next = $offset + $perPage;
$hasMore = $cms->pages(under: 'journal', type: 'post', limit: 1, offset: $next) !== [];
?>
<?php if ($cms->htmx('more')): ?>
<x-post-card :foreach="$posts as $item" :post="$item" />
<button :if="$hasMore" id="more" class="btn" :hx-get="'/journal?from=' . $next" hx-target="this" hx-swap="outerHTML">More posts</button>
<?php else: ?>
<x-layout title="Journal">
    <section class="wrap page">
        <x-block name="title" tag="h1">Workshop journal</x-block>
        <x-block name="lead" tag="p" class="lead">Short notes from beside the oven: on sourdough, on flour, and on what is baking right now.</x-block>
        <div class="post-list">
            <x-post-card :foreach="$posts as $item" :post="$item" />
            <button :if="$hasMore" id="more" class="btn" :hx-get="'/journal?from=' . $next" hx-target="this" hx-swap="outerHTML">More posts</button>
        </div>
        <p class="rss"><a href="/feed.xml">RSS feed</a></p>
    </section>
</x-layout>
<?php endif; ?>
