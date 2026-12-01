<?php
/**
 * /guides/…: a catch-all route for a path of any depth (guides/a/b/c), but
 * only where there is a page record. The breadcrumbs come from the path;
 * search engines also get BreadcrumbList JSON-LD from Lapis.
 */
$crumbs = [];
$prefix = '';

foreach (explode('/', $page->path) as $segment) {
    $prefix = ltrim($prefix . '/' . $segment, '/');
    $crumbs[] = ['url' => '/' . $prefix, 'title' => $cms->find($prefix)?->title ?? ucfirst($segment)];
}

$children = $cms->pages(under: $page->path, order: 'title');
?>
<x-layout>
    <article class="wrap page">
        <nav class="crumbs" aria-label="Breadcrumbs"><a :foreach="$crumbs as $crumb" :href="$crumb['url']">{{ $crumb['title'] }}</a></nav>
        <h1>{{ $page->title }}</h1>
        <x-block name="body" type="richtext" class="prose"><p>The text of the article.</p></x-block>
        <aside :if="$children !== []" class="children">
            <h2>In this topic</h2>
            <ul><li :foreach="$children as $child"><a :href="$child->url()">{{ $child->title }}</a></li></ul>
        </aside>
    </article>
</x-layout>
