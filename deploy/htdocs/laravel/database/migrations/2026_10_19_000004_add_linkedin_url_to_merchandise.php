<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('merchandise', function (Blueprint $table): void {
            $table->string('linkedin_url', 500)->nullable()->after('facebook_url');
        });
    }

    public function down(): void
    {
        Schema::table('merchandise', function (Blueprint $table): void {
            $table->dropColumn('linkedin_url');
        });
    }
};
