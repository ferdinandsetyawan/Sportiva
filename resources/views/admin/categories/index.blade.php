<x-app-layout :title="__('facilities.categories.title')">
    <x-slot name="header">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div class="space-y-1">
                <h1 class="text-2xl font-bold">{{ __('facilities.categories.title') }}</h1>
                <p class="text-sm sp-muted">{{ __('facilities.categories.subtitle') }}</p>
            </div>
            <a href="{{ route('admin.categories.create') }}" class="sp-btn sp-btn-primary">
                {{ __('facilities.categories.actions.add') }}
            </a>
        </div>
    </x-slot>

    <div class="space-y-5">
        {{-- Module switch tabs: Facilities | Categories --}}
        <nav class="flex flex-wrap gap-2 border-b sp-divider pb-3" aria-label="Master data navigation">
            <a href="{{ route('admin.facilities.index') }}" class="sp-btn sp-btn-secondary">
                {{ __('facilities.switch.facilities') }}
            </a>
            <a href="{{ route('admin.categories.index') }}" class="sp-btn sp-btn-primary" aria-current="page">
                {{ __('facilities.switch.categories') }}
            </a>
        </nav>

        {{-- Active / Archived tabs --}}
        <nav class="flex flex-wrap gap-2" aria-label="Category status filter">
            <a
                href="{{ route('admin.categories.index', ['status' => 'active']) }}"
                class="sp-btn {{ $status === 'active' ? 'sp-btn-primary' : 'sp-btn-secondary' }} text-xs"
                @if ($status === 'active') aria-current="page" @endif
            >
                {{ __('facilities.tabs.active', ['count' => $activeCount]) }}
            </a>
            <a
                href="{{ route('admin.categories.index', ['status' => 'archived']) }}"
                class="sp-btn {{ $status === 'archived' ? 'sp-btn-primary' : 'sp-btn-secondary' }} text-xs"
                @if ($status === 'archived') aria-current="page" @endif
            >
                {{ __('facilities.tabs.archived', ['count' => $archivedCount]) }}
            </a>
        </nav>

        {{-- Live search bar --}}
        @php
            $categoryOptions = $categorySuggestions->map(fn ($cat) => [
                'value' => $cat->name,
                'label' => $cat->name,
                'meta' => '',
            ])->values()->all();
        @endphp
        <div
            class="space-y-5"
            data-base-url="{{ route('admin.categories.index', [], false) }}"
            data-status="{{ $status }}"
            @category-search-changed="search = $event.detail.value; fetchResults()"
            x-data="{
                search: @js($search),
                isLoading: false,
                controller: null,
                buildUrl() {
                    const url = new URL(this.$root.dataset.baseUrl, window.location.origin);
                    url.searchParams.set('status', this.$root.dataset.status);
                    if (this.search.trim() !== '') url.searchParams.set('search', this.search.trim());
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
                        const nextResults = doc.getElementById('categories-results');
                        const currentResults = document.getElementById('categories-results');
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
                    this.$dispatch('reset-searchable-combobox');
                    this.fetchResults();
                }
            }"
        >
        <form x-ref="filterForm" method="GET" action="{{ route('admin.categories.index') }}" @submit.prevent="fetchResults()" class="sp-card p-4">
            <input type="hidden" name="status" value="{{ $status }}">

            <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
                <div class="md:col-span-10">
                    <label for="search" class="sp-label">{{ __('facilities.categories.filters.search_label') }}</label>
                    <x-searchable-combobox
                        id="search"
                        name="search"
                        :options="$categoryOptions"
                        :selected="$search"
                        :placeholder="__('facilities.categories.filters.search_placeholder')"
                        :empty-label="__('facilities.filters.no_option_match')"
                        :clear-label="__('facilities.filters.clear_selection')"
                        :free-text="true"
                        dispatch-event="category-search-changed"
                    />
                </div>

                <div class="md:col-span-2 flex">
                    <a
                        href="{{ route('admin.categories.index', ['status' => $status]) }}"
                        x-show="search.trim() !== ''"
                        x-cloak
                        @click.prevent="resetFilters()"
                        class="sp-btn sp-btn-secondary w-full"
                    >
                        {{ __('facilities.actions.reset') }}
                    </a>
                </div>
            </div>
        </form>

        <div id="categories-results" :class="{ 'opacity-60 transition-opacity': isLoading }" class="space-y-5">
        @if ($categories->isEmpty())
            <section class="sp-card p-8 text-center space-y-3" role="status">
                @if ($hasFilters)
                    <h2 class="text-base font-bold">{{ __('facilities.categories.empty.no_match_title') }}</h2>
                    <p class="text-sm sp-muted max-w-md mx-auto">{{ __('facilities.categories.empty.no_match_desc') }}</p>
                    <div class="pt-1">
                        <a href="{{ route('admin.categories.index', ['status' => $status]) }}" class="sp-btn sp-btn-secondary">
                            {{ __('facilities.actions.reset') }}
                        </a>
                    </div>
                @elseif ($status === 'archived')
                    <h2 class="text-base font-bold">{{ __('facilities.categories.empty.no_archived_title') }}</h2>
                    <p class="text-sm sp-muted max-w-md mx-auto">{{ __('facilities.categories.empty.no_archived_desc') }}</p>
                @else
                    <h2 class="text-base font-bold">{{ __('facilities.categories.empty.no_active_title') }}</h2>
                    <p class="text-sm sp-muted max-w-md mx-auto">{{ __('facilities.categories.empty.no_active_desc') }}</p>
                    <div class="pt-1">
                        <a href="{{ route('admin.categories.create') }}" class="sp-btn sp-btn-primary">
                            {{ __('facilities.categories.actions.add') }}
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
                            <th scope="col" class="px-4 py-3 font-semibold">{{ __('facilities.categories.fields.name') }}</th>
                            <th scope="col" class="px-4 py-3 font-semibold">{{ __('facilities.categories.fields.description') }}</th>
                            <th scope="col" class="px-4 py-3 font-semibold">{{ __('facilities.categories.fields.facilities_count') }}</th>
                            <th scope="col" class="px-4 py-3 font-semibold">{{ __('facilities.categories.fields.is_active') }}</th>
                            <th scope="col" class="px-4 py-3 font-semibold text-right">{{ __('facilities.categories.fields.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y sp-divider">
                        @forelse ($categories as $item)
                            <tr>
                                <td class="px-4 py-3.5 align-middle font-semibold">{{ $item->name }}</td>
                                <td class="px-4 py-3.5 align-middle text-xs sp-muted max-w-xs">{{ $item->description ?: '-' }}</td>
                                <td class="px-4 py-3.5 align-middle tabular-nums">{{ $item->facilities_count }}</td>
                                <td class="px-4 py-3.5 align-middle">
                                    <span class="sp-badge {{ $item->is_active ? 'sp-badge-success' : 'sp-badge-warning' }}">
                                        {{ $item->is_active ? __('facilities.status.active') : __('facilities.status.inactive') }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 align-middle text-right">
                                    <div class="inline-flex items-center justify-end gap-2">
                                        @if ($status === 'archived')
                                            <form method="POST" action="{{ route('admin.categories.restore', $item->id) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="sp-btn sp-btn-primary text-xs px-3">
                                                    {{ __('facilities.categories.actions.restore') }}
                                                </button>
                                            </form>
                                        @else
                                            <a href="{{ route('admin.categories.edit', $item) }}" class="sp-btn sp-btn-secondary text-xs px-3">
                                                {{ __('facilities.categories.actions.edit') }}
                                            </a>
                                            <form
                                                method="POST"
                                                action="{{ route('admin.categories.destroy', $item) }}"
                                                data-confirm-title="{{ __('facilities.categories.confirm_delete.title') }}"
                                                data-confirm-text="{{ __('facilities.categories.confirm_delete.text', ['name' => $item->name]) }}"
                                                data-confirm-button="{{ __('facilities.categories.confirm_delete.confirm_button') }}"
                                                data-cancel-button="{{ __('facilities.categories.confirm_delete.cancel_button') }}"
                                            >
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="sp-btn sp-btn-danger-outline text-xs px-3">
                                                    {{ __('facilities.categories.actions.delete') }}
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center sp-muted">{{ __('facilities.categories.empty.no_active_title') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Mobile cards --}}
            <div class="md:hidden space-y-3">
                @forelse ($categories as $item)
                    <article class="sp-card p-4 space-y-3">
                        <div class="flex flex-wrap items-start justify-between gap-2">
                            <h2 class="font-semibold text-base">{{ $item->name }}</h2>
                            <span class="sp-badge {{ $item->is_active ? 'sp-badge-success' : 'sp-badge-warning' }}">
                                {{ $item->is_active ? __('facilities.status.active') : __('facilities.status.inactive') }}
                            </span>
                        </div>
                        @if ($item->description)
                            <p class="text-xs sp-muted">{{ $item->description }}</p>
                        @endif
                        <p class="text-xs sp-muted">
                            {{ __('facilities.categories.fields.facilities_count') }}:
                            <span class="font-semibold tabular-nums">{{ $item->facilities_count }}</span>
                        </p>
                        <div class="pt-2 border-t sp-divider flex flex-wrap gap-2">
                            @if ($status === 'archived')
                                <form method="POST" action="{{ route('admin.categories.restore', $item->id) }}" class="w-full">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="sp-btn sp-btn-primary w-full">
                                        {{ __('facilities.categories.actions.restore') }}
                                    </button>
                                </form>
                            @else
                                <a href="{{ route('admin.categories.edit', $item) }}" class="sp-btn sp-btn-secondary flex-1">
                                    {{ __('facilities.categories.actions.edit') }}
                                </a>
                                <form
                                    method="POST"
                                    action="{{ route('admin.categories.destroy', $item) }}"
                                    class="flex-1"
                                    data-confirm-title="{{ __('facilities.categories.confirm_delete.title') }}"
                                    data-confirm-text="{{ __('facilities.categories.confirm_delete.text', ['name' => $item->name]) }}"
                                    data-confirm-button="{{ __('facilities.categories.confirm_delete.confirm_button') }}"
                                    data-cancel-button="{{ __('facilities.categories.confirm_delete.cancel_button') }}"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="sp-btn sp-btn-danger-outline w-full">
                                        {{ __('facilities.categories.actions.delete') }}
                                    </button>
                                </form>
                            @endif
                        </div>
                    </article>
                @empty
                @endforelse
            </div>

            @if ($categories->hasPages())
                <div class="pt-2">
                    {{ $categories->links() }}
                </div>
            @endif
        @endif
        </div>
        </div>
    </div>
</x-app-layout>
