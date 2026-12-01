<?php
/**
 * Middleware of the routes under /api: a made-up web shop (and its subdomains)
 * may call them from the browser too, with fetch() (CORS). Cors answers the
 * browser's preflight (OPTIONS) itself.
 *
 * A listed origin also passes the cross-site check for the given methods;
 * the POST here still needs an API key (#[ApiKey]).
 */

use Lapis\Middleware\Cors;

return [
    new Cors(
        origins: ['https://shop.morzsa.example', 'https://*.morzsa.example'],
        methods: ['GET', 'QUERY', 'POST'],
    ),
];
