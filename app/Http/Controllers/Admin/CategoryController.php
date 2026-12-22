<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCategoryRequest;
use App\Http\Requests\Admin\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $status = $request->query('status') === 'archived' ? 'archived' : 'active';

        $query = $status === 'archived'
            ? Category::onlyTrashed()
            : Category::query();

        if ($search !== '') {
            $query->where(function ($builder) use ($search): void {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $categories = $query
            ->withCount('facilities')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $categorySuggestions = ($status === 'archived' ? Category::onlyTrashed() : Category::query())
            ->orderBy('name')
            ->get(['name']);

        return view('admin.categories.index', [
            'categories' => $categories,
            'categorySuggestions' => $categorySuggestions,
            'search' => $search,
            'status' => $status,
            'activeCount' => Category::count(),
            'archivedCount' => Category::onlyTrashed()->count(),
            'hasFilters' => $search !== '',
        ]);
    }

    public function create(): View
    {
        return view('admin.categories.create');
    }

    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        Category::create([
            'name' => $validated['name'],
            'slug' => $this->generateUniqueSlug($validated['name']),
            'description' => ! empty($validated['description']) ? $validated['description'] : null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', __('facilities.categories.messages.created'));
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.edit', [
            'category' => $category,
        ]);
    }

    public function update(UpdateCategoryRequest $request, Category $category): RedirectResponse
    {
        $validated = $request->validated();

        $category->update([
            'name' => $validated['name'],
            'slug' => $category->name !== $validated['name']
                ? $this->generateUniqueSlug($validated['name'], $category->id)
                : $category->slug,
            'description' => ! empty($validated['description']) ? $validated['description'] : null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', __('facilities.categories.messages.updated'));
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->is_active) {
            return redirect()
                ->route('admin.categories.index')
                ->with('error', __('facilities.categories.messages.cannot_delete_active'));
        }

        if ($category->facilities()->exists()) {
            return redirect()
                ->route('admin.categories.index')
                ->with('error', __('facilities.categories.messages.cannot_delete_with_facilities'));
        }

        $category->delete();

        return redirect()
            ->route('admin.categories.index')
            ->with('success', __('facilities.categories.messages.deleted'));
    }

    public function restore(int $id): RedirectResponse
    {
        $category = Category::onlyTrashed()->findOrFail($id);
        $category->restore();

        return redirect()
            ->route('admin.categories.index', ['status' => 'archived'])
            ->with('success', __('facilities.categories.messages.restored'));
    }

    private function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'category';
        $slug = $base;
        $counter = 2;

        while (
            Category::withTrashed()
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
