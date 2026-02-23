<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
        // 'role'  - perdoret Spatie
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }


    // ROLE HELPER METHODS

    /**
     * Check if user is Admin
     */
    public function isAdmin(): bool
    {
        return $this->hasRole('admin');
    }

    /**
     * Check if user is Manager
     */
    public function isManager(): bool
    {
        return $this->hasRole('manager');
    }

    /**
     * Check if user is Agent
     */
    public function isAgent(): bool
    {
        return $this->hasRole('agent');
    }

    /**
     * Check if user can view all data (Admin & Manager)
     */
    public function canViewAll(): bool
    {
        return $this->hasAnyRole(['admin', 'manager']);
    }

    /**
     * Get role display name
     */
    public function getRoleDisplayName(): string
    {
        if ($this->hasRole('admin')) return 'Administrator';
        if ($this->hasRole('manager')) return 'Manager';
        if ($this->hasRole('agent')) return 'Sales Agent';
        return 'Unknown';
    }

    /**
     * Get role badge color
     */
    public function getRoleBadgeColor(): string
    {
        if ($this->hasRole('admin')) return 'danger';
        if ($this->hasRole('manager')) return 'warning';
        if ($this->hasRole('agent')) return 'success';
        return 'secondary';
    }


    // RELATIONSHIPS

    public function leads()
    {
        return $this->hasMany(\App\Models\Lead::class, 'owner_id');
    }

    public function customers()
    {
        return $this->hasMany(\App\Models\Customer::class, 'owner_id');
    }
}
