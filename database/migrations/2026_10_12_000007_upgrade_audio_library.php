<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contents', function (Blueprint $table): void {
            $table->boolean('audio_featured')->default(false)->index();
            $table->string('audio_mood', 80)->nullable()->index();
            $table->string('audio_age_rating', 24)->default('all_ages')->index();
            $table->boolean('kids_safe')->default(false)->index();
            $table->longText('lyrics_text')->nullable();
            $table->string('lyrics_source_url', 2048)->nullable();
            $table->boolean('lyrics_licensed')->default(false);
        });

        Schema::create('audio_favorites', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('content_id')->constrained('contents')->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['user_id', 'content_id']);
        });

        Schema::create('audio_recently_played', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('content_id')->constrained('contents')->cascadeOnDelete();
            $table->unsignedInteger('play_count')->default(1);
            $table->timestamp('last_played_at')->index();
            $table->timestamps();
            $table->unique(['user_id', 'content_id']);
        });

        Schema::create('audio_playlists', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name', 120);
            $table->string('slug', 150)->unique();
            $table->text('description')->nullable();
            $table->string('cover_path')->nullable();
            $table->boolean('is_public')->default(true)->index();
            $table->boolean('is_featured')->default(false)->index();
            $table->timestamps();
        });

        Schema::create('audio_playlist_content', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('audio_playlist_id')->constrained('audio_playlists')->cascadeOnDelete();
            $table->foreignId('content_id')->constrained('contents')->cascadeOnDelete();
            $table->unsignedInteger('position')->default(0);
            $table->timestamps();
            $table->unique(['audio_playlist_id', 'content_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audio_playlist_content');
        Schema::dropIfExists('audio_playlists');
        Schema::dropIfExists('audio_recently_played');
        Schema::dropIfExists('audio_favorites');
        Schema::table('contents', function (Blueprint $table): void {
            $table->dropColumn(['audio_featured', 'audio_mood', 'audio_age_rating', 'kids_safe', 'lyrics_text', 'lyrics_source_url', 'lyrics_licensed']);
        });
    }
};
