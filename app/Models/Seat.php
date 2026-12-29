<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Seat extends Model
{
    public const TYPES = [
        'standard'   => 'Standard',
        'premium'    => 'Premium',
        'quiet_zone' => 'Quiet Zone',
    ];

    public const STATUSES = [
        'active'   => 'Active',
        'inactive' => 'Inactive',
    ];

    protected $fillable = ['seat_number', 'seat_type', 'status', 'notes'];

    /** A seat has many bookings. */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /** Nice label such as "Quiet Zone" for the stored value "quiet_zone". */
    public function getTypeLabelAttribute(): string
    {
        return self::TYPES[$this->seat_type] ?? ucfirst($this->seat_type);
    }
}
