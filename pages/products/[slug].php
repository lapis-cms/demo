<?php
/**
 * /products/{slug}: one product, without a page record.
 *
 * - #[Get] loader: loads the record; none (or not shown) → null → 404.
 *   The title and description go to the browser tab and to search engines.
 * - #[Cached(tables: ['products'])]: the loader's result is cached until
 *   something changes in the products table.
 * - #[Paths]: tells the sitemap which product pages there are.
 * - The "product_note" block is global: the same on every product page, editable.
 */

use Lapis\Routing\Cached;
use Lapis\Routing\Get;
use Lapis\Routing\Paths;

$load = #[Get, Cached(tables: ['products'])] function ($cms, string $slug) {
    $table = $cms->data('products');
    $product = $table->where('active', true)->findBy('slug', $slug);

    if ($product === null) {
        return null;
    }

    return [
        'product' => $product,
        'category' => $table->table->columns['category']->options[$product['category']] ?? '',
        'related' => array_values(array_filter(
            $table->where('active', true)->where('category', $product['category'])->limit(4)->get(),
            static fn (array $other) => $other['id'] !== $product['id'],
        )),
        'title' => $product['name'],
        'description' => mb_substr(trim(strip_tags((string) $product['description'])), 0, 155),
    ];
};

$paths = #[Paths] fn ($cms) => array_map(
    static fn (array $p) => ['slug' => $p['slug'], 'lastmod' => $p['updated_at']],
    $cms->data('products')->where('active', true)->get(),
);
?>
<x-layout>
    <article class="wrap page product-page">
        <a class="back" href="/products">← All products</a>
        <p class="meta">{{ $category }} · {{ $product['size'] }} · {{ $product['days'] }}</p>
        <h1>{{ $product['name'] }}</h1>
        <p class="price big">{{ number_format((int) $product['price'], 0, '.', ',') }} Ft</p>
        <?php if ($product['image'] && ($image = $cms->imageVariant($product['image'], 'card'))): ?>
        <img class="product-image" src="<?= htmlspecialchars($image['src']) ?>" srcset="<?= htmlspecialchars((string) $image['srcset']) ?>" width="<?= $image['width'] ?>" height="<?= $image['height'] ?>" alt="" loading="lazy">
        <?php endif; ?>
        <div class="prose">{!! $product['description'] !!}</div>
        <p :if="$product['allergens']" class="note-small"><strong>Allergens:</strong> {{ $product['allergens'] }}</p>
        <x-block name="product_note" tag="p" class="note-small" global>Everything is made in the same workshop, so it may contain traces of nuts and sesame.</x-block>
        <p><a class="btn" href="/#preorder">Pre-order it</a></p>
        <aside :if="$related !== []" class="children">
            <h2>From the same category</h2>
            <ul><li :foreach="$related as $other"><a :href="'/products/' . $other['slug']">{{ $other['name'] }}</a></li></ul>
        </aside>
    </article>
</x-layout>
