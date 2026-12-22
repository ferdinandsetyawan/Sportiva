<?php

namespace Tests\Feature\Customer;

use App\Models\Category;
use App\Models\Facility;
use App\Models\FacilitySchedule;
use App\Models\MaintenanceSlot;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FacilityBrowseTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_filter_facilities_by_all_criteria(): void
    {
        $customer = User::factory()->customer()->create();
        $futsal = Category::create(['name' => 'Futsal', 'slug' => 'futsal', 'is_active' => true]);
        $pilates = Category::create(['name' => 'Pilates', 'slug' => 'pilates', 'is_active' => true]);

        $f1 = Facility::create([
            'category_id' => $futsal->id,
            'name' => 'Arena Kemang',
            'slug' => 'arena-kemang',
            'location' => 'Jakarta Selatan',
            'price_per_hour' => 150000,
            'is_active' => true,
        ]);

        FacilitySchedule::create([
            'facility_id' => $f1->id,
            'day_of_week' => 1,
            'is_open' => true,
            'open_time' => '08:00:00',
            'close_time' => '22:00:00',
            'peak_start_time' => '18:00:00',
            'peak_end_time' => '21:00:00',
            'peak_price_per_hour' => 200000,
        ]);

        $f2 = Facility::create([
            'category_id' => $pilates->id,
            'name' => 'Studio Senopati',
            'slug' => 'studio-senopati',
            'location' => 'Bandung',
            'price_per_hour' => 300000,
            'is_active' => true,
        ]);

        FacilitySchedule::create([
            'facility_id' => $f2->id,
            'day_of_week' => 1,
            'is_open' => true,
            'open_time' => '09:00:00',
            'close_time' => '17:00:00',
        ]);

        $response = $this->actingAs($customer)
            ->get(route('customer.facilities.index', [
                'category_id' => $futsal->id,
                'location' => 'Jakarta Selatan',
                'min_price' => 100000,
                'max_price' => 200000,
                'day_of_week' => 1,
                'operating_hour' => '19:00',
            ]))
            ->assertOk()
            ->assertSee('Arena Kemang');

        $filteredNames = $response->viewData('facilities')->pluck('name')->all();
        $this->assertContains('Arena Kemang', $filteredNames);
        $this->assertNotContains('Studio Senopati', $filteredNames);
    }

    public function test_facility_detail_shows_slots_peak_pricing_and_maintenance_helpers(): void
    {
        $customer = User::factory()->customer()->create();
        $category = Category::create(['name' => 'Futsal', 'slug' => 'futsal', 'is_active' => true]);

        $facility = Facility::create([
            'category_id' => $category->id,
            'name' => 'Arena Test Slot',
            'slug' => 'arena-test-slot',
            'location' => 'Jakarta Selatan',
            'price_per_hour' => 100000,
            'is_active' => true,
        ]);

        // Pick next Monday so day_of_week = 1
        $nextMonday = Carbon::now()->next(Carbon::MONDAY)->toDateString();

        FacilitySchedule::create([
            'facility_id' => $facility->id,
            'day_of_week' => 1,
            'is_open' => true,
            'open_time' => '16:00:00',
            'close_time' => '20:00:00',
            'peak_start_time' => '18:00:00',
            'peak_end_time' => '20:00:00',
            'peak_price_per_hour' => 150000,
        ]);

        MaintenanceSlot::create([
            'facility_id' => $facility->id,
            'maintenance_date' => $nextMonday,
            'start_time' => '17:00:00',
            'end_time' => '18:00:00',
            'reason' => 'Perbaikan lampu',
        ]);

        // Verify Orang 3 helper contract directly
        $this->assertTrue($facility->isSlotBlockedByMaintenance($nextMonday, '17:00', '18:00'));
        $this->assertFalse($facility->isSlotBlockedByMaintenance($nextMonday, '18:00', '19:00'));
        // 16:00-17:00 (100k) + 17:00-18:00 (100k) + 18:00-19:00 (150k peak) = 350k
        $this->assertSame(350000, $facility->calculateSlotPrice($nextMonday, '16:00', '19:00'));

        // Verify page renders slot statuses
        $this->actingAs($customer)
            ->get(route('customer.facilities.show', ['facility' => $facility, 'date' => $nextMonday]))
            ->assertOk()
            ->assertSee('16:00 - 17:00')
            ->assertSee('17:00 - 18:00')
            ->assertSee('Perbaikan lampu')
            ->assertSee('150.000');
    }

    public function test_role_restrictions_and_localization_on_customer_catalog(): void
    {
        $admin = User::factory()->admin()->create();
        $staff = User::factory()->staff()->create();
        $customer = User::factory()->customer()->create();

        $this->actingAs($admin)->get(route('customer.facilities.index'))->assertForbidden();
        $this->actingAs($staff)->get(route('customer.facilities.index'))->assertForbidden();

        // Indonesian default
        $this->actingAs($customer)
            ->withSession(['locale' => 'id'])
            ->get(route('customer.facilities.index'))
            ->assertOk()
            ->assertSee('Cari Lapangan & Studio');

        // English locale
        $this->actingAs($customer)
            ->withSession(['locale' => 'en'])
            ->get(route('customer.facilities.index'))
            ->assertOk()
            ->assertSee('Browse Facilities & Studios');
    }

    public function test_past_dates_and_elapsed_slots_today_are_not_available(): void
    {
        $customer = User::factory()->customer()->create();
        $category = Category::create(['name' => 'Futsal', 'slug' => 'futsal', 'is_active' => true]);

        $facility = Facility::create([
            'category_id' => $category->id,
            'name' => 'Arena Malam',
            'slug' => 'arena-malam',
            'location' => 'Jakarta Selatan',
            'price_per_hour' => 120000,
            'is_active' => true,
        ]);

        // Tuesday = 2 (2026-12-22)
        FacilitySchedule::create([
            'facility_id' => $facility->id,
            'day_of_week' => 2,
            'is_open' => true,
            'open_time' => '07:00:00',
            'close_time' => '23:00:00',
        ]);

        try {
            Carbon::setTestNow(Carbon::create(2026, 12, 22, 21, 36, 0, 'Asia/Jakarta'));

            // 1. Requesting yesterday redirects to today with a warning toast
            $this->actingAs($customer)
                ->withSession(['locale' => 'id'])
                ->get(route('customer.facilities.show', ['facility' => $facility, 'date' => '2026-12-21']))
                ->assertRedirect(route('customer.facilities.show', $facility))
                ->assertSessionHas('warning');

            // 2. Model helper and slot statuses at 21:36 WIB
            $this->assertTrue($facility->isSlotInPast('2026-12-22', '21:00'));
            $this->assertFalse($facility->isSlotInPast('2026-12-22', '22:00'));

            $slots = $facility->getSlotsForDate('2026-12-22');
            $this->assertSame('past', $slots->firstWhere('start_time', '07:00')['status']);
            $this->assertSame('past', $slots->firstWhere('start_time', '21:00')['status']);
            $this->assertSame('available', $slots->firstWhere('start_time', '22:00')['status']);

            // 3. Past date returns empty collection
            $this->assertCount(0, $facility->getSlotsForDate('2026-12-21'));

            // 4. Detail view hides elapsed slots and enforces min="2026-12-22"
            $this->actingAs($customer)
                ->withSession(['locale' => 'id'])
                ->get(route('customer.facilities.show', ['facility' => $facility, 'date' => '2026-12-22']))
                ->assertOk()
                ->assertSee('min="2026-12-22"', false)
                ->assertSee('22:00 - 23:00')
                ->assertDontSee('20:00 - 21:00')
                ->assertDontSee('21:00 - 22:00');

            // 5. After last slot start (22:30 WIB), show all-slots-passed notice & tomorrow shortcut
            Carbon::setTestNow(Carbon::create(2026, 12, 22, 22, 30, 0, 'Asia/Jakarta'));

            $this->actingAs($customer)
                ->withSession(['locale' => 'id'])
                ->get(route('customer.facilities.show', ['facility' => $facility, 'date' => '2026-12-22']))
                ->assertOk()
                ->assertSee('Semua slot untuk hari ini sudah lewat.')
                ->assertSee('Cek jadwal besok')
                ->assertSee('date=2026-12-23', false);
        } finally {
            Carbon::setTestNow();
        }
    }
}
