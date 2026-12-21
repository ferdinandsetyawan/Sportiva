<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class RoleMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login_on_role_protected_routes(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/login');
        $this->get('/admin/users')->assertRedirect('/login');
        $this->get('/staff/dashboard')->assertRedirect('/login');
        $this->get('/customer/dashboard')->assertRedirect('/login');
    }

    public function test_role_isolation_between_admin_staff_and_customer(): void
    {
        $admin = User::factory()->admin()->create();
        $staff = User::factory()->staff()->create();
        $customer = User::factory()->customer()->create();

        $this->actingAs($admin)->get('/admin/dashboard')->assertOk();
        $this->actingAs($admin)->get('/staff/dashboard')->assertForbidden();
        $this->actingAs($admin)->get('/customer/dashboard')->assertForbidden();

        $this->actingAs($staff)->get('/staff/dashboard')->assertOk();
        $this->actingAs($staff)->get('/admin/dashboard')->assertForbidden();
        $this->actingAs($staff)->get('/admin/users')->assertForbidden();
        $this->actingAs($staff)->get('/customer/dashboard')->assertForbidden();

        $this->actingAs($customer)->get('/customer/dashboard')->assertOk();
        $this->actingAs($customer)->get('/admin/dashboard')->assertForbidden();
        $this->actingAs($customer)->get('/admin/users')->assertForbidden();
        $this->actingAs($customer)->get('/staff/dashboard')->assertForbidden();
    }

    public function test_middleware_accepts_multiple_roles_for_shared_routes(): void
    {
        Route::middleware(['web', 'auth', 'role:admin,staff'])->get('/_test/shared-schedule', function () {
            return response('ok');
        });

        $admin = User::factory()->admin()->create();
        $staff = User::factory()->staff()->create();
        $customer = User::factory()->customer()->create();

        $this->actingAs($admin)->get('/_test/shared-schedule')->assertOk();
        $this->actingAs($staff)->get('/_test/shared-schedule')->assertOk();
        $this->actingAs($customer)->get('/_test/shared-schedule')->assertForbidden();
    }

    public function test_dashboard_entry_redirects_to_role_specific_dashboard(): void
    {
        $admin = User::factory()->admin()->create();
        $staff = User::factory()->staff()->create();
        $customer = User::factory()->customer()->create();

        $this->actingAs($admin)->get('/dashboard')->assertRedirect(route('admin.dashboard'));
        $this->actingAs($staff)->get('/dashboard')->assertRedirect(route('staff.dashboard'));
        $this->actingAs($customer)->get('/dashboard')->assertRedirect(route('customer.dashboard'));
    }
}
