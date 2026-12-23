<?php
/**
 * A component of the site's own: the card of a journal post.
 * Use: <x-post-card :post="$post" />
 *
 * Reads only from $attributes (see x-layout).
 */
$__post = null;
foreach ($attributes ?? [] as $__key => $__value) {
    if ($__key === 'post') {
        $__post = $__value;
    }
}
?>
<article class="post-card" :if="$__post">
    <p class="meta">{{ $__post->date() }}</p>
    <h3><a :href="$__post->url()">{{ $__post->title }}</a></h3>
    <p>{{ $cms->isEditor() ? ($__post->text('lead', 160) ?: $__post->description) : $__post->description }}</p>
</article>
