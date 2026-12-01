<?php
/**
 * /webhook/courier: a webhook from a (made-up) courier service: delivered orders.
 *
 * #[CrossSite]: other servers may call it (otherwise POST comes only from this site).
 * In return the signature must be checked: an HMAC-SHA256 of the raw body with
 * DEMO_WEBHOOK_SECRET from .env, in the X-Signature header.
 *
 *   body='{"event":"delivered","order":"M-1042"}'
 *   sig=$(printf '%s' "$body" | openssl dgst -sha256 -hmac "$DEMO_WEBHOOK_SECRET" | cut -d' ' -f2)
 *   curl -X POST https://lapis.test/webhook/courier -H "X-Signature: $sig" -d "$body"
 */

use Lapis\Http\PassThroughExceptionRenderer;
use Lapis\Routing\CrossSite;
use Lapis\Routing\Post;
use Lapis\Routing\Webhook;
use Tempest\Http\Request;
use Tempest\Http\Responses\Json;
use Tempest\Http\Status;

use function Tempest\env;

return #[Post, CrossSite] function (Request $request) {
    if (! Webhook::verify($request, env('DEMO_WEBHOOK_SECRET'), header: 'X-Signature')) {
        return PassThroughExceptionRenderer::mark(new Json(['ok' => false, 'error' => 'Invalid signature.'], Status::FORBIDDEN));
    }

    $event = json_decode((string) $request->raw, true);

    // Here the order's status would change; the demo only confirms.
    return ['ok' => true, 'event' => is_array($event) ? ($event['event'] ?? null) : null, 'order' => is_array($event) ? ($event['order'] ?? null) : null];
};
