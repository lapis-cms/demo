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
            <p>Crumb Bakery is a public demo. Anyone with the demo sign-in details can see form submissions. Use made-up names and contact details.</p>
            <p>Lapis automatically deletes pre-orders after 90 days and feedback after a year. A demo reset may remove them sooner.</p>
        </x-block>
    </article>
</x-layout>
