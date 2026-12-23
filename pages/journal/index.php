<?php
/**
 * /journal: the "post" pages (the workshop journal), with an htmx "More posts" button.
 *
 * The same URL gives the whole page and the fragment: $cms->htmx('more') is
 * true when htmx sent the request for the #more button. Fragments never go into the page cache.
 */
$perPage = 2;
$offset = max(0, (int) $cms->query('from', 0));
$posts = $cms->pages(under: 'journal', type: 'post', limit: $perPage + 1, offset: $offset);
$next = $offset + $perPage;
$hasMore = count($posts) > $perPage;
$posts = array_slice($posts, 0, $perPage);

// Fetch the public excerpts together. Editors keep the CMS's draft-aware lookup.
if (!$cms->isEditor()) {
    $scopes = array_map(static fn ($post) => $post->scope(), $posts);
    $blocks = \Tempest\Container\get(\Lapis\Content\PageRepository::class)->blocksForScopes($scopes);
    foreach ($posts as $i => $post) {
        $cms->cacheTag($post->scope());
        $values = array_column($blocks[$post->scope()] ?? [], 'value', 'name');
        $lead = json_decode($values['lead'] ?? 'null', true);
        $text = is_string($lead) ? trim(html_entity_decode(strip_tags($lead))) : '';
        $excerpt = mb_strlen($text) > 160 ? rtrim(mb_substr($text, 0, 160)) . '…' : $text;
        $posts[$i] = $post->with(description: $excerpt ?: $post->description);
    }
}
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
