<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Collection;

class Facility extends Model
{
    use HasFactory, SoftDeletes;

    public const DAY_KEYS = [
        1 => 'monday',
        2 => 'tuesday',
        3 => 'wednesday',
        4 => 'thursday',
        5 => 'friday',
        6 => 'saturday',
        7 => 'sunday',
    ];

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'location',
        'address',
        'price_per_hour',
        'capacity',
        'photo_path',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price_per_hour' => 'integer',
            'capacity' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(FacilitySchedule::class)->orderBy('day_of_week');
    }

    public function maintenanceSlots(): HasMany
    {
        return $this->hasMany(MaintenanceSlot::class)
            ->orderBy('maintenance_date')
            ->orderBy('start_time');
    }

    public function photoUrl(): ?string
    {
        if (! $this->photo_path) {
            return null;
        }

        if (str_starts_with($this->photo_path, 'images/')) {
            return asset($this->photo_path);
        }

        return asset('storage/'.$this->photo_path);
    }

    public function getScheduleForDay(int $dayOfWeek): ?FacilitySchedule
    {
        if ($this->relationLoaded('schedules')) {
            return $this->schedules->firstWhere('day_of_week', $dayOfWeek);
        }

        return $this->schedules()->where('day_of_week', $dayOfWeek)->first();
    }

    /**
     * Build a Laravel Collection of 1-hour slots for the given date with peak pricing and maintenance status.
     * Ready to be reused directly by Orang 3's booking module.
     */
    public function getSlotsForDate(string $date): Collection
    {
        $now = Carbon::now();
        $parsedDate = Carbon::parse($date)->startOfDay();

        if ($parsedDate->lt($now->copy()->startOfDay())) {
            return collect();
        }

        $dayOfWeek = $parsedDate->dayOfWeekIso;
        $schedule = $this->getScheduleForDay($dayOfWeek);

        if (! $schedule || ! $schedule->is_open) {
            return collect();
        }

        $maintenanceSlots = $this->maintenanceSlots()
            ->whereDate('maintenance_date', $parsedDate->toDateString())
            ->orderBy('start_time')
            ->get();

        $openTime = substr((string) $schedule->open_time, 0, 5);
        $closeTime = substr((string) $schedule->close_time, 0, 5);
        $peakStart = $schedule->peak_start_time ? substr((string) $schedule->peak_start_time, 0, 5).':00' : null;
        $peakEnd = $schedule->peak_end_time ? substr((string) $schedule->peak_end_time, 0, 5).':00' : null;

        $cursor = Carbon::createFromFormat('Y-m-d H:i', $parsedDate->toDateString().' '.$openTime);
        $closeAt = Carbon::createFromFormat('Y-m-d H:i', $parsedDate->toDateString().' '.$closeTime);

        $slots = [];

        while ($cursor->copy()->addHour()->lessThanOrEqualTo($closeAt)) {
            $slotEnd = $cursor->copy()->addHour();
            $startShort = $cursor->format('H:i');
            $endShort = $slotEnd->format('H:i');
            $startNorm = $startShort.':00';
            $endNorm = $endShort.':00';
            $isPast = $cursor->lessThanOrEqualTo($now);

            $isPeak = $schedule->hasPeakPricing()
                && $peakStart !== null
                && $peakEnd !== null
                && $startNorm >= $peakStart
                && $startNorm < $peakEnd;

            $price = $isPeak ? (int) $schedule->peak_price_per_hour : (int) $this->price_per_hour;

            $blocked = $maintenanceSlots->first(function (MaintenanceSlot $slot) use ($startNorm, $endNorm): bool {
                $mStart = self::normalizeTime((string) $slot->start_time);
                $mEnd = self::normalizeTime((string) $slot->end_time);

                return $startNorm < $mEnd && $endNorm > $mStart;
            });

            $status = $isPast ? 'past' : ($blocked ? 'maintenance' : 'available');

            $slots[] = [
                'start_time' => $startShort,
                'end_time' => $endShort,
                'label' => $startShort.' - '.$endShort,
                'price' => $price,
                'is_peak' => $isPeak,
                'status' => $status,
                'maintenance_reason' => $blocked?->reason,
            ];

            $cursor = $slotEnd;
        }

        return collect($slots);
    }

    public function isSlotInPast(string $date, string $startTime): bool
    {
        $dateString = Carbon::parse($date)->toDateString();
        $startShort = substr(self::normalizeTime($startTime), 0, 5);
        $slotStart = Carbon::createFromFormat('Y-m-d H:i', $dateString.' '.$startShort);

        return $slotStart->lessThanOrEqualTo(Carbon::now());
    }

    public function isSlotBlockedByMaintenance(string $date, string $startTime, string $endTime): bool
    {
        $startNorm = self::normalizeTime($startTime);
        $endNorm = self::normalizeTime($endTime);
        $dateString = Carbon::parse($date)->toDateString();

        return $this->maintenanceSlots()
            ->whereDate('maintenance_date', $dateString)
            ->where('start_time', '<', $endNorm)
            ->where('end_time', '>', $startNorm)
            ->exists();
    }

    public function calculateSlotPrice(string $date, string $startTime, string $endTime): int
    {
        $startShort = substr(self::normalizeTime($startTime), 0, 5);
        $endShort = substr(self::normalizeTime($endTime), 0, 5);

        return (int) $this->getSlotsForDate($date)
            ->filter(function (array $slot) use ($startShort, $endShort): bool {
                return $slot['start_time'] >= $startShort && $slot['start_time'] < $endShort;
            })
            ->sum('price');
    }

    public static function normalizeTime(string $time): string
    {
        return substr(trim($time), 0, 5).':00';
    }
}
