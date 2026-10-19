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

        // MariaDB reports id types as "bigint(20) unsigned" while MySQL may
        // omit the display width. Match the type by its stable metadata fields.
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
            if (! preg_match('/\A[A-Za-z0-9_]+\z/', $table)) {
                continue;
            }

            DB::statement("ALTER TABLE `{$table}` MODIFY `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT");
        }
    }

    public function down(): void
    {
        // Keep repaired ID generators; reverting would break future inserts.
    }
};
