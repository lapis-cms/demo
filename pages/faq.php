<?php
/**
 * /faq: the "faq" document collection (data/faq.php, documents: true).
 * Grouped by topic, with FAQPage JSON-LD for search engines.
 * _middleware.php gives this page a 5-minute page cache.
 */
$faq = $cms->data('faq');
$topics = $faq->table->columns['topic']->options;
$groups = [];

foreach ($faq->get() as $item) {
    $groups[$item['topic'] ?? 'other'][] = $item;
}

$jsonLd = json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => array_map(static fn (array $i) => [
        '@type' => 'Question',
        'name' => $i['question'],
        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $i['answer']],
    ], array_merge(...array_values($groups ?: [[]]))),
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG);
?>
<x-layout title="FAQ">
    <section class="wrap page">
        <x-block name="title" tag="h1">Frequently asked questions</x-block>
        <x-block name="lead" tag="p" class="lead">Can't find the answer? Ask at the counter, or write to us.</x-block>
        <div :foreach="$groups as $topic => $items" class="faq-group">
            <h2>{{ $topics[$topic] ?? $topic }}</h2>
            <details :foreach="$items as $item" class="faq">
                <summary>{{ $item['question'] }}</summary>
                <p>{{ $item['answer'] }}</p>
            </details>
        </div>
    </section>
    <script type="application/ld+json">{!! $jsonLd !!}</script>
</x-layout>
