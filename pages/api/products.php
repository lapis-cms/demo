<?php
/**
 * /api/products: a route file with three functions, no template.
 *
 * GET:   the products as JSON, for anyone (an array becomes JSON).
 * QUERY: filters in the request body (safe and read-only, like GET):
 *   curl -X QUERY https://lapis.test/api/products -H "Content-Type: application/json" \
 *        -d '{"category":"bread","max_price":4.5}'
 * POST:  a new product from another program, with an API key:
 *   curl -X POST https://lapis.test/api/products \
 *        -H "Authorization: Bearer $DEMO_API_KEY" -H "Content-Type: application/json" \
 *        -d '{"name":"Corn bread","category":"bread","price":3.9}'
 * The key is DEMO_API_KEY in .env (several, comma separated; at least 16 characters).
 * browser: false → calls from a browser need the key too. Invalid data: 422 JSON.
 * CORS: see _middleware.php.
 */

use Lapis\Routing\ApiKey;
use Lapis\Routing\Get;
use Lapis\Routing\Post;
use Lapis\Routing\Query;
use Tempest\Http\Request;

$export = static fn (array $p) => ['name' => $p['name'], 'category' => $p['category'], 'price' => (float) $p['price'], 'days' => $p['days'], 'url' => '/products/' . $p['slug']];

$list = #[Get] fn ($cms) => ['items' => array_map($export, $cms->data('products')->where('active', true)->get())];

$search = #[Query] function ($cms, Request $request) use ($export) {
    $filter = is_array($request->body) ? $request->body : [];
    $query = $cms->data('products')->where('active', true);

    if (is_string($filter['category'] ?? null)) {
        $query = $query->where('category', $filter['category']);
    }

    if (is_numeric($filter['max_price'] ?? null)) {
        $query = $query->where('price', '<=', (float) $filter['max_price']);
    }

    if (is_string($filter['q'] ?? null) && trim($filter['q']) !== '') {
        $query = $query->search(trim($filter['q']));
    }

    return ['items' => array_map($export, $query->get())];
};

$create = #[Post, ApiKey('DEMO_API_KEY', browser: false)] fn ($cms, Request $request) => [
    'ok' => true,
    'record' => $cms->data('products')->create(is_array($request->body) ? $request->body : []),
];

return [$list, $search, $create];
