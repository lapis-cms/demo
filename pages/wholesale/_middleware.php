<?php
/**
 * Middleware of the pages under /wholesale (it runs before the page cache):
 * a password-protected area for cafés and shops, hidden from search engines.
 *
 * User: partner, password: DEMO_PARTNER_PASSWORD from .env (by default: sourdough).
 * Editors see it without the password. /wholesale/how-it-works is an exception.
 */

use Lapis\Middleware\BasicAuth;
use Lapis\Middleware\NoIndex;
use Lapis\Middleware\Skip;

use function Tempest\env;

return [
    new BasicAuth('partner', (string) (env('DEMO_PARTNER_PASSWORD') ?: 'sourdough'), realm: 'Partner area'),
    NoIndex::class,
    'how-it-works' => new Skip(BasicAuth::class),
];
