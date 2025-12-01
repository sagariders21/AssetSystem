<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Check if user is a developer
     */
    public function isDeveloper(): bool
    {
        return $this->role === 'developer';
    }

    /**
     * Check if user is a system admin
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user is a standard user
     */
    public function isStandardUser(): bool
    {
        return $this->role === 'standard_user';
    }

    /**
     * Check if user has permission for a specific action
     */
    public function hasPermission(string $permission): bool
    {
        return match($permission) {
            'manage_users' => $this->isDeveloper(), // Only developers can manage users
            'manage_assets' => $this->isDeveloper() || $this->isAdmin(),
            'view_all_assets' => $this->isDeveloper() || $this->isAdmin(),
            'view_assigned_assets' => true, // All users can view their assigned assets
            'edit_assets' => $this->isDeveloper() || $this->isAdmin(),
            'delete_assets' => $this->isDeveloper() || $this->isAdmin(),
            'view_history' => $this->isDeveloper() || $this->isAdmin(),
            default => false,
        };
    }

    /**
     * Get user's assigned assets
     */
    public function assignedAssets()
    {
        return $this->hasMany(Asset::class, 'user_id');
    }
}