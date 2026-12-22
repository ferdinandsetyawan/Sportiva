<x-app-layout :title="__('facilities.customer.title')">
    <x-slot name="header">
        <div class="space-y-1">
            <h1 class="sp-display text-3xl sm:text-4xl font-extrabold uppercase text-[var(--ink-primary)]">{{ __('facilities.customer.title') }}</h1>
            <p class="text-sm sp-muted">{{ __('facilities.customer.subtitle') }}</p>
        </div>
    </x-slot>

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
        class="space-y-6"
        data-base-url="{{ route('customer.facilities.index', [], false) }}"
        @customer-search-changed="search = $event.detail.value; fetchResults()"
        @customer-category-changed="categoryId = $event.detail.value; fetchResults()"
        @customer-location-changed="location = $event.detail.value; fetchResults()"
        x-data="{
            search: @js($search),
            categoryId: @js($categoryId ? (string) $categoryId : ''),
            location: @js($location),
            minPrice: @js((string) $minPrice),
            maxPrice: @js((string) $maxPrice),
            dayOfWeek: @js($dayOfWeek ? (string) $dayOfWeek : ''),
            operatingHour: @js($operatingHour),
            isLoading: false,
            controller: null,
            get hasActiveFilters() {
                return this.search.trim() !== ''
                    || this.categoryId !== ''
                    || this.location !== ''
                    || this.minPrice.trim() !== ''
                    || this.maxPrice.trim() !== ''
                    || this.dayOfWeek !== ''
                    || this.operatingHour.trim() !== '';
            },
            buildUrl() {
                const url = new URL(this.$root.dataset.baseUrl, window.location.origin);
                if (this.search.trim() !== '') url.searchParams.set('search', this.search.trim());
                if (this.categoryId !== '') url.searchParams.set('category_id', this.categoryId);
                if (this.location !== '') url.searchParams.set('location', this.location);
                if (this.minPrice.trim() !== '') url.searchParams.set('min_price', this.minPrice.trim());
                if (this.maxPrice.trim() !== '') url.searchParams.set('max_price', this.maxPrice.trim());
                if (this.dayOfWeek !== '') url.searchParams.set('day_of_week', this.dayOfWeek);
                if (this.operatingHour.trim() !== '') url.searchParams.set('operating_hour', this.operatingHour.trim());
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
                    const nextResults = doc.getElementById('customer-facilities-results');
                    const currentResults = document.getElementById('customer-facilities-results');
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
                this.minPrice = '';
                this.maxPrice = '';
                this.dayOfWeek = '';
                this.operatingHour = '';
                this.$dispatch('reset-searchable-combobox');
                this.fetchResults();
            }
        }"
    >
        {{-- Auto search & filter form (keyword, category, location, price range, operating day & hour) --}}
        <form x-ref="filterForm" method="GET" action="{{ route('customer.facilities.index') }}" @submit.prevent="fetchResults()" class="sp-card p-5 space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3">
                <div class="lg:col-span-4">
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
                        dispatch-event="customer-search-changed"
                    />
                </div>

                <div class="lg:col-span-4">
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
                        dispatch-event="customer-category-changed"
                    />
                </div>

                <div class="lg:col-span-4">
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
                        dispatch-event="customer-location-changed"
                    />
                </div>

                <div class="lg:col-span-3">
                    <label for="min_price" class="sp-label">{{ __('facilities.filters.min_price_label') }}</label>
                    <input
                        id="min_price"
                        type="number"
                        name="min_price"
                        min="0"
                        step="5000"
                        x-model="minPrice"
                        @input.debounce.300ms="fetchResults()"
                        value="{{ $minPrice }}"
                        placeholder="0"
                        class="sp-input"
                    >
                </div>

                <div class="lg:col-span-3">
                    <label for="max_price" class="sp-label">{{ __('facilities.filters.max_price_label') }}</label>
                    <input
                        id="max_price"
                        type="number"
                        name="max_price"
                        min="0"
                        step="5000"
                        x-model="maxPrice"
                        @input.debounce.300ms="fetchResults()"
                        value="{{ $maxPrice }}"
                        placeholder="500000"
                        class="sp-input"
                    >
                </div>

                <div class="lg:col-span-3">
                    <label for="day_of_week" class="sp-label">{{ __('facilities.filters.day_label') }}</label>
                    <select id="day_of_week" name="day_of_week" x-model="dayOfWeek" @change="fetchResults()" class="sp-input">
                        <option value="">{{ __('facilities.filters.all_days') }}</option>
                        @foreach ($dayKeys as $dayNumber => $dayKey)
                            <option value="{{ $dayNumber }}" @selected($dayOfWeek === $dayNumber)>
                                {{ __('schedules.days.' . $dayKey) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="lg:col-span-3">
                    <label for="operating_hour" class="sp-label">{{ __('facilities.filters.hour_label') }}</label>
                    <input
                        id="operating_hour"
                        type="time"
                        name="operating_hour"
                        x-model="operatingHour"
                        @change="fetchResults()"
                        value="{{ $operatingHour }}"
                        class="sp-input"
                    >
                </div>
            </div>

            <div x-show="hasActiveFilters" x-cloak class="flex flex-wrap items-center justify-end gap-2 pt-2 border-t sp-divider">
                <a
                    href="{{ route('customer.facilities.index') }}"
                    @click.prevent="resetFilters()"
                    class="sp-btn sp-btn-secondary"
                >
                    {{ __('facilities.actions.reset') }}
                </a>
            </div>
        </form>

        <div id="customer-facilities-results" :class="{ 'opacity-60 transition-opacity': isLoading }" class="space-y-6">
        @if ($facilities->isEmpty())
            <section class="sp-card p-8 text-center space-y-3" role="status">
                <h2 class="text-base font-bold">{{ __('facilities.empty.no_match_title') }}</h2>
                <p class="text-sm sp-muted max-w-md mx-auto">{{ __('facilities.empty.no_match_desc') }}</p>
                @if ($hasFilters)
                    <div class="pt-1">
                        <a href="{{ route('customer.facilities.index') }}" class="sp-btn sp-btn-secondary">
                            {{ __('facilities.actions.reset') }}
                        </a>
                    </div>
                @endif
            </section>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                @forelse ($facilities as $item)
                    @php
                        $openSchedules = $item->schedules->where('is_open', true);
                        $earliestOpen = $openSchedules->min('open_time');
                        $latestClose = $openSchedules->max('close_time');
                        $hasPeak = $openSchedules->contains(fn ($s) => $s->hasPeakPricing());
                    @endphp
                    <article class="sp-card-interactive overflow-hidden flex flex-col">
                        <div class="h-44 bg-[var(--surface-subtle)] border-b sp-divider overflow-hidden">
                            @if ($item->photoUrl())
                                <img
                                    src="{{ $item->photoUrl() }}"
                                    alt="{{ $item->name }}"
                                    width="640"
                                    height="352"
                                    class="w-full h-full object-cover"
                                >
                            @else
                                <div class="w-full h-full flex items-center justify-center text-xs sp-muted">
                                    {{ __('facilities.hints.no_photo') }}
                                </div>
                            @endif
                        </div>

                        <div class="p-5 flex-1 flex flex-col gap-3">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="sp-badge sp-badge-accent">{{ $item->category?->name ?? '-' }}</span>
                                @if ($hasPeak)
                                    <span class="sp-badge sp-badge-warning">{{ __('facilities.customer.slot_peak') }}</span>
                                @endif
                            </div>

                            <div class="space-y-1">
                                <h2 class="text-base font-bold">{{ $item->name }}</h2>
                                <p class="text-xs sp-muted">{{ $item->location }}</p>
                            </div>

                            @if ($item->description)
                                <p class="text-xs sp-muted line-clamp-2">{{ $item->description }}</p>
                            @endif

                            <div class="mt-auto pt-3 border-t sp-divider space-y-3">
                                <div class="flex items-end justify-between gap-2">
                                    <div>
                                        <p class="text-[11px] sp-muted">{{ __('facilities.hints.price_from') }}</p>
                                        <p class="text-lg font-bold tabular-nums">
                                            Rp {{ number_format($item->price_per_hour, 0, ',', '.') }}
                                            <span class="text-xs font-normal sp-muted">{{ __('facilities.hints.per_hour') }}</span>
                                        </p>
                                    </div>
                                    @if ($earliestOpen && $latestClose)
                                        <p class="text-xs sp-muted tabular-nums">
                                            {{ substr($earliestOpen, 0, 5) }} - {{ substr($latestClose, 0, 5) }}
                                        </p>
                                    @endif
                                </div>

                                <a href="{{ route('customer.facilities.show', $item) }}" class="sp-btn sp-btn-primary w-full">
                                    {{ __('facilities.actions.view_slots') }}
                                </a>
                            </div>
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
</x-app-layout>
