<?php /** /feedback: the forms/feedback.php form (Lapis form builder), with every field type. */ ?>
<x-layout title="Feedback">
    <section class="wrap page narrow">
        <x-block name="title" tag="h1">How was it?</x-block>
        <x-block name="lead" tag="p" class="lead">It takes two minutes. We read the praise and the complaints alike.</x-block>
        <div class="card">
            <x-form name="feedback" />
        </div>
    </section>
</x-layout>
