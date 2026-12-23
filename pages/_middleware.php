<?php
/**
 * Middleware for every page (inherited from the root down), before the page cache.
 * An item is a closure, an HttpMiddleware instance or a class name; a key limits it to one path.
 */

use Lapis\Middleware\Cache;
use Lapis\Middleware\Headers;
use Tempest\Http\Request;

use function Tempest\env;

return [
    // The site's own security headers.
    new Headers([
        'Permissions-Policy' => 'camera=(), microphone=(), geolocation=()',
        'Content-Security-Policy' => "default-src 'self'; script-src 'self' 'nonce'; style-src 'self' 'unsafe-inline'; img-src 'self' data: blob:; font-src 'self' data:; object-src 'none'; base-uri 'self'; form-action 'self'; frame-ancestors 'self'",
        'X-Frame-Options' => 'SAMEORIGIN',
        'Strict-Transport-Security' => 'production' === env('ENVIRONMENT') ? 'max-age=31536000' : 'max-age=300',
    ]),

    // A closure: a header that shows the demo ran.
    fn (Request $request, Closure $next) => $next($request)->addHeader('X-Demo', 'lapis'),

    // The FAQ rarely changes: a 5-minute page cache for visitors.
    'faq' => [new Cache(ttl: 300)],
];
