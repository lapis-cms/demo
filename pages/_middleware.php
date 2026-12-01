<?php
/**
 * Middleware for every page (inherited from the root down), before the page cache.
 * An item is a closure, an HttpMiddleware instance or a class name; a key limits it to one path.
 */

use Lapis\Middleware\Cache;
use Lapis\Middleware\Headers;
use Tempest\Http\Request;

return [
    // The site's own security headers.
    new Headers(['Permissions-Policy' => 'camera=(), microphone=(), geolocation=()']),

    // A closure: a header that shows the demo ran.
    fn (Request $request, Closure $next) => $next($request)->addHeader('X-Demo', 'lapis'),

    // The FAQ rarely changes: a 5-minute page cache for visitors.
    'faq' => [new Cache(ttl: 300)],
];
