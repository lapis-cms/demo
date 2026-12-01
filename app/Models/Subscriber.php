<?php

declare(strict_types=1);

namespace App\Models;

use Tempest\Database\IsDatabaseModel;
use Tempest\Database\PrimaryKey;
use Tempest\Database\Table;

/**
 * An "A" table: a Tempest model in the site's app/ folder (App\ namespace, loaded even without a composer.json).
 * The migration in app/Migrations creates its table, on boot by itself.
 */
#[Table('subscribers')]
final class Subscriber
{
    use IsDatabaseModel;

    public PrimaryKey $id;

    public function __construct(
        public string $name = '',
        public string $email = '',
        public string $interest = '',
        public string $created_at = '',
    ) {}
}
