<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_list_search_and_filter_users(): void
    {
        $admin = User::factory()->admin()->create(['name' => 'Primary Admin']);
        $staff = User::factory()->staff()->create(['name' => 'Budi Operasional', 'email' => 'budi.staff@sportiva.test']);
        $customer = User::factory()->customer()->create(['name' => 'Dina Pelanggan', 'email' => 'dina@sportiva.test']);

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee($staff->name)
            ->assertSee($customer->name);

        $this->actingAs($admin)
            ->get(route('admin.users.index', ['search' => 'Budi', 'role' => User::ROLE_STAFF]))
            ->assertOk()
            ->assertSee($staff->name)
            ->assertDontSee($customer->name);
    }

    public function test_admin_can_create_user_with_valid_data(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Nadia Staff',
            'email' => 'nadia@sportiva.test',
            'phone' => '081355556666',
            'role' => User::ROLE_STAFF,
            'password' => 'secret1234',
            'password_confirmation' => 'secret1234',
        ]);

        $response->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('success');

        $created = User::where('email', 'nadia@sportiva.test')->firstOrFail();
        $this->assertSame('Nadia Staff', $created->name);
        $this->assertSame(User::ROLE_STAFF, $created->role);
        $this->assertTrue(Hash::check('secret1234', $created->password));
    }

    public function test_admin_can_update_user_with_and_without_password(): void
    {
        $admin = User::factory()->admin()->create();
        $target = User::factory()->customer()->create([
            'password' => Hash::make('oldpassword1'),
        ]);

        $this->actingAs($admin)
            ->put(route('admin.users.update', $target), [
                'name' => 'Updated Staff Name',
                'email' => 'updated.staff@sportiva.test',
                'phone' => '081200001111',
                'role' => User::ROLE_STAFF,
                'password' => '',
                'password_confirmation' => '',
            ])
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('success');

        $target->refresh();
        $this->assertSame('Updated Staff Name', $target->name);
        $this->assertSame(User::ROLE_STAFF, $target->role);
        $this->assertTrue(Hash::check('oldpassword1', $target->password));

        $this->actingAs($admin)
            ->put(route('admin.users.update', $target), [
                'name' => 'Updated Staff Name',
                'email' => 'updated.staff@sportiva.test',
                'phone' => '081200001111',
                'role' => User::ROLE_STAFF,
                'password' => 'newpassword9',
                'password_confirmation' => 'newpassword9',
            ])
            ->assertRedirect(route('admin.users.index'));

        $this->assertTrue(Hash::check('newpassword9', $target->refresh()->password));
    }

    public function test_admin_cannot_demote_own_role(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->from(route('admin.users.edit', $admin))
            ->put(route('admin.users.update', $admin), [
                'name' => $admin->name,
                'email' => $admin->email,
                'phone' => $admin->phone,
                'role' => User::ROLE_CUSTOMER,
                'password' => '',
                'password_confirmation' => '',
            ])
            ->assertRedirect(route('admin.users.edit', $admin))
            ->assertSessionHasErrors('role');

        $this->assertSame(User::ROLE_ADMIN, $admin->refresh()->role);
    }

    public function test_admin_can_archive_and_restore_other_user_but_not_self(): void
    {
        $admin = User::factory()->admin()->create();
        $target = User::factory()->customer()->create();

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $admin))
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('error');

        $this->assertNotSoftDeleted('users', ['id' => $admin->id]);

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $target))
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('success');

        $this->assertSoftDeleted('users', ['id' => $target->id]);

        $this->actingAs($admin)
            ->get(route('admin.users.index', ['status' => 'archived']))
            ->assertOk()
            ->assertSee($target->email);

        $this->actingAs($admin)
            ->patch(route('admin.users.restore', $target->id))
            ->assertRedirect(route('admin.users.index', ['status' => 'archived']))
            ->assertSessionHas('success');

        $this->assertNotSoftDeleted('users', ['id' => $target->id]);
    }
}
