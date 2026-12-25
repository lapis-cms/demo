<?php
/**
 * The home page (static route "/").
 *
 * The arrays below are only the default texts: once signed in, every heading
 * and paragraph is editable on the page. What we bake and the prices are
 * <x-repeat> lists (add, remove, reorder). "On the counter today" comes from
 * the products table, by Settings → Appearance → Featured category; the
 * featured questions from the FAQ collection (documents: true).
 */
$featured = (string) $site->get('featured', 'bread');
$products = $cms->data('products');
$categories = $products->table->columns['category']->options;
$today = $products->where('active', true)->where('category', $featured)->limit(4)->get();
$faq = array_values(array_filter($cms->data('faq')->get(), static fn (array $item) => ! empty($item['featured'])));

$offer = [
    ['color' => '#e9c9a0', 'title' => 'Sourdough bread', 'text' => 'Thirty-six hours of rising, a long bake, a crackling crust. White, rye, wholemeal.'],
    ['color' => '#f1d7b5', 'title' => 'Butter pastries', 'text' => 'Croissants, cocoa swirls, cheese scones: laminated before dawn, with real butter.'],
    ['color' => '#d9c2d6', 'title' => 'Seasonal cakes', 'text' => 'Whatever looks good at the market: apricot tart in summer, plum cake in autumn, walnut rolls in winter.'],
    ['color' => '#c9d7b8', 'title' => 'Coffee and breakfast', 'text' => 'Coffee roasted down the street, bread with butter and jam, a few tables by the window.'],
];

// Each item keeps its color; new ones take the palette in turn.
// (A closure cannot be written inline in an attribute: Tempest reads the ">" of "=>" as the end of the tag.)
$offerAttributes = static function (array $data, int $i): array {
    $palette = ['#e9c9a0', '#f1d7b5', '#d9c2d6', '#c9d7b8'];

    return ['style' => '--c:' . ($data['color'] ?? $palette[$i % 4]) . ';--i:' . $i];
};

$steps = [
    ['Starter', 'We have fed our sourdough starter twice a day since 2019. It makes the bread a little sour and keeps it fresh for days.'],
    ['Slow rise', 'The dough rests overnight in the cold. The flavour deepens, and the bread is easier to digest.'],
    ['Stone-baked', 'Into a hot oven, with steam at the start. That is what opens the crust along the scores.'],
];

$prices = [
    ['title' => 'White sourdough, 1 kg', 'note' => 'every day', 'amount' => '€4.90'],
    ['title' => 'Rye loaf, 750 g', 'note' => 'Tue, Thu, Sat', 'amount' => '€4.50'],
    ['title' => 'Butter croissant', 'note' => 'every day', 'amount' => '€1.90'],
    ['title' => 'Cocoa swirl', 'note' => 'every day', 'amount' => '€1.70'],
];
?>
<x-layout>
    <section class="wrap hero-grid">
        <div class="hero">
            <x-block name="hero_kicker" tag="p" class="kicker">A bakery on Sourdough Lane, since 2019</x-block>
            <x-block name="hero_title" tag="h1">Bread that had time to grow</x-block>
            <x-block name="hero_lead" tag="p" class="lead">Sourdough bread, butter pastries and seasonal cakes, fresh every morning. Order ahead and we’ll have your order wrapped and ready for pickup.</x-block>
            <div class="acts">
                <x-block name="hero_cta" type="link" class="btn" href="#preorder">Pre-order</x-block>
                <x-block name="hero_more" type="link" class="more" href="/products">Everything we bake →</x-block>
            </div>
        </div>
        <div class="hero-art"><x-loaf /></div>
    </section>

    <section class="wrap today" :if="$today !== []">
        <div class="section-head">
            <x-block name="today_title" tag="h2">On the counter today</x-block>
            <a class="more" :href="'/products?category=' . $featured">All {{ mb_strtolower($categories[$featured] ?? '') }} →</a>
        </div>
        <x-product-list :products="$today" :categories="$categories" />
    </section>

    <section id="offer" class="wrap split">
        <div>
            <x-block name="offer_title" tag="h2">What we bake</x-block>
            <x-block name="offer_text" tag="p">We bake a small batch each morning. If we sell out, the next batch is ready tomorrow.</x-block>
        </div>
        <x-repeat name="offer" tag="ul" class="offer rv" item-tag="li" :items="$offer" :item-attributes="$offerAttributes">
            <span class="pill"></span>
            <x-block name="title" tag="h3">New item</x-block>
            <x-block name="text" tag="p">A short description.</x-block>
        </x-repeat>
    </section>

    <section id="about" class="about">
        <div class="wrap">
            <x-block name="portrait" type="image" class="portrait rv" size="440x528" :src="$cms->asset('images/workshop.svg')" alt="The workshop of Crumb Bakery" />
            <div>
                <x-block name="about_title" tag="h2">Two bakers, one oven</x-block>
                <x-block name="about_text" type="richtext">
                    <p>Nora and Adam started in a small workshop where the oven took up more room than the counter. We still work the same way: few ingredients, a lot of time.</p>
                    <p>The flour comes from two local mills, the butter from a family dairy. What bread is left in the evening goes to the food-rescue point next door.</p>
                </x-block>
                <dl>
                    <div><x-block name="about_dt_1" tag="dt">Flour</x-block><x-block name="about_dd_1" tag="dd">From two local mills</x-block></div>
                    <div><x-block name="about_dt_2" tag="dt">Rising</x-block><x-block name="about_dd_2" tag="dd">24–36 hours</x-block></div>
                    <div><x-block name="about_dt_3" tag="dt">Additives</x-block><x-block name="about_dd_3" tag="dd">None</x-block></div>
                </dl>
            </div>
        </div>
    </section>

    <section class="wrap process">
        <x-block name="process_title" tag="h2">How a loaf is made</x-block>
        <ol class="rv">
            <li :foreach="$steps as $n => $step" :style="'--s:' . $n">
                <span class="step-no">{{ $n + 1 }}</span>
                <x-block :name="'step_' . $n . '_title'" tag="h3" :default="$step[0]" />
                <x-block :name="'step_' . $n . '_text'" tag="p" :default="$step[1]" />
            </li>
        </ol>
    </section>

    <section class="voice">
        <figure class="wrap">
            <x-block name="quote" tag="blockquote">“We get up earlier on Saturdays for the rye loaf. By the time we are home, half of it is gone.”</x-block>
            <x-block name="quote_author" tag="figcaption">Clara, from the next street (a made-up review)</x-block>
        </figure>
    </section>

    <section id="prices" class="wrap split">
        <div>
            <x-block name="prices_title" tag="h2">Prices</x-block>
            <x-block name="prices_text" tag="p">Pay by card or cash. Bring back your bread bag and get 20 cents back.</x-block>
        </div>
        <x-repeat name="prices" tag="ul" class="prices" item-tag="li" :items="$prices">
            <x-block name="title" tag="h3">New item</x-block>
            <x-block name="note" tag="span">every day</x-block>
            <x-block name="amount" tag="strong">€0.00</x-block>
        </x-repeat>
    </section>

    <section class="wrap faq-teaser" :if="$faq !== []">
        <x-block name="faq_title" tag="h2">People often ask</x-block>
        <details :foreach="$faq as $item" class="faq">
            <summary>{{ $item['question'] }}</summary>
            <p>{{ $item['answer'] }}</p>
        </details>
        <p><a class="more" href="/faq">All questions →</a></p>
    </section>

    <section id="preorder" class="contact">
        <div class="wrap">
            <div>
                <x-block name="order_title" tag="h2">Reserve ahead</x-block>
                <x-block name="order_text" tag="p">Try a pre-order with a made-up name and phone number. This demo saves the form, but no bakery will prepare an order.</x-block>
                <address>
                    <span :if="$site->phone">{{ $site->phone }}</span>
                    <span :if="$site->email"><a :href="'mailto:' . $site->email">{{ $site->email }}</a></span>
                    <span :if="$site->address">{{ $site->address }}</span>
                    <span :if="$site->hours">{{ $site->hours }}</span>
                </address>
            </div>
            <div class="card">
                <x-form name="preorder" class="order-form" />
            </div>
        </div>
    </section>
</x-layout>
