<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuccessStory extends Model
{
    protected $fillable = [
        'name',
        'role',
        'location',
        'quote',
        'image',
        'is_featured',
    ];
}