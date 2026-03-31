<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class News extends Model
{
   protected $fillable = [
    'title',
    'slug',
    'excerpt',
    'content',
    'image',
    'published_at',
    'is_published',
];

    // This ensures your date is treated as a Carbon object
    protected $casts = [
        'published_at' => 'datetime',
        'is_published' => 'boolean',
    ];
}