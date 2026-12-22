<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Facility;
use App\Models\FacilitySchedule;
use App\Models\MaintenanceSlot;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ScheduleAndMaintenanceTest extends TestCase
{
    use RefreshDatabase;

    private function makeFacility(): Facility
    {
        $category = Category::create(['name' => 'Futsal', 'slug' => 'futsal', 'is_active' => true]);

        return Facility::create([
            'category_id' => $category->id,
            'name' => 'Arena Utama',
            'slug' => 'arena-utama',
            'location' => 'Jakarta Selatan',
            'price_per_hour' => 150000,
            'is_active' => true,
        ]);
    }

    public function test_admin_and_staff_can_crud_operating_schedule_with_peak_validation(): void
    {
        $admin = User::factory()->admin()->create();
        $staff = User::factory()->staff()->create();
        $customer = User::factory()->customer()->create();
        $facility = $this->makeFacility();

        // Customer blocked
        $this->actingAs($customer)->get(route('schedules.index'))->assertForbidden();

        // Staff creates schedule
        $this->actingAs($staff)
            ->post(route('schedules.store'), [
                'facility_id' => $facility->id,
                'day_of_week' => 1,
                'is_open' => '1',
                'open_time' => '08:00',
                'close_time' => '22:00',
                'peak_start_time' => '18:00',
                'peak_end_time' => '21:00',
                'peak_price_per_hour' => 200000,
            ])
            ->assertRedirect(route('schedules.index'))
            ->assertSessionHas('success');

        $schedule = FacilitySchedule::where('facility_id', $facility->id)->where('day_of_week', 1)->firstOrFail();

        // Duplicate facility + day rejected
        $this->actingAs($admin)
            ->post(route('schedules.store'), [
                'facility_id' => $facility->id,
                'day_of_week' => 1,
                'is_open' => '1',
                'open_time' => '08:00',
                'close_time' => '22:00',
            ])
            ->assertSessionHasErrors('day_of_week');

        // Peak outside operating hours rejected
        $this->actingAs($admin)
            ->post(route('schedules.store'), [
                'facility_id' => $facility->id,
                'day_of_week' => 2,
                'is_open' => '1',
                'open_time' => '09:00',
                'close_time' => '20:00',
                'peak_start_time' => '18:00',
                'peak_end_time' => '22:00',
                'peak_price_per_hour' => 200000,
            ])
            ->assertSessionHasErrors('peak_start_time');

        // Admin updates schedule
        $this->actingAs($admin)
            ->put(route('schedules.update', $schedule), [
                'facility_id' => $facility->id,
                'day_of_week' => 1,
                'is_open' => '1',
                'open_time' => '07:00',
                'close_time' => '23:00',
                'peak_start_time' => '',
                'peak_end_time' => '',
                'peak_price_per_hour' => '',
            ])
            ->assertRedirect(route('schedules.index'))
            ->assertSessionHas('success');

        $schedule->refresh();
        $this->assertSame('07:00:00', $schedule->open_time);
        $this->assertNull($schedule->peak_price_per_hour);

        // Staff deletes schedule
        $this->actingAs($staff)
            ->delete(route('schedules.destroy', $schedule))
            ->assertRedirect(route('schedules.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('facility_schedules', ['id' => $schedule->id]);
    }

    public function test_admin_and_staff_can_crud_maintenance_slots_and_prevent_overlap(): void
    {
        $staff = User::factory()->staff()->create();
        $customer = User::factory()->customer()->create();
        $facility = $this->makeFacility();
        $date = now()->addDays(3)->toDateString();

        // Customer blocked
        $this->actingAs($customer)->get(route('maintenance-slots.index'))->assertForbidden();

        // Create maintenance slot
        $this->actingAs($staff)
            ->post(route('maintenance-slots.store'), [
                'facility_id' => $facility->id,
                'maintenance_date' => $date,
                'start_time' => '10:00',
                'end_time' => '12:00',
                'reason' => 'Perbaikan lantai',
            ])
            ->assertRedirect(route('maintenance-slots.index'))
            ->assertSessionHas('success');

        $slot = MaintenanceSlot::firstOrFail();
        $this->assertSame($staff->id, $slot->created_by);

        // Overlapping slot rejected
        $this->actingAs($staff)
            ->post(route('maintenance-slots.store'), [
                'facility_id' => $facility->id,
                'maintenance_date' => $date,
                'start_time' => '11:00',
                'end_time' => '13:00',
                'reason' => 'Bentrok',
            ])
            ->assertSessionHasErrors('start_time');

        // Updating self without conflict succeeds
        $this->actingAs($staff)
            ->put(route('maintenance-slots.update', $slot), [
                'facility_id' => $facility->id,
                'maintenance_date' => $date,
                'start_time' => '10:00',
                'end_time' => '13:00',
                'reason' => 'Perbaikan lantai dan jaring',
            ])
            ->assertRedirect(route('maintenance-slots.index'))
            ->assertSessionHas('success');

        // Delete
        $this->actingAs($staff)
            ->delete(route('maintenance-slots.destroy', $slot))
            ->assertRedirect(route('maintenance-slots.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('maintenance_slots', ['id' => $slot->id]);
    }
}
