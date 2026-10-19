<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('users', 'role') && DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE users MODIFY role ENUM('user', 'organizer', 'admin', 'super_admin') NOT NULL DEFAULT 'user'");
        }

        DB::table('users')
            ->where('id', (int) config('fanhub.super_admin_id', 1))
            ->where('email', 'adminshayan@fanhubplus.com')
            ->update(['is_admin' => true, 'role' => 'super_admin']);
    }

    public function down(): void
    {
        DB::table('users')
            ->where('id', (int) config('fanhub.super_admin_id', 1))
            ->where('role', 'super_admin')
            ->update(['is_admin' => true, 'role' => 'admin']);

        if (Schema::hasColumn('users', 'role') && DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE users MODIFY role ENUM('user', 'organizer', 'admin') NOT NULL DEFAULT 'user'");
        }
    }
};
