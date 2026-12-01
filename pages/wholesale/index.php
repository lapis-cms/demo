<?php
/** /wholesale: password only (see _middleware.php). The wholesale price list comes from the products table. */
$products = $cms->data('products')->where('active', true)->where('category', 'bread')->get();
?>
<x-layout title="Partner area">
    <section class="wrap page">
        <x-block name="title" tag="h1">Wholesale price list</x-block>
        <x-block name="lead" tag="p" class="lead">For cafés and shops, from 10 pieces, ordered the day before. 20% off the shop price.</x-block>
        <table class="wholesale">
            <thead><tr><th scope="col">Product</th><th scope="col">Size</th><th scope="col">Wholesale price</th></tr></thead>
            <tbody>
                <tr :foreach="$products as $product">
                    <th scope="row"><a :href="'/products/' . $product['slug']">{{ $product['name'] }}</a></th>
                    <td>{{ $product['size'] }}</td>
                    <td>{{ number_format((int) round($product['price'] * 0.8), 0, '.', ',') }} Ft</td>
                </tr>
            </tbody>
        </table>
        <p><a href="/wholesale/how-it-works">How to become a partner (visible without the password) →</a></p>
    </section>
</x-layout>
