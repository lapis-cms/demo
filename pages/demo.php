<?php
/**
 * /demo: the tour of Lapis: every feature, where to see it, which file does it,
 * and what to try. The text here is not editable on purpose (it documents code).
 */
$sections = [
    'Getting started' => [
        ['A new site in one command', null, 'composer create-project lapis/app my-site', 'An empty but working starter site (layout, home page, [slug], 404, config). It runs ./lapis setup at the end. This demo started from it.'],
    ],
    'Routing' => [
        ['A static page', '/privacy', 'pages/privacy.php', 'The file is the route. Its page record is created on the first edit.'],
        ['A dynamic page with a page record', '/journal/our-starter-turns-six', 'pages/journal/[slug].php', 'It matches existing records only: try /journal/no-such-post (404).'],
        ['A catch-all, any depth', '/guides/sourdough/feeding-at-home', 'pages/guides/[...path].php', 'Breadcrumbs from the path, the child pages below. A new article: Pages → New page, path guides/….'],
        ['A page type\'s template', '/christmas-rolls', 'pages/_types/landing.php', 'A new page of the "Campaign page" type gets this template at any path.'],
        ['A general page', null, 'pages/[slug].php', 'Pages → New page → e.g. "our-flour": an editable page right away.'],
        ['Your own 404', '/no-such-page', 'pages/_404.php', 'Its text is a global block, editable.'],
        ['The route list', null, './lapis routes', 'With methods, route files, loader pages and plugin pages.'],
    ],
    'Editing on the page' => [
        ['Text, formatted text, image, link', '/', 'pages/index.php', 'Sign in and click any heading or paragraph. Ctrl+S saves, Ctrl+Shift+S publishes.'],
        ['Global blocks', '/', 'components/x-layout.view.php', 'The "Pre-order" button in the header and the footer note are the same on every page.'],
        ['Repeatable lists', '/#prices', 'pages/index.php (<x-repeat>)', 'The prices and "What we bake": add, reorder, duplicate items.'],
        ['Drafts and publishing', null, 'toolbar → Drafts', 'Review your drafts. Publish one page at a time or all at once.'],
        ['History', null, '"History" while editing', 'Restore an earlier version as a draft.'],
        ['Scheduling and preview links', null, 'Drafts → Schedule…, Page → Preview link', 'The link shows the drafts without signing in, for 3 days.'],
        ['Editing offline', null, 'switch the network off while typing', 'The editor keeps the text and saves it when you are back.'],
        ['On phones too', null, 'open it on a phone, signed in', 'The toolbar and the format bar work on touch screens.'],
    ],
    'Images and media' => [
        ['The place sets the size', '/#about', 'pages/index.php (size="440x528")', 'Upload a big photo in place of the workshop image: 1x/2x WebP variants, cropped around the focus point.'],
        ['Named sizes', '/journal/our-starter-turns-six', 'lapis.config.php → imageSizes', 'The cover image is "cover", product images are "card".'],
        ['Media library', null, 'toolbar → Media library', 'Search, alt text, focus point, "where it is used", replace, PDFs too.'],
    ],
    'Your own data' => [
        ['A data table', '/products', 'data/products.php', 'Open Data in the toolbar. Add a product, move it in the list and search for it. Lapis creates the table automatically.'],
        ['A page per record, with a loader', '/products/rye-loaf', 'pages/products/[slug].php', '#[Get] loader, #[Cached(tables:)], #[Paths] for the sitemap. Missing: 404.'],
        ['Filtering and live search (htmx)', '/products?category=pastry', 'pages/products/index.php', 'Type in the search field: the list updates without reloading the page.'],
        ['Data on the home page', '/', 'pages/index.php ($cms->data(…))', '"On the counter today" follows Settings → Featured category.'],
        ['A collection without a fixed schema', '/faq', 'data/faq.php (documents: true)', 'A new field needs no migration. FAQPage JSON-LD for search engines. The featured ones are on the home page too.'],
        ['A Tempest model and migration', '/newsletter', 'app/Models/Subscriber.php, app/Migrations/', 'The migration runs on boot, and the model stores the newsletter subscribers.'],
        ['Demo content', null, './lapis demo:seed', 'The site\'s own console command, from the app/Console folder.'],
    ],
    'Forms and page functions' => [
        ['Form builder', '/#preorder', 'forms/preorder.php', 'Works without JavaScript too. The submissions are in toolbar → Submissions. The campaign page uses it as well.'],
        ['Every field type', '/feedback', 'forms/feedback.php', 'Radio buttons, select, number, date, URL, checkbox, groups.'],
        ['Your own #[Post] function with validation', '/newsletter', 'pages/newsletter.php', 'Leave a required field empty and submit. The page shows an error for each missing value and keeps your other entries (HTTP 422).'],
        ['Rate limit', '/newsletter', '#[Middleware(new RateLimit(…))]', 'The 6th quick submission gets 429.'],
    ],
    'Route files, API, webhook' => [
        ['RSS feed', '/feed.xml', 'pages/feed.xml.php', 'A route file without a template, from the journal posts.'],
        ['JSON API', '/api/products', 'pages/api/products.php', 'GET for anyone, POST only with an API key (DEMO_API_KEY in .env).'],
        ['The QUERY method', null, "#[Query]: curl -X QUERY /api/products -H 'Content-Type: application/json' -d '{\"max_price\":3}'", 'Filters in the request body. It is read-only, so no cross-site check and no page cache.'],
        ['CORS for another site', null, 'pages/api/_middleware.php (new Cors(…))', 'The made-up web shop (https://shop.crumb.example and its subdomains) may call the API with fetch(). Cors answers the OPTIONS preflight.'],
        ['A signed webhook', null, 'pages/webhook/courier.php', '#[CrossSite] + Webhook::verify(). Without a signature: 403.'],
    ],
    'Middleware' => [
        ['A password-protected area', '/wholesale', 'pages/wholesale/_middleware.php', 'partner / sourdough (or DEMO_PARTNER_PASSWORD). Editors get in without it.'],
        ['An exception to inheritance', '/wholesale/how-it-works', "'how-it-works' => new Skip(BasicAuth::class)", 'This page shows without the password.'],
        ['Headers, a closure, a page cache rule', '/faq', 'pages/_middleware.php', 'Permissions-Policy and an X-Demo header everywhere, a 5-minute cache for the FAQ.'],
        ['Maintenance', null, './lapis down --message="…"', 'Visitors see pages/_maintenance.php, editors keep working. End: ./lapis up'],
    ],
    'Plugin' => [
        ['A plugin: opening hours', '/opening-hours', 'composer.json → lapis/opening-hours', 'Its own block type, setting, toolbar panel and data table (Closed days), with schema.org opening hours on every page.'],
        ['Using a plugin on a page', '/opening-hours', 'pages/opening-hours.php', 'The site\'s page places the plugin\'s block and setting, and lists the upcoming closed days from its table.'],
    ],
    'Settings, menu, look' => [
        ['Global settings', null, 'lapis.config.php → settings (new Text(…), new Color(…), new Rows(…))', 'Toolbar → Settings: phone, accent color, social links, featured category.'],
        ['A menu from the pages', null, '$cms->menu() in the layout', 'Page panel → "Show in the menu". While none is marked, the Main menu setting shows.'],
        ['Your own components', '/journal', 'components/x-post-card.view.php, x-product-list, x-loaf', 'They read their attributes from $attributes.'],
        ['Translations', null, 'packages/cms/lang/hu.php', 'Lapis writes in English and ships a Hungarian translation. With locale: \'hu\' the editor speaks Hungarian. A site\'s lang/{locale}.php can override it.'],
    ],
    'SEO' => [
        ['Search engines and sharing', null, 'Page panel → Search engines and sharing', 'SEO title, description, canonical, noindex, a Google preview.'],
        ['Sitemap and robots', '/sitemap.xml', 'automatic', 'The product pages from #[Paths]. Password-protected pages are left out.'],
        ['Redirects and the 404 log', null, 'toolbar → SEO', 'Rename a page, and the old address answers 301 to the new one.'],
        ['Automatic sharing image', null, 'lapis.config.php → ogImage', 'When a page has no image of its own: see og:image in the source of a post.'],
        ['Structured data', '/', "lapis.config.php → schema: new SchemaOrg(type: 'Bakery')", 'Bakery on the home page, BlogPosting in the journal, FAQPage on the FAQ, opening hours from the plugin.'],
        ['Checks', null, 'toolbar → SEO → This page', 'Title and description length, h1, heading order, alt texts, JSON-LD.'],
    ],
    'Team' => [
        ['Roles', '/_lapis/login', 'editor@example.com / editor-demo-123', 'An editor manages the content. Settings, Users, redirects and the Log are for admins only.'],
        ['Users', null, 'toolbar → Users (admin)', 'Create an account with a password or send an email invitation. You can change roles and disable accounts. You cannot remove the last admin.'],
        ['Log', null, 'toolbar → Log (admin)', 'Who published, changed or deleted what. Filter by type and person.'],
        ['A page for admins only', null, 'new RequireRole(Role::Admin)', 'As middleware for a folder or a page function.'],
        ['From the console', null, './lapis user:create --role=editor, user:role, user:disable', 'Manage users on the server.'],
    ],
    'Running it' => [
        ['Backup and restore', null, './lapis backup, ./lapis backup:restore', 'The database and the uploads in one file, and a daily backup with cron.'],
        ['Checks before going live', null, './lapis doctor, ./lapis deploy', 'PHP extensions, memory for images, HTTPS, e-mail, backups.'],
        ['Forgotten password', '/_lapis/login', '.env → MAIL_SMTP_*', 'The link shows only with mail set up.'],
        ['A demo that starts over', null, './lapis demo:snapshot, demo:reset (app/Console/DemoReset.php)', 'A #[Schedule(Every::QUARTER)] command restores the clean snapshot every DEMO_RESET_MINUTES. Cron runs ./lapis schedule:run.'],
    ],
];
?>
<x-layout title="The Lapis demo">
    <section class="wrap page demo">
        <h1>What can Lapis do?</h1>
        <p class="lead">Crumb Bakery is a fictional bakery. Choose a topic to see what you can try and which files control it.</p>
        <p><a href="/_lapis/login?redirect=/demo">Sign in to edit the demo</a> with <strong>editor@example.com</strong> and the password <strong>editor-demo-123</strong>.</p>
        <p>Anyone can use this account. Use made-up details only. When the demo resets, it removes your changes and signs everyone out. Check the footer for the next reset.</p>
        <nav class="chips" aria-label="Topics">
            <a :foreach="array_keys($sections) as $n => $name" :href="'#t' . $n">{{ $name }}</a>
        </nav>
        <div :foreach="array_values($sections) as $n => $items" class="demo-section" :id="'t' . $n">
            <h2>{{ array_keys($sections)[$n] }}</h2>
            <table>
                <thead><tr><th scope="col">Feature</th><th scope="col">Where</th><th scope="col">Try it</th></tr></thead>
                <tbody>
                    <tr :foreach="$items as $item">
                        <th scope="row">{{ $item[0] }}<?php if ($item[1] !== null): ?><br><a :href="$item[1]">{{ $item[1] }}</a><?php endif; ?></th>
                        <td><span class="code">{{ $item[2] }}</span></td>
                        <td>{{ $item[3] }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
</x-layout>
