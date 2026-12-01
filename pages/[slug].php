<?php
/**
 * A general page for any one-segment path with a page record
 * (e.g. /our-flour, /jobs). Create one: toolbar → Pages → New page.
 */
?>
<x-layout>
    <article class="wrap page">
        <a class="back" href="/">← Back to the home page</a>
        <h1>{{ $page->title }}</h1>
        <x-block name="lead" tag="p" class="lead" placeholder="An opening sentence…" />
        <x-block name="body" type="richtext" class="prose">
            <p>Click here and start writing the page.</p>
        </x-block>
    </article>
</x-layout>
