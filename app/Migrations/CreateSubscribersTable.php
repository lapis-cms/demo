<?php

declare(strict_types=1);

namespace App\Migrations;

use Tempest\Database\MigratesDown;
use Tempest\Database\MigratesUp;
use Tempest\Database\QueryStatement;
use Tempest\Database\QueryStatements\CreateTableStatement;
use Tempest\Database\QueryStatements\DropTableStatement;

// A Tempest migration: runs on boot when it is new. Roll back: ./lapis tempest migrate:down
final class CreateSubscribersTable implements MigratesUp, MigratesDown
{
    public string $name = '2026-11-25_create_subscribers_table';

    public function up(): QueryStatement
    {
        return new CreateTableStatement('subscribers')
            ->primary()
            ->text('name')
            ->text('email')
            ->text('interest', default: '')
            ->text('created_at');
    }

    public function down(): QueryStatement
    {
        return new DropTableStatement('subscribers');
    }
}
