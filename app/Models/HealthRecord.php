<?php
// app/Models/HealthRecord.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class HealthRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'flock_id',
        'record_date',
        'mortality_count',
        'feed_consumption',
        'average_weight',
        'temperature',
        'humidity',
        'notes'
    ];

    protected $casts = [
        'record_date' => 'date',
        'mortality_count' => 'integer',
        'feed_consumption' => 'decimal:2',
        'average_weight' => 'decimal:2',
        'temperature' => 'decimal:2',
        'humidity' => 'decimal:2',
    ];

    /**
     * Get the flock that owns the health record.
     */
    public function flock(): BelongsTo
    {
        return $this->belongsTo(Flock::class);
    }

    /**
     * Scope a query to only include records for a specific flock.
     */
    public function scopeForFlock($query, $flockId)
    {
        return $query->where('flock_id', $flockId);
    }

    /**
     * Scope a query to only include records within a date range.
     */
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('record_date', [$startDate, $endDate]);
    }

    /**
     * Calculate feed conversion ratio for this record.
     */
    public function getFeedConversionRatioAttribute(): ?float
    {
        if (!$this->average_weight || !$this->feed_consumption) {
            return null;
        }
        
        return $this->feed_consumption / $this->average_weight;
    }
}