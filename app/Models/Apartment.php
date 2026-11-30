<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Apartment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name', 'description', 'price', 'type', 'status',
        'floor', 'area_sqm', 'address', 'facilities',
    ];

    protected $casts = [
        'facilities' => 'array',
        'price' => 'decimal:0',
    ];

    public function images(): HasMany
    {
        return $this->hasMany(ApartmentImage::class);
    }

    public function primaryImage(): HasOne
    {
        return $this->hasOne(ApartmentImage::class)->where('is_primary', true);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function isAvailable(): bool
    {
        return $this->status === 'available';
    }

    public function isObservation(): bool
    {
        return $this->status === 'observation';
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'available' => 'Tersedia',
            'rented' => 'Disewa',
            'maintenance' => 'Pemeliharaan',
            'observation' => 'Observasi',
            default => $this->status,
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'available' => 'green',
            'rented' => 'red',
            'maintenance' => 'yellow',
            'observation' => 'purple',
            default => 'gray',
        };
    }
}
