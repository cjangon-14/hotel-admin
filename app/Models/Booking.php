<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'room_id',
        'guest_id',
        'check_in_date',
        'check_out_date',
        'status',
        'total_guests',
        'total_price',
        'notes'
    ];

    protected $casts = [
        'check_in_date' => 'date',
        'check_out_date' => 'date',
        'total_guests' => 'integer',
        'total_price' => 'decimal:2'
    ];

    // Relationships
    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function guest(): BelongsTo
    {
        return $this->belongsTo(Guest::class);
    }

    // Accessors
    public function getDurationAttribute(): int
    {
        return $this->check_in_date->diffInDays($this->check_out_date);
    }

    public function getIsActiveAttribute(): bool
    {
        return in_array($this->status, ['confirmed', 'checked_in']);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->whereIn('status', ['confirmed', 'checked_in']);
    }

    public function scopeUpcoming($query)
    {
        return $query->where('check_in_date', '>', now())
            ->where('status', 'confirmed');
    }

    public function scopeCurrent($query)
    {
        return $query->where('check_in_date', '<=', now())
            ->where('check_out_date', '>=', now())
            ->where('status', 'checked_in');
    }

    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->where(function ($q) use ($startDate, $endDate) {
            $q->whereBetween('check_in_date', [$startDate, $endDate])
                ->orWhereBetween('check_out_date', [$startDate, $endDate])
                ->orWhere(function ($subQ) use ($startDate, $endDate) {
                    $subQ->where('check_in_date', '<=', $startDate)
                        ->where('check_out_date', '>=', $endDate);
                });
        });
    }
}
