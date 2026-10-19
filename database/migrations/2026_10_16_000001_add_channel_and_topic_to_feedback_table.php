<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('feedback', function (Blueprint $table) {
            $table->string('channel', 20)->default('feedback');
            $table->string('topic', 40)->nullable();
        });

        DB::table('feedback')->where('type', 'general')->update([
            'channel' => 'contact',
            'topic' => 'general_question',
        ]);

        DB::table('feedback')->where('type', 'bug')->update(['topic' => 'bug']);
        DB::table('feedback')->where('type', 'suggestion')->update(['topic' => 'suggestion']);
        DB::table('feedback')->where('type', 'report')->update(['topic' => 'content_report']);
    }

    public function down(): void
    {
        Schema::table('feedback', function (Blueprint $table) {
            $table->dropColumn(['channel', 'topic']);
        });
    }
};
