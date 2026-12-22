<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreFacilityRequest;
use App\Http\Requests\Admin\UpdateFacilityRequest;
use App\Models\Category;
use App\Models\Facility;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $categoryId = $request->integer('category_id') ?: null;
        $location = trim((string) $request->query('location', ''));
        $status = $request->query('status') === 'archived' ? 'archived' : 'active';

        $query = $status === 'archived'
            ? Facility::onlyTrashed()
            : Facility::query();

        if ($search !== '') {
            $query->where(function ($builder) use ($search): void {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%");
            });
        }

        if ($categoryId !== null) {
            $query->where('category_id', $categoryId);
        }

        if ($location !== '') {
            $query->where('location', $location);
        }

        $facilities = $query
            ->with('category')
            ->withCount('schedules')
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        $locations = Facility::query()
            ->pluck('location')
            ->filter()
            ->unique()
            ->sort()
            ->values();

        $facilitySuggestions = ($status === 'archived' ? Facility::onlyTrashed() : Facility::query())
            ->orderBy('name')
            ->get(['name', 'location']);

        return view('admin.facilities.index', [
            'facilities' => $facilities,
            'facilitySuggestions' => $facilitySuggestions,
            'categories' => Category::query()->orderBy('name')->get(),
            'locations' => $locations,
            'search' => $search,
            'categoryId' => $categoryId,
            'location' => $location,
            'status' => $status,
            'activeCount' => Facility::count(),
            'archivedCount' => Facility::onlyTrashed()->count(),
            'hasFilters' => $search !== '' || $categoryId !== null || $location !== '',
        ]);
    }

    public function create(): View
    {
        return view('admin.facilities.create', [
            'categories' => Category::query()->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(StoreFacilityRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $photoPath = null;

        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('facilities', 'public');
        }

        Facility::create([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'slug' => $this->generateUniqueSlug($validated['name']),
            'location' => $validated['location'],
            'address' => ! empty($validated['address']) ? $validated['address'] : null,
            'price_per_hour' => $validated['price_per_hour'],
            'capacity' => ! empty($validated['capacity']) ? $validated['capacity'] : null,
            'photo_path' => $photoPath,
            'description' => ! empty($validated['description']) ? $validated['description'] : null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.facilities.index')
            ->with('success', __('facilities.messages.created'));
    }

    public function show(Facility $facility): View
    {
        $facility->load(['category', 'schedules']);

        $upcomingMaintenance = $facility->maintenanceSlots()
            ->with('creator')
            ->whereDate('maintenance_date', '>=', now()->toDateString())
            ->orderBy('maintenance_date')
            ->orderBy('start_time')
            ->get();

        return view('admin.facilities.show', [
            'facility' => $facility,
            'upcomingMaintenance' => $upcomingMaintenance,
        ]);
    }

    public function edit(Facility $facility): View
    {
        $categories = Category::query()
            ->where(function ($query) use ($facility): void {
                $query->where('is_active', true)
                    ->orWhere('id', $facility->category_id);
            })
            ->orderBy('name')
            ->get();

        return view('admin.facilities.edit', [
            'facility' => $facility,
            'categories' => $categories,
        ]);
    }

    public function update(UpdateFacilityRequest $request, Facility $facility): RedirectResponse
    {
        $validated = $request->validated();
        $photoPath = $facility->photo_path;

        if ($request->boolean('remove_photo') && $photoPath) {
            if (! str_starts_with($photoPath, 'images/')) {
                Storage::disk('public')->delete($photoPath);
            }
            $photoPath = null;
        }

        if ($request->hasFile('photo')) {
            if ($photoPath && ! str_starts_with($photoPath, 'images/')) {
                Storage::disk('public')->delete($photoPath);
            }
            $photoPath = $request->file('photo')->store('facilities', 'public');
        }

        $facility->update([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'slug' => $facility->name !== $validated['name']
                ? $this->generateUniqueSlug($validated['name'], $facility->id)
                : $facility->slug,
            'location' => $validated['location'],
            'address' => ! empty($validated['address']) ? $validated['address'] : null,
            'price_per_hour' => $validated['price_per_hour'],
            'capacity' => ! empty($validated['capacity']) ? $validated['capacity'] : null,
            'photo_path' => $photoPath,
            'description' => ! empty($validated['description']) ? $validated['description'] : null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.facilities.index')
            ->with('success', __('facilities.messages.updated'));
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        if ($facility->is_active) {
            return redirect()
                ->route('admin.facilities.index')
                ->with('error', __('facilities.messages.cannot_delete_active'));
        }

        // Keep stored photo on disk so restoring an archived facility preserves its image.
        $facility->delete();

        return redirect()
            ->route('admin.facilities.index')
            ->with('success', __('facilities.messages.deleted'));
    }

    public function restore(int $id): RedirectResponse
    {
        $facility = Facility::onlyTrashed()->findOrFail($id);
        $facility->restore();

        return redirect()
            ->route('admin.facilities.index', ['status' => 'archived'])
            ->with('success', __('facilities.messages.restored'));
    }

    private function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'facility';
        $slug = $base;
        $counter = 2;

        while (
            Facility::withTrashed()
                ->where('slug', $slug)
                ->when($ignoreId !== null, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
