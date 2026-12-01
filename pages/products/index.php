<?php
/**
 * /products: the records of the "products" data table (data/products.php).
 *
 * Filter by category (?category=bread) and live search with htmx: the search
 * field asks this URL again for #list, which is marked data-lapis-fragment, so
 * only the list comes back. The query builder accepts declared columns only,
 * so it is safe with visitor input.
 */
$table = $cms->data('products');
$categories = $table->table->columns['category']->options;
$category = array_key_exists((string) $cms->query('category'), $categories) ? (string) $cms->query('category') : null;
$q = trim((string) $cms->query('q', ''));

$query = $table->where('active', true);
$query = $category !== null ? $query->where('category', $category) : $query;
$query = $q !== '' ? $query->search($q) : $query;
$products = $query->get();
?>
<x-layout title="Products">
    <section class="wrap page">
        <x-block name="title" tag="h1">Products</x-block>
        <x-block name="lead" tag="p" class="lead">What can be on the counter. The day's selection depends on the oven: if you want something for sure, reserve it ahead.</x-block>
        <form class="filters" method="get" action="/products">
            <nav class="chips" aria-label="Category">
                <a href="/products" :aria-current="$category === null ? 'page' : null">All</a>
                <a :foreach="$categories as $key => $label" :href="'/products?category=' . $key" :aria-current="$category === $key ? 'page' : null">{{ $label }}</a>
            </nav>
            <input type="hidden" name="category" :value="$category" :disabled="$category === null">
            <label class="search">Search
                <input type="search" name="q" :value="$q" placeholder="e.g. rye" hx-get="/products" hx-trigger="input changed delay:300ms, search" hx-target="#list" hx-swap="outerHTML" hx-include="closest form" hx-push-url="true">
            </label>
        </form>
        <div id="list" data-lapis-fragment>
            <x-product-list :products="$products" :categories="$categories" />
        </div>
        <p class="note-small">For programs: <a href="/api/products">/api/products</a> (JSON; filter it with QUERY, and a made-up web shop calls it with CORS).</p>
    </section>
</x-layout>
