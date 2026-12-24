<?php

declare(strict_types=1);

namespace App\Console;

use Lapis\Content\BlockRepository;
use Lapis\Content\PageRepository;
use Lapis\Data\DataRegistry;
use Lapis\Data\Records;
use Lapis\Database\Db;
use Lapis\Paths;
use Tempest\Console\Console;

/**
 * Turns the content of the demo's first version (Morzsa Bakery, prices in forint)
 * into today's (Crumb Bakery, euro). ./lapis demo:seed runs it, and it changes only
 * what is still old. Once the live demo has been through it, this class can go.
 */
final readonly class OldContent
{
    /** The clean snapshot of the first version. */
    private const string SNAPSHOT = 'demo-clean';

    /** No product costs this much in euro, and none cost less in forint. */
    private const int FORINT = 100;

    private const array PRICES = [
        'white-sourdough' => 4.9,
        'rye-loaf' => 4.5,
        'wholemeal' => 4.7,
        'seeded-baguette' => 2.4,
        'butter-croissant' => 1.9,
        'cocoa-swirl' => 1.7,
        'curd-cheese-pocket' => 1.8,
        'cheese-scones' => 3.5,
        'plum-cake' => 2.9,
        'walnut-beigli' => 12.9,
        'pumpkin-seed-bread-draft' => 4.8,
    ];

    public function __construct(
        private Console $console,
        private Paths $paths,
        private PageRepository $pages,
        private BlockRepository $blocks,
        private DataRegistry $tables,
        private Db $db,
        private DemoReset $reset,
    ) {}

    public function convert(): void
    {
        // Where the demo resets, start from the old clean state: what visitors
        // changed since the last reset must not get into the new snapshot.
        if (DemoReset::minutes() > 0 && ! $this->reset->hasSnapshot() && is_file($this->paths->storage('backups', self::SNAPSHOT . '.tar.gz'))) {
            $this->reset->restore(self::SNAPSHOT);
        }

        $this->products();
        $this->landing();
        $this->db->run("UPDATE users SET name = 'Rosie from the counter' WHERE email = 'editor@example.com' AND name = 'Panni from the counter'");
    }

    private function products(): void
    {
        $table = $this->tables->get('products') ?? throw new \RuntimeException('No such table: products');
        $converted = 0;

        foreach (new Records($table, $this->db)->where('price', '>=', self::FORINT)->get() as $product) {
            $price = self::PRICES[$product['slug']] ?? null;

            if ($price === null) {
                continue;
            }

            $changes = ['price' => $price, 'description' => str_replace('a strong taste; for cheese', 'a strong taste. For cheese', (string) $product['description'])];

            if ($product['slug'] === 'walnut-beigli') {
                $changes = ['name' => 'Walnut roll', 'slug' => 'walnut-roll', ...$changes];
            }

            new Records($table, $this->db)->update((int) $product['id'], [...$product, ...$changes]);
            $converted++;
        }

        if ($converted > 0) {
            $this->console->writeln("  products now in euro: {$converted}");
        }
    }

    private function landing(): void
    {
        $page = $this->pages->findByPath('christmas-beigli');

        if ($page === null) {
            return;
        }

        // The old address redirects to the new one.
        $page = $this->pages->update($page, [
            'path' => 'christmas-rolls',
            'title' => 'Christmas rolls',
            'description' => 'Walnut and poppy seed rolls to pre-order, until 23 December.',
        ]);
        $this->blocks->saveDraft($page->scope(), 'headline', 'text', 'Christmas rolls the way your grandmother baked them');
        $this->blocks->publish([$page->scope()]);
        $this->console->writeln('  campaign page: /christmas-beigli is now /christmas-rolls');
    }
}
