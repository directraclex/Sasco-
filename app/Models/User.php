<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'phone', 'role',
        'verification_status', 'is_active', 'city',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function isAdmin(): bool { return $this->role === 'admin'; }
    public function isDriver(): bool { return $this->role === 'driver'; }
    public function isRider(): bool { return $this->role === 'rider'; }
    public function isVerified(): bool { return $this->verification_status === 'verified'; }

    public function driverProfile() { return $this->hasOne(DriverProfile::class); }
    public function tripsAsDriver() { return $this->hasMany(Trip::class, 'driver_id'); }
    public function bookings() { return $this->hasMany(Booking::class, 'rider_id'); }
    public function payments() { return $this->hasMany(Payment::class); }
    public function earnings() { return $this->hasMany(Earning::class, 'driver_id'); }
    public function verifications() { return $this->hasMany(Verification::class); }
    public function rideRequests() { return $this->hasMany(RideRequest::class, 'rider_id'); }
    public function supportTickets() { return $this->hasMany(SupportTicket::class); }
    public function reviewsReceived() { return $this->hasMany(Review::class, 'driver_id'); }

    public function homeRoute(): string
    {
        return match ($this->role) {
            'admin' => 'admin.dashboard',
            'driver' => 'driver.dashboard',
            default => 'rider.dashboard',
        };
    }
}
