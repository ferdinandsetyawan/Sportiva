<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FacilitySchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'facility_id',
        'day_of_week',
        'is_open',
        'open_time',
        'close_time',
        'peak_start_time',
        'peak_end_time',
        'peak_price_per_hour',
    ];

    protected function casts(): array
    {
        return [
            'day_of_week' => 'integer',
            'is_open' => 'boolean',
            'peak_price_per_hour' => 'integer',
        ];
    }

    public function facility(): BelongsTo
    {
        return $this->belongsTo(Facility::class);
    }

    public function hasPeakPricing(): bool
    {
        return ! empty($this->peak_start_time)
            && ! empty($this->peak_end_time)
            && $this->peak_price_per_hour !== null;
    }

    public function dayKey(): string
    {
        return Facility::DAY_KEYS[$this->day_of_week] ?? 'monday';
    }

    public function formatTime(?string $time): string
    {
        return $time ? substr($time, 0, 5) : '';
    }
}
