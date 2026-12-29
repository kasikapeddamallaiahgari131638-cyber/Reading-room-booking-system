<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    public const STATUSES = [
        'pending'   => 'Pending',
        'confirmed' => 'Confirmed',
        'cancelled' => 'Cancelled',
        'completed' => 'Completed',
    ];

    /** Only these statuses "hold" a seat. Cancelled/completed ones are ignored in conflict checks. */
    public const BLOCKING_STATUSES = ['pending', 'confirmed'];

    protected $fillable = [
        'user_id', 'seat_id', 'booking_date', 'start_time', 'end_time', 'status', 'purpose',
    ];

    protected function casts(): array
    {
        return ['booking_date' => 'date'];
    }

    /** A booking belongs to a user. */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** A booking belongs to a seat. */
    public function seat(): BelongsTo
    {
        return $this->belongsTo(Seat::class);
    }

    /** Start time as "HH:MM" - the format an <input type="time"> needs. */
    public function getStartInputAttribute(): string
    {
        return substr($this->start_time, 0, 5);
    }

    /** End time as "HH:MM". */
    public function getEndInputAttribute(): string
    {
        return substr($this->end_time, 0, 5);
    }

    /** Friendly time range such as "09:00 AM - 11:00 AM". */
    public function getTimeRangeAttribute(): string
    {
        return Carbon::parse($this->start_time)->format('h:i A')
            .' - '.Carbon::parse($this->end_time)->format('h:i A');
    }

    public function isCancellable(): bool
    {
        return in_array($this->status, self::BLOCKING_STATUSES, true);
    }

    /**
     * Is there already a pending/confirmed booking for this seat that overlaps
     * the requested time on the same date?
     *
     * Two time ranges overlap when each one starts before the other ends.
     * Back-to-back bookings (10:00-11:00 and 11:00-12:00) are allowed.
     *
     * @param  int|null  $ignoreId  Booking being edited (so it doesn't clash with itself)
     */
    public static function hasConflict(int $seatId, string $date, string $start, string $end, ?int $ignoreId = null): bool
    {
        return static::query()
            ->where('seat_id', $seatId)
            ->whereDate('booking_date', $date)
            ->whereIn('status', self::BLOCKING_STATUSES)
            ->where('start_time', '<', $end)
            ->where('end_time', '>', $start)
            ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
            ->exists();
    }
}
