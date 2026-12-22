<?php

namespace Database\Seeders;

use App\Models\Facility;
use App\Models\FacilitySchedule;
use App\Models\MaintenanceSlot;
use App\Models\User;
use Illuminate\Database\Seeder;

class ScheduleSeeder extends Seeder
{
    public function run(): void
    {
        $facilities = Facility::with('category')->get();

        foreach ($facilities as $facility) {
            $isPilates = $facility->category?->slug === 'pilates';
            $weekdayPeakAdd = $isPilates ? 50000 : 30000;
            $weekendPeakAdd = $isPilates ? 60000 : 40000;

            foreach (range(1, 7) as $day) {
                $isWeekend = $day >= 6;

                FacilitySchedule::updateOrCreate(
                    [
                        'facility_id' => $facility->id,
                        'day_of_week' => $day,
                    ],
                    [
                        'is_open' => true,
                        'open_time' => '07:00:00',
                        'close_time' => $isWeekend ? '23:00:00' : '22:00:00',
                        'peak_start_time' => $isWeekend ? '09:00:00' : '18:00:00',
                        'peak_end_time' => $isWeekend ? '21:00:00' : '22:00:00',
                        'peak_price_per_hour' => (int) $facility->price_per_hour + ($isWeekend ? $weekendPeakAdd : $weekdayPeakAdd),
                    ]
                );
            }
        }

        $creator = User::where('role', User::ROLE_STAFF)->first()
            ?? User::where('role', User::ROLE_ADMIN)->first();

        $firstFutsal = $facilities->firstWhere('slug', 'arena-futsal-pro-a');
        if ($firstFutsal) {
            MaintenanceSlot::firstOrCreate(
                [
                    'facility_id' => $firstFutsal->id,
                    'maintenance_date' => now()->addDay()->toDateString(),
                    'start_time' => '13:00:00',
                    'end_time' => '15:00:00',
                ],
                [
                    'reason' => 'Perawatan rumput sintetis dan pengecekan jaring gawang.',
                    'created_by' => $creator?->id,
                ]
            );
        }

        $firstBadminton = $facilities->firstWhere('slug', 'court-badminton-hall-1');
        if ($firstBadminton) {
            MaintenanceSlot::firstOrCreate(
                [
                    'facility_id' => $firstBadminton->id,
                    'maintenance_date' => now()->addDays(2)->toDateString(),
                    'start_time' => '10:00:00',
                    'end_time' => '12:00:00',
                ],
                [
                    'reason' => 'Pembersihan karpet vinyl dan kalibrasi lampu lapangan.',
                    'created_by' => $creator?->id,
                ]
            );
        }
    }
}
