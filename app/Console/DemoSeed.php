<?php

declare(strict_types=1);

namespace App\Console;

use Lapis\Auth\Auth;
use Lapis\Auth\Role;
use Lapis\Content\BlockRepository;
use Lapis\Content\PageRepository;
use Lapis\Data\DataRegistry;
use Lapis\Data\Records;
use Lapis\Database\Db;
use Tempest\Console\Console;
use Tempest\Console\ConsoleCommand;
use Tempest\Console\ExitCode;

/**
 * Demo content: ./lapis demo:seed
 *
 * Journal posts, guide pages, a campaign page (page records with blocks),
 * products (a data table), FAQ (a document collection), closed days and
 * opening hours (the opening hours plugin) and an editor account. It creates only what
 * is missing, so it can run again. Where the demo resets (DemoReset), the first run
 * also saves the clean state. Every name and detail is made up.
 *
 * The site's own console command: Tempest's discovery picks it up from app/.
 */
final readonly class DemoSeed
{
    public function __construct(
        private Console $console,
        private PageRepository $pages,
        private BlockRepository $blocks,
        private DataRegistry $tables,
        private Db $db,
        private Auth $auth,
        private OldContent $old,
        private DemoReset $reset,
    ) {}

    #[ConsoleCommand(name: 'demo:seed', description: 'Demo content for the demo site (can run again)')]
    public function __invoke(): ExitCode
    {
        $this->old->convert();
        $this->posts();
        $this->guides();
        $this->landing();
        $this->products();
        $this->faq();
        $this->closedDays();
        $this->openingHours();
        $this->editor();

        // Where the demo starts over, it needs a clean state to go back to.
        if (DemoReset::minutes() > 0 && ! $this->reset->hasSnapshot() && $this->reset->snapshot() !== ExitCode::SUCCESS) {
            return ExitCode::ERROR;
        }

        $this->console->success('Done. The tour: /demo');

        return ExitCode::SUCCESS;
    }

    private function posts(): void
    {
        $posts = [
            [
                'journal/our-starter-turns-six',
                'Our starter turns six',
                'We have fed it twice a day for six years. In that time a starter grows a taste of its own.',
                14,
                '<p>It began in a jam jar in the spring of 2019: flour, water and a lot of patience. Every loaf we bake still rises with it.</p><h2>What makes it different?</h2><ul><li>the long ripening gives a mild, deep sourness,</li><li>the bread stays fresh for days,</li><li>the starter changes with the air of the workshop, so no two are alike.</li></ul>',
            ],
            [
                'journal/why-the-crust-opens',
                'Why the crust opens',
                'The score is not decoration: it shows the loaf where to grow.',
                7,
                '<p>In the first minutes in the oven the dough is still growing. A cut made with a blade decides where the crust opens.</p><ol><li>a sharp blade, a quick cut,</li><li>plenty of steam for the first ten minutes,</li><li>a hot stone underneath.</li></ol>',
            ],
            [
                'journal/plum-cake-is-back',
                'The plum cake is back',
                'From September to the end of the season, on Fridays and Saturdays.',
                2,
                '<p>This year the plums come from a small family farm in the next county again. The base is sourdough, the top a cinnamon crumble.</p><blockquote>As long as there are good plums, there will be plum cake.</blockquote>',
            ],
        ];

        foreach ($posts as [$path, $title, $lead, $daysAgo, $body]) {
            if ($this->pages->findByPath($path) !== null) {
                continue;
            }

            $page = $this->pages->create($path, $title, type: 'post', status: 'published', description: $lead);
            $this->db->run('UPDATE pages SET published_at = ?, created_at = ? WHERE id = ?', [$this->ago($daysAgo), $this->ago($daysAgo), $page->id]);
            $this->publish($page->scope(), ['lead' => ['text', $lead], 'body' => ['richtext', $body]]);
            $this->console->writeln("  post: /{$path}");
        }
    }

    private function guides(): void
    {
        $articles = [
            [
                'guides/sourdough',
                'Sourdough',
                '<p>A sourdough starter is flour and water in which wild yeasts and lactic acid bacteria live. This part is about keeping one at home.</p>',
            ],
            [
                'guides/sourdough/feeding-at-home',
                'Feeding a starter at home',
                '<p>One part starter, one part flour, one part water, once a day. If you bake rarely, one feed a week in the fridge is enough.</p>',
            ],
            [
                'guides/storing/freezing-bread',
                'How to freeze bread',
                '<p>Slice the bread and seal the slices in an airtight bag before freezing. Toast the slices straight from the freezer.</p>',
            ],
        ];

        foreach ($articles as [$path, $title, $body]) {
            if ($this->pages->findByPath($path) !== null) {
                continue;
            }

            $page = $this->pages->create($path, $title, status: 'published');
            $this->publish($page->scope(), ['body' => ['richtext', $body]]);
            $this->console->writeln("  guide: /{$path}");
        }
    }

    private function landing(): void
    {
        if ($this->pages->findByPath('christmas-rolls') !== null) {
            return;
        }

        $page = $this->pages->create(
            'christmas-rolls',
            'Christmas rolls',
            type: 'landing',
            status: 'published',
            description: 'Walnut and poppy seed rolls to pre-order, until 23 December.',
        );
        $this->publish($page->scope(), [
            'headline' => ['text', 'Christmas rolls the way your grandmother baked them'],
            'lead' => ['text', 'Walnut and poppy seed, in a rich buttery dough. To pre-order, until 23 December.'],
            'points' => ['richtext', '<ul><li>generously filled, with a thin dough,</li><li>with local walnuts and poppy seeds,</li><li>in a gift box if you like.</li></ul>'],
        ]);
        $this->console->writeln('  campaign page: /christmas-rolls');
    }

    private function products(): void
    {
        $table = $this->table('products');

        if ($table->count() > 0) {
            return;
        }

        foreach ([
            ['White sourdough', 'bread', 4.9, '1 kg', 'every day', 'gluten', '<p>Our best seller: white bread flour, 36 hours of rising, a crackling crust, an open crumb.</p>'],
            [
                'Rye loaf',
                'bread',
                4.5,
                '750 g',
                'Tue, Thu, Sat',
                'gluten',
                '<p>Thirty percent rye flour, with caraway. A denser crumb, a strong taste. For cheese and dripping.</p>',
            ],
            ['Wholemeal', 'bread', 4.7, '900 g', 'Wed, Fri', 'gluten', '<p>Wholemeal wheat flour with sunflower seeds and flax.</p>'],
            ['Seeded baguette', 'bread', 2.4, '300 g', 'every day', 'gluten, sesame', '<p>A thin, crisp baguette with sesame and poppy seeds on top.</p>'],
            ['Butter croissant', 'pastry', 1.9, '1 piece', 'every day', 'gluten, milk, egg', '<p>Before dawn, we fold butter into the dough to make 27 layers.</p>'],
            ['Cocoa swirl', 'pastry', 1.7, '1 piece', 'every day', 'gluten, milk, egg', '<p>Brioche dough with a dark chocolate and cocoa filling.</p>'],
            ['Curd cheese pocket', 'pastry', 1.8, '1 piece', 'Tue–Fri', 'gluten, milk, egg', '<p>Puff pastry with lemon-scented curd cheese.</p>'],
            ['Cheese scones', 'pastry', 3.5, '10 pieces', 'every day', 'gluten, milk, egg', '<p>Made with aged cheese, and baked with cheese on top.</p>'],
            ['Plum cake', 'cake', 2.9, '1 slice', 'Fri, Sat', 'gluten, milk', '<p>Fresh plums on a sourdough base, with a cinnamon crumble.</p>'],
            ['Walnut roll', 'cake', 12.9, '1 roll (500 g)', 'in December', 'gluten, milk, egg, walnut', '<p>For Christmas, to pre-order, in a rich buttery dough.</p>'],
        ] as [$name, $category, $price, $size, $days, $allergens, $description]) {
            $table->create(compact('name', 'category', 'price', 'size', 'days', 'allergens', 'description'));
        }

        $table->create([
            'name' => 'Pumpkin seed bread (draft)',
            'category' => 'bread',
            'price' => 4.8,
            'active' => false,
            'description' => '<p>This one does not show: its "Shown" switch is off.</p>',
        ]);
        $this->console->writeln('  products: 11 records');
    }

    private function faq(): void
    {
        $faq = $this->table('faq');

        if ($faq->count() > 0) {
            return;
        }

        foreach ([
            ['How early do I have to pre-order?', 'Order by 4 pm the day before pickup. For weekend orders, contact us on Thursday.', 'ordering', true],
            [
                'How long does my order wait?',
                'Until closing. If you cannot make it, call us and we keep it for the next day (it will not be that day\'s bread, of course).',
                'ordering',
                false,
            ],
            ['Do you have gluten-free bread?', 'No. We use wheat flour throughout the bakery, so we cannot safely make gluten-free bread.', 'products', true],
            ['How long does sourdough bread stay fresh?', 'Three or four days in a cloth bag. After that it is good toasted, or freeze it in slices.', 'products', true],
            ['Can I pay by card?', 'Yes, by card, by phone and in cash.', 'other', false],
        ] as [$question, $answer, $topic, $featured]) {
            $faq->create(compact('question', 'answer', 'topic', 'featured'));
        }

        $this->console->writeln('  FAQ: 5 questions');
    }

    private function closedDays(): void
    {
        $days = $this->table('closed-days');

        if ($days->count() > 0) {
            return;
        }

        $year = (int) date('Y');

        foreach ([["{$year}-12-25", 'Christmas'], ["{$year}-12-26", 'Christmas'], [($year + 1) . '-01-01', 'New Year']] as [$day, $reason]) {
            if ($day < date('Y-m-d')) {
                continue;
            }

            $days->create(['day' => $day, 'reason' => $reason]);
        }

        $this->console->writeln('  closed days');
    }

    /** The plugin's block on /opening-hours: the same hours as the short text in Settings. */
    private function openingHours(): void
    {
        if ($this->blocks->value(BlockRepository::GLOBAL, 'opening_hours') !== null) {
            return;
        }

        $this->publish(BlockRepository::GLOBAL, [
            'opening_hours' => [
                'hours',
                [
                    ['days' => 'Monday', 'closed' => true],
                    ['days' => 'Tuesday–Friday', 'open' => '07:00', 'close' => '18:00'],
                    ['days' => 'Saturday', 'open' => '07:00', 'close' => '13:00'],
                    ['days' => 'Sunday', 'closed' => true],
                ],
            ],
        ]);
        $this->console->writeln('  opening hours');
    }

    /** An account with the editor role: it edits the content, not the settings or the users. */
    private function editor(): void
    {
        if ($this->db->value('SELECT id FROM users WHERE email = ?', ['editor@example.com']) !== null) {
            return;
        }

        $this->auth->createUser('editor@example.com', 'editor-demo-123', 'Rosie from the counter', Role::Editor);
        $this->console->writeln('  editor: editor@example.com / editor-demo-123');
    }

    /** @param array<string, array{0: string, 1: mixed}> $blocks name => [type, value] */
    private function publish(string $scope, array $blocks): void
    {
        foreach ($blocks as $name => $block) {
            $this->blocks->saveDraft($scope, $name, $block[0], $block[1]);
        }

        $this->blocks->publish([$scope]);
    }

    private function table(string $name): Records
    {
        return new Records($this->tables->get($name) ?? throw new \RuntimeException("No such table: {$name}"), $this->db);
    }

    private function ago(int $days): string
    {
        return gmdate('Y-m-d H:i:s', time() - ($days * 86_400));
    }
}
