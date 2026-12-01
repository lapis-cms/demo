<?php
/**
 * Product cards. <x-product-list :products="$products" :categories="$categories" />
 * Reads only from $attributes (see x-layout).
 */
$__a = [];
foreach ($attributes ?? [] as $__key => $__value) { $__a[(string) $__key] = $__value; }
$__products = $__a['products'] ?? [];
$__categories = $__a['categories'] ?? [];
?>
<ul class="cards" :if="$__products !== []">
    <li :foreach="$__products as $__p" class="card product" :data-category="$__p['category']">
        <p class="meta">{{ $__categories[$__p['category']] ?? '' }} · {{ $__p['size'] }}</p>
        <h3><a :href="'/products/' . $__p['slug']">{{ $__p['name'] }}</a></h3>
        <p class="price">{{ number_format((int) $__p['price'], 0, '.', ',') }} Ft</p>
        <p class="days">{{ $__p['days'] }}</p>
    </li>
</ul>
<p :if="$__products === []" class="empty">No such product. Try another search.</p>
