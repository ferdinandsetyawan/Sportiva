<x-app-layout :title="__('facilities.title')">
    <x-slot name="header">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div class="space-y-1">
                <h1 class="text-2xl font-bold">{{ __('facilities.title') }}</h1>
                <p class="text-sm sp-muted">{{ __('facilities.subtitle') }}</p>
            </div>
            <a href="{{ route('admin.facilities.create') }}" class="sp-btn sp-btn-primary">
                {{ __('facilities.actions.add') }}
            </a>
        </div>
    </x-slot>

    <div class="space-y-5">
        {{-- Module switch tabs: Facilities | Categories --}}
        <nav class="flex flex-wrap gap-2 border-b sp-divider pb-3" aria-label="Master data navigation">
            <a href="{{ route('admin.facilities.index') }}" class="sp-btn sp-btn-primary" aria-current="page">
                {{ __('facilities.switch.facilities') }}
            </a>
            <a href="{{ route('admin.categories.index') }}" class="sp-btn sp-btn-secondary">
                {{ __('facilities.switch.categories') }}
            </a>
        </nav>

        {{-- Active / Archived tabs --}}
        <nav class="flex flex-wrap gap-2" aria-label="Facility status filter">
            <a
                href="{{ route('admin.facilities.index', ['status' => 'active']) }}"
                class="sp-btn {{ $status === 'active' ? 'sp-btn-primary' : 'sp-btn-secondary' }} text-xs"
                @if ($status === 'active') aria-current="page" @endif
            >
                {{ __('facilities.tabs.active', ['count' => $activeCount]) }}
            </a>
            <a
                href="{{ route('admin.facilities.index', ['status' => 'archived']) }}"
                class="sp-btn {{ $status === 'archived' ? 'sp-btn-primary' : 'sp-btn-secondary' }} text-xs"
                @if ($status === 'archived') aria-current="page" @endif
            >
                {{ __('facilities.tabs.archived', ['count' => $archivedCount]) }}
            </a>
        </nav>

        {{-- Live search & filters --}}
        @php
            $facilityOptions = $facilitySuggestions->map(fn ($f) => [
                'value' => $f->name,
                'label' => $f->name,
                'meta' => $f->location,
            ])->values()->all();

            $categoryOptions = $categories->map(fn ($cat) => [
                'value' => (string) $cat->id,
                'label' => $cat->name,
                'meta' => '',
            ])->values()->all();

            $locationOptions = $locations->map(fn ($loc) => [
                'value' => $loc,
                'label' => $loc,
                'meta' => '',
            ])->values()->all();
        @endphp
        <div
            class="space-y-5"
            data-base-url="{{ route('admin.facilities.index', [], false) }}"
            data-status="{{ $status }}"
            @facility-search-changed="search = $event.detail.value; fetchResults()"
            @category-changed="categoryId = $event.detail.value; fetchResults()"
            @location-changed="location = $event.detail.value; fetchResults()"
            x-data="{
                search: @js($search),
                categoryId: @js($categoryId ? (string) $categoryId : ''),
                location: @js($location),
                isLoading: false,
                controller: null,
                buildUrl() {
                    const url = new URL(this.$root.dataset.baseUrl, window.location.origin);
                    url.searchParams.set('status', this.$root.dataset.status);
                    if (this.search.trim() !== '') url.searchParams.set('search', this.search.trim());
                    if (this.categoryId !== '') url.searchParams.set('category_id', this.categoryId);
                    if (this.location !== '') url.searchParams.set('location', this.location);
                    return url.toString();
                },
                async fetchResults() {
                    if (this.controller) this.controller.abort();
                    this.controller = new AbortController();
                    const url = this.buildUrl();
                    this.isLoading = true;
                    try {
                        const response = await fetch(url, {
                            headers: { 'X-Requested-With': 'XMLHttpRequest' },
                            signal: this.controller.signal,
                        });
                        if (!response.ok) return;
                        const html = await response.text();
                        const doc = new DOMParser().parseFromString(html, 'text/html');
                        const nextResults = doc.getElementById('facilities-results');
                        const currentResults = document.getElementById('facilities-results');
                        if (nextResults && currentResults) {
                            currentResults.innerHTML = nextResults.innerHTML;
                            window.history.replaceState({}, '', url);
                        }
                    } catch (err) {
                        if (err.name !== 'AbortError') {
                            console.error(err);
                        }
                    } finally {
                        this.isLoading = false;
                    }
                },
                resetFilters() {
                    this.search = '';
                    this.categoryId = '';
                    this.location = '';
                    this.$dispatch('reset-searchable-combobox');
                    this.fetchResults();
                }
            }"
        >
        <form x-ref="filterForm" method="GET" action="{{ route('admin.facilities.index') }}" @submit.prevent="fetchResults()" class="sp-card p-4">
            <input type="hidden" name="status" value="{{ $status }}">

            <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
                <div class="md:col-span-5">
                    <label for="search" class="sp-label">{{ __('facilities.filters.search_label') }}</label>
                    <x-searchable-combobox
                        id="search"
                        name="search"
                        :options="$facilityOptions"
                        :selected="$search"
                        :placeholder="__('facilities.filters.search_placeholder')"
                        :empty-label="__('facilities.filters.no_option_match')"
                        :clear-label="__('facilities.filters.clear_selection')"
                        :free-text="true"
                        dispatch-event="facility-search-changed"
                    />
                </div>

                <div class="md:col-span-3">
                    <label for="category_id" class="sp-label">{{ __('facilities.filters.category_label') }}</label>
                    <x-searchable-combobox
                        id="category_id"
                        name="category_id"
                        :options="$categoryOptions"
                        :selected="$categoryId ? (string) $categoryId : ''"
                        :all-label="__('facilities.filters.all_categories')"
                        :placeholder="__('facilities.filters.all_categories')"
                        :empty-label="__('facilities.filters.no_option_match')"
                        :clear-label="__('facilities.filters.clear_selection')"
                        dispatch-event="category-changed"
                    />
                </div>

                <div class="md:col-span-2">
                    <label for="location" class="sp-label">{{ __('facilities.filters.location_label') }}</label>
                    <x-searchable-combobox
                        id="location"
                        name="location"
                        :options="$locationOptions"
                        :selected="$location"
                        :all-label="__('facilities.filters.all_locations')"
                        :placeholder="__('facilities.filters.all_locations')"
                        :empty-label="__('facilities.filters.no_option_match')"
                        :clear-label="__('facilities.filters.clear_selection')"
                        dispatch-event="location-changed"
                    />
                </div>

                <div class="md:col-span-2 flex">
                    <a
                        href="{{ route('admin.facilities.index', ['status' => $status]) }}"
                        x-show="search.trim() !== '' || categoryId !== '' || location !== ''"
                        x-cloak
                        @click.prevent="resetFilters()"
                        class="sp-btn sp-btn-secondary w-full"
                    >
                        {{ __('facilities.actions.reset') }}
                    </a>
                </div>
            </div>
        </form>

        <div id="facilities-results" :class="{ 'opacity-60 transition-opacity': isLoading }" class="space-y-5">
        @if ($facilities->isEmpty())
            <section class="sp-card p-8 text-center space-y-3" role="status">
                @if ($hasFilters)
                    <h2 class="text-base font-bold">{{ __('facilities.empty.no_match_title') }}</h2>
                    <p class="text-sm sp-muted max-w-md mx-auto">{{ __('facilities.empty.no_match_desc') }}</p>
                    <div class="pt-1">
                        <a href="{{ route('admin.facilities.index', ['status' => $status]) }}" class="sp-btn sp-btn-secondary">
                            {{ __('facilities.actions.reset') }}
                        </a>
                    </div>
                @elseif ($status === 'archived')
                    <h2 class="text-base font-bold">{{ __('facilities.empty.no_archived_title') }}</h2>
                    <p class="text-sm sp-muted max-w-md mx-auto">{{ __('facilities.empty.no_archived_desc') }}</p>
                @else
                    <h2 class="text-base font-bold">{{ __('facilities.empty.no_active_title') }}</h2>
                    <p class="text-sm sp-muted max-w-md mx-auto">{{ __('facilities.empty.no_active_desc') }}</p>
                    <div class="pt-1">
                        <a href="{{ route('admin.facilities.create') }}" class="sp-btn sp-btn-primary">
                            {{ __('facilities.actions.add') }}
                        </a>
                    </div>
                @endif
            </section>
        @else
            {{-- Desktop table --}}
            <div class="hidden md:block sp-card overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="border-b sp-divider bg-[var(--surface-subtle)]">
                            <th scope="col" class="px-4 py-3 font-semibold">{{ __('facilities.fields.name') }}</th>
                            <th scope="col" class="px-4 py-3 font-semibold">{{ __('facilities.fields.category_id') }}</th>
                            <th scope="col" class="px-4 py-3 font-semibold">{{ __('facilities.fields.location') }}</th>
                            <th scope="col" class="px-4 py-3 font-semibold">{{ __('facilities.fields.price_per_hour') }}</th>
                            <th scope="col" class="px-4 py-3 font-semibold">{{ __('facilities.fields.schedules_count') }}</th>
                            <th scope="col" class="px-4 py-3 font-semibold">{{ __('facilities.fields.is_active') }}</th>
                            <th scope="col" class="px-4 py-3 font-semibold text-right">{{ __('facilities.fields.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y sp-divider">
                        @forelse ($facilities as $item)
                            <tr>
                                <td class="px-4 py-3.5 align-middle">
                                    <div class="flex items-center gap-3">
                                        @if ($item->photoUrl())
                                            <img
                                                src="{{ $item->photoUrl() }}"
                                                alt="{{ $item->name }}"
                                                class="w-12 h-12 rounded object-cover border sp-divider shrink-0"
                                            >
                                        @else
                                            <div class="w-12 h-12 rounded sp-subtle-box flex items-center justify-center text-[10px] sp-muted text-center shrink-0">
                                                {{ __('facilities.hints.no_photo') }}
                                            </div>
                                        @endif
                                        <div class="min-w-0">
                                            <p class="font-semibold truncate">{{ $item->name }}</p>
                                            @if ($item->capacity)
                                                <p class="text-xs sp-muted">{{ __('facilities.hints.capacity_unit', ['count' => $item->capacity]) }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3.5 align-middle">
                                    <span class="sp-badge sp-badge-accent">{{ $item->category?->name ?? '-' }}</span>
                                </td>
                                <td class="px-4 py-3.5 align-middle">{{ $item->location }}</td>
                                <td class="px-4 py-3.5 align-middle tabular-nums font-medium">
                                    Rp {{ number_format($item->price_per_hour, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3.5 align-middle tabular-nums">{{ $item->schedules_count }} / 7</td>
                                <td class="px-4 py-3.5 align-middle">
                                    <span class="sp-badge {{ $item->is_active ? 'sp-badge-success' : 'sp-badge-warning' }}">
                                        {{ $item->is_active ? __('facilities.status.active') : __('facilities.status.inactive') }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 align-middle text-right">
                                    <div class="inline-flex items-center justify-end gap-2">
                                        @if ($status === 'archived')
                                            <form method="POST" action="{{ route('admin.facilities.restore', $item->id) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="sp-btn sp-btn-primary text-xs px-3">
                                                    {{ __('facilities.actions.restore') }}
                                                </button>
                                            </form>
                                        @else
                                            <a href="{{ route('admin.facilities.show', $item) }}" class="sp-btn sp-btn-secondary text-xs px-3">
                                                {{ __('facilities.actions.view') }}
                                            </a>
                                            <a href="{{ route('admin.facilities.edit', $item) }}" class="sp-btn sp-btn-secondary text-xs px-3">
                                                {{ __('facilities.actions.edit') }}
                                            </a>
                                            <form
                                                method="POST"
                                                action="{{ route('admin.facilities.destroy', $item) }}"
                                                data-confirm-title="{{ __('facilities.confirm_delete.title') }}"
                                                data-confirm-text="{{ __('facilities.confirm_delete.text', ['name' => $item->name]) }}"
                                                data-confirm-button="{{ __('facilities.confirm_delete.confirm_button') }}"
                                                data-cancel-button="{{ __('facilities.confirm_delete.cancel_button') }}"
                                            >
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="sp-btn sp-btn-danger-outline text-xs px-3">
                                                    {{ __('facilities.actions.delete') }}
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Mobile cards --}}
            <div class="md:hidden space-y-3">
                @forelse ($facilities as $item)
                    <article class="sp-card p-4 space-y-3">
                        <div class="flex gap-3">
                            @if ($item->photoUrl())
                                <img
                                    src="{{ $item->photoUrl() }}"
                                    alt="{{ $item->name }}"
                                    class="w-16 h-16 rounded object-cover border sp-divider shrink-0"
                                >
                            @else
                                <div class="w-16 h-16 rounded sp-subtle-box flex items-center justify-center text-[10px] sp-muted text-center shrink-0">
                                    {{ __('facilities.hints.no_photo') }}
                                </div>
                            @endif
                            <div class="min-w-0 flex-1 space-y-1">
                                <h2 class="font-semibold text-base">{{ $item->name }}</h2>
                                <div class="flex flex-wrap gap-1.5">
                                    <span class="sp-badge sp-badge-accent">{{ $item->category?->name ?? '-' }}</span>
                                    <span class="sp-badge {{ $item->is_active ? 'sp-badge-success' : 'sp-badge-warning' }}">
                                        {{ $item->is_active ? __('facilities.status.active') : __('facilities.status.inactive') }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <dl class="text-xs sp-muted space-y-1">
                            <div>
                                <dt class="inline font-semibold">{{ __('facilities.fields.location') }}:</dt>
                                <dd class="inline">{{ $item->location }}</dd>
                            </div>
                            <div>
                                <dt class="inline font-semibold">{{ __('facilities.fields.price_per_hour') }}:</dt>
                                <dd class="inline tabular-nums font-medium">Rp {{ number_format($item->price_per_hour, 0, ',', '.') }}</dd>
                            </div>
                            <div>
                                <dt class="inline font-semibold">{{ __('facilities.fields.schedules_count') }}:</dt>
                                <dd class="inline tabular-nums">{{ $item->schedules_count }} / 7</dd>
                            </div>
                        </dl>

                        <div class="pt-2 border-t sp-divider flex flex-wrap gap-2">
                            @if ($status === 'archived')
                                <form method="POST" action="{{ route('admin.facilities.restore', $item->id) }}" class="w-full">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="sp-btn sp-btn-primary w-full">
                                        {{ __('facilities.actions.restore') }}
                                    </button>
                                </form>
                            @else
                                <a href="{{ route('admin.facilities.show', $item) }}" class="sp-btn sp-btn-secondary flex-1">
                                    {{ __('facilities.actions.view') }}
                                </a>
                                <a href="{{ route('admin.facilities.edit', $item) }}" class="sp-btn sp-btn-secondary flex-1">
                                    {{ __('facilities.actions.edit') }}
                                </a>
                                <form
                                    method="POST"
                                    action="{{ route('admin.facilities.destroy', $item) }}"
                                    class="w-full"
                                    data-confirm-title="{{ __('facilities.confirm_delete.title') }}"
                                    data-confirm-text="{{ __('facilities.confirm_delete.text', ['name' => $item->name]) }}"
                                    data-confirm-button="{{ __('facilities.confirm_delete.confirm_button') }}"
                                    data-cancel-button="{{ __('facilities.confirm_delete.cancel_button') }}"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="sp-btn sp-btn-danger-outline w-full">
                                        {{ __('facilities.actions.delete') }}
                                    </button>
                                </form>
                            @endif
                        </div>
                    </article>
                @empty
                @endforelse
            </div>

            @if ($facilities->hasPages())
                <div class="pt-2">
                    {{ $facilities->links() }}
                </div>
            @endif
        @endif
        </div>
        </div>
    </div>
</x-app-layout>
