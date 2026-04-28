<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Guest extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'date_of_birth',
        'id_number',
        'notes'
    ];

    protected $casts = [
        'date_of_birth' => 'date'
    ];

    protected $appends = [
        'name',
    ];

    // Relationships
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    // Accessors
    public function getNameAttribute(): string
    {
        return trim($this->first_name . ' ' . $this->last_name);
    }

    public function getFullNameAttribute(): string
    {
        return $this->name;
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->whereHas('bookings', function ($q) {
            $q->where('status', '!=', 'cancelled')
                ->where('check_out_date', '>=', now());
        });
    }
}
