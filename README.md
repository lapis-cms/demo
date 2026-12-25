# Lapis demo: Crumb Bakery

Crumb Bakery is a fictional bakery built with [Lapis CMS](../packages/cms/README.md). All names, addresses, phone numbers and reviews are fictional. Use made-up data when testing the public demo.

## Run the demo locally

The demo started from `lapis/app`. Composer loads `lapis/cms` from `../packages/cms`, so keep the `demo/` and `packages/` directories side by side. The starter lives in `app/` and the documentation site in `site/`. Run these commands in `demo/`:

```bash
composer install
./lapis setup                # .env, key, assets, the first account
./lapis demo:seed            # demo content (can run again)
php -S localhost:8000 -t public/
```

Open `/_lapis/login`. Sign in as the admin you created with `setup` or `user:create`. To try the editor role, use the account from `demo:seed`: `editor@example.com` with password `editor-demo-123`.

## The public demo resets itself

The [public demo](https://demo.lapis-cms.dev) uses shared accounts. Each reset restores content, accounts and uploads from a clean snapshot and signs everyone out. The footer shows when the next reset is due.

`DEMO_RESET_MINUTES` sets the interval in minutes. The default is `60`. Use `0` to disable resets, as in the local `.env`.

```bash
./lapis demo:seed            # after the deploy: the demo content, and the first clean snapshot
./lapis demo:snapshot        # saves the current content as the clean state (storage/backups/crumb-clean.tar.gz)
./lapis demo:reset           # starts over now
```

Tempest checks `demo:reset-if-due` every 15 minutes (`app/Console/DemoReset.php`).

Before deploying to fortrabbit:

1. If you use `replace`, exclude `/storage/content`, `/storage/uploads`, `/storage/backups` and `/storage/logs`. Otherwise each deployment deletes the database, accounts, uploads and backups. Leave `/storage/cache` out of the exclusions to clear it on deployment.
2. Set `DEMO_RESET_MINUTES=60` and run `php lapis schedule:run` every minute with cron.
3. Save a new snapshot after creating an admin account or changing the content you want to keep. A reset also restores accounts.

## What is where

- `pages/index.php`: the home page: the hero with the `<x-loaf>` illustration, "On the counter today" (from the products table, by the Featured category setting), what we bake and the prices (`<x-repeat>`), about us, how a loaf is made, a review, featured questions, the pre-order form (`forms/preorder.php`).
- `components/`: `x-layout` (header, menu from the settings, footer), `x-product-list`, `x-product-image`, `x-post-card`, `x-loaf`, `x-wheat`.
- `lapis.config.php`: language (`en`), global settings, page types (page, journal post, campaign page), image sizes, `Bakery` JSON-LD.
- `assets/`: CSS, fonts (Marcellus, Albert Sans), JS modules with the import map, `images/workshop.svg`, a drawing of each product (`images/products/`).

## The tour: every Lapis feature

The **`/demo`** page goes through every feature of Lapis: where to see it, which file does it, what to try.

- `pages/journal/` (the workshop journal, `post` type, htmx "More posts"), `pages/feed.xml.php` (an RSS route file)
- `pages/guides/[...path].php` (a catch-all), `pages/_types/landing.php` (a campaign page, e.g. `/christmas-rolls`)
- `data/products.php` (a data table) → `pages/products/` (filtering, live search with htmx, product pages with a `#[Get]` loader, `#[Cached]`, `#[Paths]`)
- `data/faq.php` (a schemaless collection, `documents: true`) → `pages/faq.php` (FAQPage JSON-LD)
- `app/Models/Subscriber.php` + `app/Migrations/` (a Tempest model) → `pages/newsletter.php` (`#[Post]`, `validate()`, `RateLimit`)
- `pages/api/products.php` (GET JSON, `#[Query]` filters, POST with `#[ApiKey('DEMO_API_KEY')]`), `pages/api/_middleware.php` (`Cors` for a made-up web shop), `pages/webhook/courier.php` (`#[CrossSite]`, `Webhook::verify()`, `DEMO_WEBHOOK_SECRET`)
- `pages/wholesale/` (`BasicAuth`: partner / sourdough or `DEMO_PARTNER_PASSWORD`, `NoIndex`, `Skip`), `pages/_middleware.php` (headers, a cache rule for the FAQ), `pages/_maintenance.php`
- `forms/feedback.php` → `/feedback` (every field type)
- the opening hours plugin (`lapis/opening-hours`, `composer.json`). See `pages/opening-hours.php` for the block, setting and closure dates
- `app/Console/DemoSeed.php`: the site's own console command

Earlier versions: the physiotherapist demo in `~/Projects/lapis-demo-heni-2026-11-25.tar.gz`, the Hungarian bakery in `~/Projects/lapis/demo-hu-2026-11-25.tar.gz`.

Lapis's tests live in the package, independent of this demo: [../packages/cms/docs/testing.md](../packages/cms/docs/testing.md).
