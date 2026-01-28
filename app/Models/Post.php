<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class Post extends Model
{
    private int $id;
    private string $title;
    private string $body;
    private string $slug;

    protected $fillable = [
        'id',
        'title',
        'body',
        'slug'    
    ];

    public function posts(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}

