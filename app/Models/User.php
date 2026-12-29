<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    /** Allowed roles: value stored in DB => label shown on screen. */
    public const ROLES = [
        'admin'   => 'Administrator',
        'student' => 'Student',
    ];

    protected $fillable = ['name', 'email', 'phone', 'password', 'role'];

    protected $hidden = ['password', 'remember_token'];

    /**
     * The "hashed" cast automatically hashes the password with bcrypt
     * whenever it is set, so plain-text passwords are never stored.
     */
    protected function casts(): array
    {
        return ['password' => 'hashed'];
    }

    /** A user has many bookings. */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
