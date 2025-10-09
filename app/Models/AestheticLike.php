<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AestheticLike extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'aesthetic_post_id'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function aestheticPost(): BelongsTo
    {
        return $this->belongsTo(AestheticPost::class);
    }
}

