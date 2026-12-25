<?php /** /feedback: the forms/feedback.php form (Lapis form builder), with every field type. */ ?>
<x-layout title="Feedback">
    <section class="wrap page narrow">
        <x-block name="title" tag="h1">How was your visit?</x-block>
        <x-block name="lead" tag="p" class="lead">Try the feedback form with made-up details. Anyone using the demo editor can read your response.</x-block>
        <div class="card">
            <x-form name="feedback" />
        </div>
    </section>
</x-layout>
