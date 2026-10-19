<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        // Some imported MySQL tables lost AUTO_INCREMENT on their standard
        // BIGINT primary key. Eloquent inserts then fail because no id is set.
        $tables = DB::select(<<<'SQL'
            SELECT TABLE_NAME
            FROM information_schema.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE()
              AND COLUMN_NAME = 'id'
              AND DATA_TYPE = 'bigint'
              AND COLUMN_TYPE LIKE '%unsigned%'
              AND COLUMN_KEY = 'PRI'
              AND EXTRA NOT LIKE '%auto_increment%'
        SQL);

        foreach ($tables as $row) {
            $table = (string) $row->TABLE_NAME;

            // Identifiers cannot be bound as query parameters. Restrict names
            // returned by information_schema to ordinary MySQL identifiers.
            if (! preg_match('/\A[A-Za-z0-9_]+\z/', $table)) {
                continue;
            }

            DB::statement("ALTER TABLE `{$table}` MODIFY `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT");
        }
    }

    public function down(): void
    {
        // Keep repaired ID generators; restoring a broken schema is unsafe.
    }
};
