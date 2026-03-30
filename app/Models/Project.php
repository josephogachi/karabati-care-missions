<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'image',
        'excerpt',
        'content',
        'is_active',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'goal_amount' => 'decimal:2',
            'current_amount' => 'decimal:2',
        ];
    }

    /**
     * Get the donations assigned to this project.
     */
    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }
}