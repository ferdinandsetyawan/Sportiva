<x-app-layout :title="__('schedules.title')">
    <x-slot name="header">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div class="space-y-1">
                <h1 class="text-2xl font-bold">{{ __('schedules.title') }}</h1>
                <p class="text-sm sp-muted">{{ __('schedules.subtitle') }}</p>
            </div>
            <a href="{{ route('schedules.create', array_filter(['facility_id' => $facilityId])) }}" class="sp-btn sp-btn-primary">
                {{ __('schedules.actions.add') }}
            </a>
        </div>
    </x-slot>

    <div class="space-y-5">
        {{-- Switch tabs: Operating Schedules | Maintenance Slots --}}
        <nav class="flex flex-wrap gap-2 border-b sp-divider pb-3" aria-label="Schedule management tabs">
            <a href="{{ route('schedules.index') }}" class="sp-btn sp-btn-primary" aria-current="page">
                {{ __('schedules.switch.schedules') }}
            </a>
            <a href="{{ route('maintenance-slots.index') }}" class="sp-btn sp-btn-secondary">
                {{ __('schedules.switch.maintenance') }}
            </a>
        </nav>

        {{-- Auto-filters --}}
        <div
            class="space-y-5"
            data-base-url="{{ route('schedules.index', [], false) }}"
            @facility-selected="facilityId = $event.detail.value; fetchResults()"
            x-data="{
                facilityId: @js($facilityId ? (string) $facilityId : ''),
                dayOfWeek: @js($dayOfWeek ? (string) $dayOfWeek : ''),
                isLoading: false,
                controller: null,
                buildUrl() {
                    const url = new URL(this.$root.dataset.baseUrl, window.location.origin);
                    if (this.facilityId !== '') url.searchParams.set('facility_id', this.facilityId);
                    if (this.dayOfWeek !== '') url.searchParams.set('day_of_week', this.dayOfWeek);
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
                        const nextResults = doc.getElementById('schedules-results');
                        const currentResults = document.getElementById('schedules-results');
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
                    this.facilityId = '';
                    this.dayOfWeek = '';
                    this.$dispatch('reset-facility-combobox');
                    this.fetchResults();
                }
            }"
        >
        <form x-ref="filterForm" method="GET" action="{{ route('schedules.index') }}" @submit.prevent="fetchResults()" class="sp-card p-4">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
                <div class="md:col-span-6">
                    <label for="facility_id" class="sp-label">{{ __('schedules.filters.facility_label') }}</label>
                    <x-facility-combobox
                        :facilities="$facilities"
                        :selected="$facilityId ? (string) $facilityId : ''"
                        :all-label="__('schedules.filters.all_facilities')"
                        :placeholder="__('schedules.filters.facility_search_placeholder')"
                        :empty-label="__('schedules.filters.no_facility_match')"
                        dispatch-event="facility-selected"
                    />
                </div>

                <div class="md:col-span-4">
                    <label for="day_of_week" class="sp-label">{{ __('schedules.filters.day_label') }}</label>
                    <select id="day_of_week" name="day_of_week" x-model="dayOfWeek" @change="fetchResults()" class="sp-input">
                        <option value="">{{ __('schedules.filters.all_days') }}</option>
                        @foreach ($dayKeys as $dayNumber => $dayKey)
                            <option value="{{ $dayNumber }}" @selected($dayOfWeek === $dayNumber)>
                                {{ __('schedules.days.' . $dayKey) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2 flex">
                    <a
                        href="{{ route('schedules.index') }}"
                        x-show="facilityId !== '' || dayOfWeek !== ''"
                        x-cloak
                        @click.prevent="resetFilters()"
                        class="sp-btn sp-btn-secondary w-full"
                    >
                        {{ __('schedules.actions.reset') }}
                    </a>
                </div>
            </div>
        </form>

        <div id="schedules-results" :class="{ 'opacity-60 transition-opacity': isLoading }" class="space-y-5">
        @if ($schedules->isEmpty())
            <section class="sp-card p-8 text-center space-y-3" role="status">
                @if ($hasFilters)
                    <h2 class="text-base font-bold">{{ __('schedules.empty.no_match_title') }}</h2>
                    <p class="text-sm sp-muted max-w-md mx-auto">{{ __('schedules.empty.no_match_desc') }}</p>
                    <div class="pt-1">
                        <a href="{{ route('schedules.index') }}" class="sp-btn sp-btn-secondary">
                            {{ __('schedules.actions.reset') }}
                        </a>
                    </div>
                @else
                    <h2 class="text-base font-bold">{{ __('schedules.empty.no_data_title') }}</h2>
                    <p class="text-sm sp-muted max-w-md mx-auto">{{ __('schedules.empty.no_data_desc') }}</p>
                    <div class="pt-1">
                        <a href="{{ route('schedules.create') }}" class="sp-btn sp-btn-primary">
                            {{ __('schedules.actions.add') }}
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
                            <th scope="col" class="px-4 py-3 font-semibold">{{ __('schedules.fields.facility_id') }}</th>
                            <th scope="col" class="px-4 py-3 font-semibold">{{ __('schedules.fields.day_of_week') }}</th>
                            <th scope="col" class="px-4 py-3 font-semibold">{{ __('schedules.fields.status') }}</th>
                            <th scope="col" class="px-4 py-3 font-semibold">{{ __('schedules.fields.operating_hours') }}</th>
                            <th scope="col" class="px-4 py-3 font-semibold">{{ __('schedules.fields.peak_rule') }}</th>
                            <th scope="col" class="px-4 py-3 font-semibold text-right">{{ __('schedules.fields.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y sp-divider">
                        @forelse ($schedules as $item)
                            <tr>
                                <td class="px-4 py-3.5 align-middle">
                                    <p class="font-semibold">{{ $item->facility?->name ?? '-' }}</p>
                                    <p class="text-xs sp-muted">{{ $item->facility?->category?->name ?? '-' }} &middot; {{ $item->facility?->location ?? '-' }}</p>
                                </td>
                                <td class="px-4 py-3.5 align-middle font-medium">
                                    {{ __('schedules.days.' . $item->dayKey()) }}
                                </td>
                                <td class="px-4 py-3.5 align-middle">
                                    <span class="sp-badge {{ $item->is_open ? 'sp-badge-success' : 'sp-badge-danger' }}">
                                        {{ $item->is_open ? __('schedules.badges.open') : __('schedules.badges.closed') }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 align-middle tabular-nums">
                                    {{ $item->is_open ? $item->formatTime($item->open_time) . ' - ' . $item->formatTime($item->close_time) : '-' }}
                                </td>
                                <td class="px-4 py-3.5 align-middle text-xs tabular-nums">
                                    @if ($item->is_open && $item->hasPeakPricing())
                                        <span class="sp-badge sp-badge-warning mr-1">{{ __('schedules.badges.peak_active') }}</span>
                                        <span>
                                            {{ $item->formatTime($item->peak_start_time) }} - {{ $item->formatTime($item->peak_end_time) }}
                                            ({{ __('schedules.hints.peak_price_format', ['price' => number_format($item->peak_price_per_hour, 0, ',', '.')]) }})
                                        </span>
                                    @else
                                        <span class="sp-muted">{{ __('schedules.hints.standard_only') }}</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 align-middle text-right">
                                    <div class="inline-flex items-center justify-end gap-2">
                                        <a href="{{ route('schedules.edit', $item) }}" class="sp-btn sp-btn-secondary text-xs px-3">
                                            {{ __('schedules.actions.edit') }}
                                        </a>
                                        <form
                                            method="POST"
                                            action="{{ route('schedules.destroy', $item) }}"
                                            data-confirm-title="{{ __('schedules.confirm_delete.title') }}"
                                            data-confirm-text="{{ __('schedules.confirm_delete.text', ['day' => __('schedules.days.' . $item->dayKey()), 'facility' => $item->facility?->name ?? '-']) }}"
                                            data-confirm-button="{{ __('schedules.confirm_delete.confirm_button') }}"
                                            data-cancel-button="{{ __('schedules.confirm_delete.cancel_button') }}"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="sp-btn sp-btn-danger-outline text-xs px-3">
                                                {{ __('schedules.actions.delete') }}
                                            </button>
                                        </form>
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
                @forelse ($schedules as $item)
                    <article class="sp-card p-4 space-y-3">
                        <div class="flex flex-wrap items-start justify-between gap-2">
                            <div>
                                <h2 class="font-semibold text-base">{{ $item->facility?->name ?? '-' }}</h2>
                                <p class="text-xs sp-muted">{{ __('schedules.days.' . $item->dayKey()) }}</p>
                            </div>
                            <span class="sp-badge {{ $item->is_open ? 'sp-badge-success' : 'sp-badge-danger' }}">
                                {{ $item->is_open ? __('schedules.badges.open') : __('schedules.badges.closed') }}
                            </span>
                        </div>
                        <dl class="text-xs sp-muted space-y-1">
                            <div>
                                <dt class="inline font-semibold">{{ __('schedules.fields.operating_hours') }}:</dt>
                                <dd class="inline tabular-nums">
                                    {{ $item->is_open ? $item->formatTime($item->open_time) . ' - ' . $item->formatTime($item->close_time) : '-' }}
                                </dd>
                            </div>
                            <div>
                                <dt class="inline font-semibold">{{ __('schedules.fields.peak_rule') }}:</dt>
                                <dd class="inline tabular-nums">
                                    @if ($item->is_open && $item->hasPeakPricing())
                                        {{ $item->formatTime($item->peak_start_time) }} - {{ $item->formatTime($item->peak_end_time) }}
                                        ({{ __('schedules.hints.peak_price_format', ['price' => number_format($item->peak_price_per_hour, 0, ',', '.')]) }})
                                    @else
                                        {{ __('schedules.hints.standard_only') }}
                                    @endif
                                </dd>
                            </div>
                        </dl>
                        <div class="pt-2 border-t sp-divider flex flex-wrap gap-2">
                            <a href="{{ route('schedules.edit', $item) }}" class="sp-btn sp-btn-secondary flex-1">
                                {{ __('schedules.actions.edit') }}
                            </a>
                            <form
                                method="POST"
                                action="{{ route('schedules.destroy', $item) }}"
                                class="flex-1"
                                data-confirm-title="{{ __('schedules.confirm_delete.title') }}"
                                data-confirm-text="{{ __('schedules.confirm_delete.text', ['day' => __('schedules.days.' . $item->dayKey()), 'facility' => $item->facility?->name ?? '-']) }}"
                                data-confirm-button="{{ __('schedules.confirm_delete.confirm_button') }}"
                                data-cancel-button="{{ __('schedules.confirm_delete.cancel_button') }}"
                            >
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="sp-btn sp-btn-danger-outline w-full">
                                    {{ __('schedules.actions.delete') }}
                                </button>
                            </form>
                        </div>
                    </article>
                @empty
                @endforelse
            </div>

            @if ($schedules->hasPages())
                <div class="pt-2">
                    {{ $schedules->links() }}
                </div>
            @endif
        @endif
        </div>
        </div>
    </div>
</x-app-layout>
