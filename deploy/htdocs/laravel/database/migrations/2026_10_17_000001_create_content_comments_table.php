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
            $table->string('context_url', 2048)->nullable();
        });

        Schema::create('content_comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('content_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->text('body');
            $table->string('status', 20)->default('approved')->index();
            $table->text('admin_reply')->nullable();
            $table->string('admin_reaction', 20)->nullable();
            $table->timestamps();
            $table->index(['content_id', 'status', 'created_at']);
        });

        // Carry existing reviews and their moderation/replies into the new
        // public comment thread while leaving their star ratings intact.
        DB::table('ratings')
            ->whereNotNull('review')
            ->where('review', '<>', '')
            ->orderBy('id')
            ->get(['id', 'content_id', 'user_id', 'review', 'review_status', 'admin_reply', 'admin_reaction', 'created_at', 'updated_at'])
            ->each(function ($review): void {
                DB::table('content_comments')->insert([
                    'id' => $review->id,
                    'content_id' => $review->content_id,
                    'user_id' => $review->user_id,
                    'body' => $review->review,
                    'status' => $review->review_status === 'rejected' ? 'rejected' : ($review->review_status === 'pending' ? 'pending' : 'approved'),
                    'admin_reply' => $review->admin_reply,
                    'admin_reaction' => $review->admin_reaction,
                    'created_at' => $review->created_at,
                    'updated_at' => $review->updated_at,
                ]);
            });
    }

    public function down(): void
    {
        Schema::dropIfExists('content_comments');

        Schema::table('feedback', function (Blueprint $table) {
            $table->dropColumn('context_url');
        });
    }
};
