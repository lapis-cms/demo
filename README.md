# Lapis demo: Crumb Bakery

The site of a **made-up** bakery (every name, address, phone number and review is invented), and the demo of [Lapis CMS](../packages/cms/README.md). It started from the starter site (`../app`, later `composer create-project lapis/app`). It pulls in the `../packages/cms` package (`lapis/cms`) as a path repository.

The folders side by side (`~/Projects/lapis`): `packages/cms` the package, `app` the starter site (`lapis/app`), `site` the documentation site, `demo` this demo.

```bash
composer install
./lapis setup                # .env, key, assets, the first account
./lapis demo:seed            # demo content (can run again)
php -S localhost:8000 -t public/
```

Sign in at `/_lapis/login` (the admin account made with `setup` or `user:create`; an editor: editor@example.com / editor-demo-123, from `demo:seed`).

## The public demo resets itself

On `https://demo.lapis-cms.dev` the accounts are public, so the site starts over every `DEMO_RESET_MINUTES` (default 60, `0` switches it off; it is `0` in the local `.env`). A reset brings back the content and uploads of a clean snapshot and signs everyone out; the footer says when the next one comes.

```bash
./lapis demo:seed            # after the deploy: the demo content, and the first clean snapshot
./lapis demo:snapshot        # saves the current content as the clean state (storage/backups/crumb-clean.tar.gz)
./lapis demo:reset           # starts over now
```

The resets run from Tempest's scheduler: `demo:reset-if-due` (`app/Console/DemoReset.php`) is checked every quarter hour. On fortrabbit, add a cron job that runs `php lapis schedule:run` every minute, and set `DEMO_RESET_MINUTES=60` in the environment. With its `replace` deployment strategy, also add `/storage/content`, `/storage/uploads`, `/storage/backups` and `/storage/logs` to the exclude patterns: without them every deploy deletes the database, the uploads and the accounts. Leave out `/storage/cache`, so each deploy starts with an empty cache. Take a new snapshot whenever the demo content changes on purpose, and after making an admin account: a reset brings back the accounts of the snapshot too.

## What is where

- `pages/index.php`: the home page: the hero with the `<x-loaf>` illustration, "On the counter today" (from the products table, by the Featured category setting), what we bake and the prices (`<x-repeat>`), about us, how a loaf is made, a review, featured questions, the pre-order form (`forms/preorder.php`).
- `components/`: `x-layout` (header, menu from the settings, footer), `x-product-list`, `x-product-image`, `x-post-card`, `x-loaf`, `x-wheat`.
- `lapis.config.php`: language (`en`), global settings, page types (page, journal post, campaign page), image sizes, `Bakery` JSON-LD.
- `assets/`: CSS, fonts (Marcellus, Albert Sans), JS modules with the import map, `images/workshop.svg`, a drawing of each product (`images/products/`).

## The tour: every Lapis feature

The **`/demo`** page goes through every feature of Lapis: where to see it, which file does it, what to try.

- `pages/journal/` (the workshop journal, `post` type, htmx "More posts"), `pages/feed.xml.php` (an RSS route file)
- `pages/guides/[...path].php` (a catch-all), `pages/_types/landing.php` (a campaign page, e.g. `/christmas-rolls`)
- `data/products.php` (a data table) → `pages/products/` (filtering, live search with htmx; product pages with a `#[Get]` loader, `#[Cached]`, `#[Paths]`)
- `data/faq.php` (a schemaless collection, `documents: true`) → `pages/faq.php` (FAQPage JSON-LD)
- `app/Models/Subscriber.php` + `app/Migrations/` (a Tempest model) → `pages/newsletter.php` (`#[Post]`, `validate()`, `RateLimit`)
- `pages/api/products.php` (GET JSON, `#[Query]` filters, POST with `#[ApiKey('DEMO_API_KEY')]`), `pages/api/_middleware.php` (`Cors` for a made-up web shop), `pages/webhook/courier.php` (`#[CrossSite]`, `Webhook::verify()`, `DEMO_WEBHOOK_SECRET`)
- `pages/wholesale/` (`BasicAuth`: partner / sourdough or `DEMO_PARTNER_PASSWORD`, `NoIndex`, `Skip`), `pages/_middleware.php` (headers, a cache rule for the FAQ), `pages/_maintenance.php`
- `forms/feedback.php` → `/feedback` (every field type)
- the opening hours plugin (`lapis/opening-hours`, `composer.json`); `pages/opening-hours.php` places its block, setting and closed days
- `app/Console/DemoSeed.php`: the site's own console command

Earlier versions: the physiotherapist demo in `~/Projects/lapis-demo-heni-2026-11-25.tar.gz`, the Hungarian bakery in `~/Projects/lapis/demo-hu-2026-11-25.tar.gz`.

Lapis's tests live in the package, independent of this demo: [../packages/cms/docs/testing.md](../packages/cms/docs/testing.md).
