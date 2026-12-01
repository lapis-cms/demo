<?php
/**
 * /opening-hours: the site's page for the opening hours plugin (lapis/opening-hours),
 * which adds no pages itself.
 *
 * - <x-block type="hours">: the plugin's block type (with an editor module, rendered on the server);
 * - $site->hours_note: the plugin's setting (Settings → Opening hours, or the toolbar's "Opening hours" panel);
 * - closed-days: the plugin's own data table (Data panel).
 */
$closed = $cms->data('closed-days')->where('day', '>=', date('Y-m-d'))->orderBy('day')->get();
?>
<x-layout title="Opening hours">
    <section class="wrap page narrow">
        <x-block name="title" tag="h1">Opening hours</x-block>
        <x-block type="hours" name="opening_hours" class="hours" global>Opening hours coming soon.</x-block>
        <p class="note-small">{{ $site->hours_note }}</p>
        <div :if="$closed !== []" class="closed">
            <h2>We are closed on</h2>
            <ul><li :foreach="$closed as $day"><strong>{{ $day['day'] }}</strong> – {{ $day['reason'] }}</li></ul>
        </div>
    </section>
</x-layout>
