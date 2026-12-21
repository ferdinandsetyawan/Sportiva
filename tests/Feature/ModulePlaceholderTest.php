<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModulePlaceholderTest extends TestCase
{
    use RefreshDatabase;

    public function test_upcoming_modules_enforce_role_permissions(): void
    {
        $admin = User::factory()->admin()->create();
        $staff = User::factory()->staff()->create();
        $customer = User::factory()->customer()->create();

        $this->actingAs($admin)->get(route('modules.show', ['module' => 'facilities']))->assertOk();
        $this->actingAs($admin)->get(route('modules.show', ['module' => 'check-in']))->assertForbidden();

        $this->actingAs($staff)->get(route('modules.show', ['module' => 'schedules']))->assertOk();
        $this->actingAs($staff)->get(route('modules.show', ['module' => 'check-in']))->assertOk();
        $this->actingAs($staff)->get(route('modules.show', ['module' => 'facilities']))->assertForbidden();

        $this->actingAs($customer)->get(route('modules.show', ['module' => 'bookings']))->assertOk();
        $this->actingAs($customer)->get(route('modules.show', ['module' => 'schedules']))->assertForbidden();

        $this->actingAs($admin)->get(route('modules.show', ['module' => 'unknown-module']))->assertNotFound();
    }
}
