<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use App\Models\Facility;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_crud_archive_and_restore_category(): void
    {
        $admin = User::factory()->admin()->create();

        // Create
        $response = $this->actingAs($admin)->post(route('admin.categories.store'), [
            'name' => 'Padel',
            'description' => 'Lapangan padel indoor.',
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('success');

        $category = Category::where('slug', 'padel')->firstOrFail();
        $this->assertTrue($category->is_active);

        // Read & search
        $this->actingAs($admin)
            ->get(route('admin.categories.index', ['search' => 'Padel']))
            ->assertOk()
            ->assertSee('Padel');

        // Update
        $this->actingAs($admin)
            ->put(route('admin.categories.update', $category), [
                'name' => 'Padel Tennis',
                'description' => 'Lapangan padel modern.',
                'is_active' => '0',
            ])
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('success');

        $category->refresh();
        $this->assertSame('Padel Tennis', $category->name);
        $this->assertFalse($category->is_active);

        // Active category cannot be archived
        $activeCat = Category::create(['name' => 'Volleyball', 'slug' => 'volleyball', 'is_active' => true]);
        $this->actingAs($admin)
            ->delete(route('admin.categories.destroy', $activeCat))
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('categories', ['id' => $activeCat->id, 'deleted_at' => null]);

        // Inactive category without facilities can be archived (SoftDelete)
        $this->actingAs($admin)
            ->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('success');

        $this->assertSoftDeleted('categories', ['id' => $category->id]);

        // Restore
        $this->actingAs($admin)
            ->patch(route('admin.categories.restore', $category->id))
            ->assertRedirect(route('admin.categories.index', ['status' => 'archived']))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('categories', ['id' => $category->id, 'deleted_at' => null]);
    }

    public function test_admin_cannot_archive_category_with_active_facilities(): void
    {
        $admin = User::factory()->admin()->create();
        $category = Category::create(['name' => 'Futsal', 'slug' => 'futsal', 'is_active' => false]);

        Facility::create([
            'category_id' => $category->id,
            'name' => 'Futsal A',
            'slug' => 'futsal-a',
            'location' => 'Jakarta Selatan',
            'price_per_hour' => 150000,
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('categories', ['id' => $category->id, 'deleted_at' => null]);
    }

    public function test_category_validation_and_role_restrictions(): void
    {
        $admin = User::factory()->admin()->create();
        $staff = User::factory()->staff()->create();
        $customer = User::factory()->customer()->create();

        // Validation error
        $this->actingAs($admin)
            ->post(route('admin.categories.store'), ['name' => ''])
            ->assertSessionHasErrors('name');

        // Role isolation
        $this->actingAs($staff)->get(route('admin.categories.index'))->assertForbidden();
        $this->actingAs($customer)->get(route('admin.categories.index'))->assertForbidden();
    }
}
