<?php
/**
 * The frame of every page: <x-layout title="Optional title"> … </x-layout>
 *
 * Everywhere: $page (the current page), $site (global settings), $cms (helpers).
 *
 * Attributes are read from $attributes: Tempest also passes the page's own
 * variables to the component, so isset($title) would see any $title of the page.
 */
$__title = null;
foreach ($attributes ?? [] as $__key => $__value) {
    if ($__key === 'title') {
        $__title = $__value . ' – ' . $site->site_name;
    }
}
// The "Accent color" setting (a Color field: always a valid hex color).
$__accent = $site->get('accent', '#9a4a1c');
// htmx for visitors only: the editor needs full page loads.
$__boost = $cms->isEditor() ? 'false' : 'true';
// The public demo starts over regularly (app/Console/DemoReset.php).
$__reset = \App\Console\DemoReset::next();
$__every = \App\Console\DemoReset::minutes();
?>
<html :lang="$cms->locale()">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <x-seo :title="$__title" />
    <link rel="preload" :href="$cms->asset('fonts/marcellus-latin.woff2')" as="font" type="font/woff2" crossorigin>
    <style>:root{--accent:{{ $__accent }}}</style>
    <script nonce="{{ $cms->nonce() }}">document.documentElement.classList.add('js')</script>
    <x-importmap />
</head>
<body :hx-boost="$__boost">
<header class="wrap top">
    <a class="logo" href="/"><x-wheat />{{ $site->logo }}</a>
    <button type="button" class="menu" aria-expanded="false" aria-controls="menu">Menu</button>
    <nav id="menu" aria-label="Main menu">
        <a :foreach="$cms->menu() as $item" :href="$item['url']" :aria-current="$item['active'] ? 'page' : null">{{ $item['label'] }}</a>
        <x-block name="header_cta" type="link" class="line" href="/#preorder" global>Pre-order</x-block>
    </nav>
</header>

<main>
    <x-slot />
</main>

<footer class="foot">
    <div class="wrap">
        <div>
            <p class="logo"><x-wheat />{{ $site->logo }}</p>
            <address>
                <span>{{ $site->address }}</span>
                <span>{{ $site->hours }}</span>
                <span><a :href="'tel:' . str_replace(' ', '', (string) $site->phone)">{{ $site->phone }}</a></span>
            </address>
        </div>
        <nav class="foot-links" aria-label="More">
            <a href="/faq">FAQ</a>
            <a href="/guides">Guides</a>
            <a href="/newsletter">Newsletter</a>
            <a href="/feedback">Feedback</a>
            <a href="/wholesale">Wholesale</a>
            <a href="/demo">The Lapis demo</a>
            <a :foreach="$site->get('social', []) as $social" :href="$social['url']" rel="noopener">{{ $social['label'] }}</a>
        </nav>
        <p class="fine">
            <x-block name="footer_note" global>A made-up bakery: the demo site of Lapis CMS.</x-block>
            <span :if="$__reset !== null">Everything here resets every {{ $__every % 60 === 0 ? ($__every === 60 ? 'hour' : ($__every / 60) . ' hours') : $__every . ' minutes' }}. The next reset is at {{ $__reset }}.</span>
            <x-block name="privacy_link" type="link" href="/privacy" global>Privacy notice</x-block>
        </p>
    </div>
</footer>
</body>
</html>
