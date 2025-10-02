<?php
// app/Models/User.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;


class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'user_type',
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

    public function isOrganiser(): bool
    {
        return $this->user_type === 'organiser';
    }

    public function isAttendee(): bool
    {
        return $this->user_type === 'attendee';
    }

    public function organisedEvents(): HasMany
    {
        return $this->hasMany(Event::class, 'organiser_id');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
     public function waitlists(): HasMany
    {
        return $this->hasMany(Waitlist::class);
    }

    public function bookedEvents(): BelongsToMany
    {
        return $this->belongsToMany(Event::class, 'bookings')
                    ->withTimestamps();
    }

     public function waitlistedEvents(): BelongsToMany
    {
        return $this->belongsToMany(Event::class, 'waitlists')
                    ->withPivot('position', 'joined_at')
                    ->withTimestamps();
    }
}