<?php
// app/Models/Flock.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Flock extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'type',
        'initial_count',
        'current_count',
        'arrival_date',
        'age_days',
        'source',
        'status',
        'notes'
    ];

    protected $casts = [
        'arrival_date' => 'date',
    ];

    // Relationships
 public function healthRecords(): HasMany
{
    return $this->hasMany(HealthRecord::class)->orderBy('record_date', 'DESC');
}

    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeType($query, $type)
    {
        return $query->where('type', $type);
    }

    // Calculate mortality rate
    public function getMortalityRateAttribute(): float
    {
        if ($this->initial_count === 0) {
            return 0;
        }
        
        return (($this->initial_count - $this->current_count) / $this->initial_count) * 100;
    }

    // Calculate average daily weight gain
    public function getAverageDailyGainAttribute(): float
    {
        // Implementation would depend on weight tracking data
        return 0.0;
    }
}