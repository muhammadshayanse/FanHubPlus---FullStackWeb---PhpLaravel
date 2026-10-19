<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContentCommentReaction extends Model
{
    protected $fillable = ['comment_id', 'user_id', 'reaction'];

    public function comment(): BelongsTo
    {
        return $this->belongsTo(ContentComment::class, 'comment_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
