<?php
/** /guides: the guide articles (page records under guides/, at any depth). */
$articles = $cms->pages(under: 'guides', order: 'path');
?>
<x-layout title="Guides">
    <section class="wrap page">
        <x-block name="title" tag="h1">Guides</x-block>
        <x-block name="lead" tag="p" class="lead">Longer reads by topic: sourdough at home, storing bread, flours. A new article: toolbar → Pages → New page, path guides/…</x-block>
        <ul class="tree">
            <li :foreach="$articles as $article" :style="'--depth:' . (substr_count($article->path, '/') - 1)"><a :href="$article->url()">{{ $article->title }}</a> <small>/{{ $article->path }}</small></li>
        </ul>
    </section>
</x-layout>
