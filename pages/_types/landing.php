<?php
/**
 * Campaign page: the template of every "landing" page, at any path
 * (e.g. /christmas-beigli). A new campaign: Pages → New page, type: Campaign page.
 * One goal: a pre-order.
 */
?>
<x-layout>
    <section class="wrap landing">
        <div>
            <x-block name="headline" tag="h1">Campaign title</x-block>
            <x-block name="lead" tag="p" class="lead">One sentence on what it is and until when.</x-block>
            <x-block name="points" type="richtext" class="prose">
                <ul><li>First reason</li><li>Second reason</li><li>Third reason</li></ul>
            </x-block>
        </div>
        <div class="card">
            <x-block name="image" type="image" class="landing-image" size="card" alt="" />
            <x-form name="preorder" class="order-form" />
        </div>
    </section>
</x-layout>
