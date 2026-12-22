<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaintenanceSlot extends Model
{
    use HasFactory;

    protected $fillable = [
        'facility_id',
        'maintenance_date',
        'start_time',
        'end_time',
        'reason',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'maintenance_date' => 'date',
        ];
    }

    public function facility(): BelongsTo
    {
        return $this->belongsTo(Facility::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function formatTime(?string $time): string
    {
        return $time ? substr($time, 0, 5) : '';
    }

    public static function hasOverlap(
        int $facilityId,
        string $date,
        string $startTime,
        string $endTime,
        ?int $ignoreId = null
    ): bool {
        $startNorm = Facility::normalizeTime($startTime);
        $endNorm = Facility::normalizeTime($endTime);
        $dateString = Carbon::parse($date)->toDateString();

        $query = self::query()
            ->where('facility_id', $facilityId)
            ->whereDate('maintenance_date', $dateString)
            ->where('start_time', '<', $endNorm)
            ->where('end_time', '>', $startNorm);

        if ($ignoreId !== null) {
            $query->where('id', '!=', $ignoreId);
        }

        return $query->exists();
    }
}
