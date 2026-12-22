<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use App\Models\Facility;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FacilityManagementTest extends TestCase
{
    use RefreshDatabase;

    private function fakePng(string $name = 'court.png'): UploadedFile
    {
        // Minimal valid 1x1 PNG so tests pass even without PHP GD installed.
        $png = base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII='
        );

        return UploadedFile::fake()->createWithContent($name, $png);
    }

    public function test_admin_can_create_update_replace_and_remove_facility_photo(): void
    {
        Storage::fake('public');

        $admin = User::factory()->admin()->create();
        $category = Category::create(['name' => 'Futsal', 'slug' => 'futsal', 'is_active' => true]);

        // Create with photo
        $this->actingAs($admin)
            ->post(route('admin.facilities.store'), [
                'category_id' => $category->id,
                'name' => 'Arena Futsal Test',
                'location' => 'Jakarta Selatan',
                'address' => 'Jl. Test No. 1',
                'price_per_hour' => 180000,
                'capacity' => 10,
                'photo' => $this->fakePng('first.png'),
                'description' => 'Lapangan uji.',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.facilities.index'))
            ->assertSessionHas('success');

        $facility = Facility::where('name', 'Arena Futsal Test')->firstOrFail();
        $this->assertNotNull($facility->photo_path);
        Storage::disk('public')->assertExists($facility->photo_path);

        $firstPhoto = $facility->photo_path;

        // Show page renders
        $this->actingAs($admin)
            ->get(route('admin.facilities.show', $facility))
            ->assertOk()
            ->assertSee('Arena Futsal Test');

        // Replace photo
        $this->actingAs($admin)
            ->put(route('admin.facilities.update', $facility), [
                'category_id' => $category->id,
                'name' => 'Arena Futsal Test Updated',
                'location' => 'Jakarta Barat',
                'price_per_hour' => 200000,
                'photo' => $this->fakePng('second.png'),
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.facilities.index'))
            ->assertSessionHas('success');

        $facility->refresh();
        $this->assertNotSame($firstPhoto, $facility->photo_path);
        Storage::disk('public')->assertMissing($firstPhoto);
        Storage::disk('public')->assertExists($facility->photo_path);

        $secondPhoto = $facility->photo_path;

        // Remove photo
        $this->actingAs($admin)
            ->put(route('admin.facilities.update', $facility), [
                'category_id' => $category->id,
                'name' => 'Arena Futsal Test Updated',
                'location' => 'Jakarta Barat',
                'price_per_hour' => 200000,
                'remove_photo' => '1',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.facilities.index'))
            ->assertSessionHas('success');

        $facility->refresh();
        $this->assertNull($facility->photo_path);
        Storage::disk('public')->assertMissing($secondPhoto);
    }

    public function test_admin_can_filter_archive_and_restore_facility(): void
    {
        $admin = User::factory()->admin()->create();
        $futsal = Category::create(['name' => 'Futsal', 'slug' => 'futsal', 'is_active' => true]);
        $badminton = Category::create(['name' => 'Badminton', 'slug' => 'badminton', 'is_active' => true]);

        $f1 = Facility::create([
            'category_id' => $futsal->id,
            'name' => 'Futsal South',
            'slug' => 'futsal-south',
            'location' => 'Jakarta Selatan',
            'price_per_hour' => 150000,
            'is_active' => true,
        ]);

        Facility::create([
            'category_id' => $badminton->id,
            'name' => 'Badminton West',
            'slug' => 'badminton-west',
            'location' => 'Jakarta Barat',
            'price_per_hour' => 80000,
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)
            ->get(route('admin.facilities.index', ['category_id' => $futsal->id, 'location' => 'Jakarta Selatan']))
            ->assertOk()
            ->assertSee('Futsal South');

        $filteredNames = $response->viewData('facilities')->pluck('name')->all();
        $this->assertContains('Futsal South', $filteredNames);
        $this->assertNotContains('Badminton West', $filteredNames);

        // Active facility cannot be archived
        $this->actingAs($admin)
            ->delete(route('admin.facilities.destroy', $f1))
            ->assertRedirect(route('admin.facilities.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('facilities', ['id' => $f1->id, 'deleted_at' => null]);

        // Inactive facility can be archived and restored
        $f1->update(['is_active' => false]);

        $this->actingAs($admin)
            ->delete(route('admin.facilities.destroy', $f1))
            ->assertRedirect(route('admin.facilities.index'))
            ->assertSessionHas('success');

        $this->assertSoftDeleted('facilities', ['id' => $f1->id]);

        $this->actingAs($admin)
            ->patch(route('admin.facilities.restore', $f1->id))
            ->assertRedirect(route('admin.facilities.index', ['status' => 'archived']))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('facilities', ['id' => $f1->id, 'deleted_at' => null]);
    }

    public function test_staff_and_customer_cannot_access_admin_facilities(): void
    {
        $staff = User::factory()->staff()->create();
        $customer = User::factory()->customer()->create();

        $this->actingAs($staff)->get(route('admin.facilities.index'))->assertForbidden();
        $this->actingAs($customer)->get(route('admin.facilities.index'))->assertForbidden();
    }
}
