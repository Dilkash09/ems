<?php
// app/Models/Event.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'organiser_id',
        'title',
        'description',
        'date_time',
        'location',
        'capacity'
    ];

    protected $casts = [
        'date_time' => 'datetime',
    ];

    public function organiser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'organiser_id');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
      public function waitlists(): HasMany
    {
        return $this->hasMany(Waitlist::class)->orderBy('position');
    }

    public function getAvailableSpotsAttribute(): int
    {
        return $this->capacity - $this->bookings()->count();
    }

    public function getIsFullAttribute(): bool
    {
        return $this->available_spots <= 0;
    }

    public function getIsUpcomingAttribute(): bool
    {
        return $this->date_time->isFuture();
    }

    public function isBookedBy(User $user): bool
    {
        return $this->bookings()->where('user_id', $user->id)->exists();
    }
    public function isWaitlistedBy(User $user): bool
    {
        return $this->waitlists()->where('user_id', $user->id)->exists();
    }
    public function getWaitlistCountAttribute(): int
    {
        return $this->waitlists()->count();
    }

    public function getNextWaitlistPosition(): int
    {
        return $this->waitlists()->max('position') + 1;
    }
}