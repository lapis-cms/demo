<?php
/**
 * Campaign page: the template of every "landing" page, at any path
 * (e.g. /christmas-rolls). A new campaign: Pages → New page, type: Campaign page.
 * One goal: a pre-order.
 */
?>
<x-layout>
    <section class="wrap landing">
        <div>
            <x-block name="headline" tag="h1">Campaign title</x-block>
            <x-block name="lead" tag="p" class="lead">Describe the offer and give the last date for orders.</x-block>
            <x-block name="points" type="richtext" class="prose">
                <ul><li>First reason</li><li>Second reason</li><li>Third reason</li></ul>
            </x-block>
        </div>
        <div class="card">
            <x-block name="image" type="image" class="landing-image" size="card" alt="" />
            <p>Use made-up contact details for this demo order.</p>
            <x-form name="preorder" class="order-form" />
        </div>
    </section>
</x-layout>
