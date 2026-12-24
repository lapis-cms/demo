<?php
/**
 * The picture of a product: the uploaded photo (the "card" size), or the site's own drawing
 * from assets/images/products. A product without either gets the drawing of its category.
 * <x-product-image :product="$product" /> (decoration: the name is always next to it)
 * Reads only from $attributes (see x-layout).
 */
$__p = [];
foreach ($attributes ?? [] as $__key => $__value) {
    if ($__key === 'product') { $__p = $__value; }
}
$__drawings = ['white-sourdough', 'rye-loaf', 'wholemeal', 'seeded-baguette', 'butter-croissant', 'cocoa-swirl', 'curd-cheese-pocket', 'cheese-scones', 'plum-cake', 'walnut-roll'];
$__ofCategory = ['bread' => 'white-sourdough', 'pastry' => 'butter-croissant', 'cake' => 'plum-cake'];
$__slug = (string) ($__p['slug'] ?? '');
$__drawing = in_array($__slug, $__drawings, true) ? $__slug : ($__ofCategory[$__p['category'] ?? ''] ?? 'white-sourdough');
$__photo = empty($__p['image']) ? null : $cms->imageVariant((string) $__p['image'], 'card');
?>
<img :if="$__photo !== null" class="product-image" :src="$__photo['src']" :srcset="$__photo['srcset']" :width="$__photo['width']" :height="$__photo['height']" alt="" loading="lazy">
<img :else class="product-image drawing" :src="$cms->asset('images/products/' . $__drawing . '.svg')" width="320" height="240" alt="">
