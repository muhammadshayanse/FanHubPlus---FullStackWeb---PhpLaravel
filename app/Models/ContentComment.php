<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ContentComment extends Model
{
    protected function casts(): array
    {
        return ['edited_at' => 'datetime'];
    }

    protected $fillable = [
        'content_id', 'user_id', 'parent_id', 'body', 'status', 'admin_reply', 'admin_reaction',
    ];

    public function content(): BelongsTo
    {
        return $this->belongsTo(Content::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function replies(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('created_at');
    }

    public function reactions(): HasMany
    {
        return $this->hasMany(ContentCommentReaction::class, 'comment_id');
    }

    public function staffReactions(): HasMany
    {
        return $this->reactions()
            ->whereIn('reaction', ['like', 'dislike'])
            ->whereHas('user', fn ($query) => $query->where('is_admin', true));
    }
}
