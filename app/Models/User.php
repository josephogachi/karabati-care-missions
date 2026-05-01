<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable implements FilamentUser
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role', 
    ];

    /**
     * The attributes that should be hidden for serialization.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Determine if the user can access the Filament admin panel.
     */
 public function canAccessPanel(Panel $panel): bool
{
    // This will now work because your role is 'developer' in the DB
    return in_array($this->role, ['developer', 'admin', 'manager']);
}
    /**
     * Role Helper Methods
     */
    public function isDeveloper(): bool 
    { 
        return $this->role === 'developer'; 
    }

    public function isAdmin(): bool 
    { 
        return $this->role === 'admin'; 
    }

    public function isContentManager(): bool 
    { 
        return $this->role === 'manager'; 
    }

    /**
     * Relationships
     */
    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }
}