<?php
/**
 * A static page: /privacy. Its text is written on the page, once signed in.
 */
?>
<x-layout title="Privacy notice">
    <article class="wrap page">
        <a class="back" href="/">← Back to the home page</a>
        <x-block name="title" tag="h1">Privacy notice</x-block>
        <x-block name="body" type="richtext" class="prose">
            <p>This is the demo site of a made-up bakery. A real site would say here who handles the data, for what, for how long, and how to ask for it to be deleted.</p>
            <p>Pre-orders are kept for 90 days and feedback for a year; after that Lapis deletes them by itself.</p>
        </x-block>
    </article>
</x-layout>
