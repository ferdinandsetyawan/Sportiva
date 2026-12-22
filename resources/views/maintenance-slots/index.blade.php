<x-app-layout :title="__('schedules.maintenance.title')">
    <x-slot name="header">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div class="space-y-1">
                <h1 class="text-2xl font-bold">{{ __('schedules.maintenance.title') }}</h1>
                <p class="text-sm sp-muted">{{ __('schedules.maintenance.subtitle') }}</p>
            </div>
            <a href="{{ route('maintenance-slots.create', array_filter(['facility_id' => $facilityId])) }}" class="sp-btn sp-btn-primary">
                {{ __('schedules.maintenance.actions.add') }}
            </a>
        </div>
    </x-slot>

    <div class="space-y-5">
        {{-- Switch tabs: Operating Schedules | Maintenance Slots --}}
        <nav class="flex flex-wrap gap-2 border-b sp-divider pb-3" aria-label="Schedule management tabs">
            <a href="{{ route('schedules.index') }}" class="sp-btn sp-btn-secondary">
                {{ __('schedules.switch.schedules') }}
            </a>
            <a href="{{ route('maintenance-slots.index') }}" class="sp-btn sp-btn-primary" aria-current="page">
                {{ __('schedules.switch.maintenance') }}
            </a>
        </nav>

        {{-- Auto-filters --}}
        <div
            class="space-y-5"
            data-base-url="{{ route('maintenance-slots.index', [], false) }}"
            @facility-selected="facilityId = $event.detail.value; fetchResults()"
            x-data="{
                facilityId: @js($facilityId ? (string) $facilityId : ''),
                scope: @js($scope),
                date: @js($date),
                isLoading: false,
                controller: null,
                buildUrl() {
                    const url = new URL(this.$root.dataset.baseUrl, window.location.origin);
                    if (this.facilityId !== '') url.searchParams.set('facility_id', this.facilityId);
                    if (this.scope !== 'upcoming') url.searchParams.set('scope', this.scope);
                    if (this.date !== '') url.searchParams.set('date', this.date);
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
                        const nextResults = doc.getElementById('maintenance-results');
                        const currentResults = document.getElementById('maintenance-results');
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
                    this.scope = 'upcoming';
                    this.date = '';
                    this.$dispatch('reset-facility-combobox');
                    this.fetchResults();
                }
            }"
        >
        <form x-ref="filterForm" method="GET" action="{{ route('maintenance-slots.index') }}" @submit.prevent="fetchResults()" class="sp-card p-4">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
                <div class="md:col-span-4">
                    <label for="facility_id" class="sp-label">{{ __('schedules.maintenance.filters.facility_label') }}</label>
                    <x-facility-combobox
                        :facilities="$facilities"
                        :selected="$facilityId ? (string) $facilityId : ''"
                        :all-label="__('schedules.maintenance.filters.all_facilities')"
                        :placeholder="__('schedules.filters.facility_search_placeholder')"
                        :empty-label="__('schedules.filters.no_facility_match')"
                        dispatch-event="facility-selected"
                    />
                </div>

                <div class="md:col-span-3">
                    <label for="scope" class="sp-label">{{ __('schedules.maintenance.filters.scope_label') }}</label>
                    <select id="scope" name="scope" x-model="scope" @change="fetchResults()" class="sp-input">
                        <option value="upcoming" @selected($scope === 'upcoming')>{{ __('schedules.maintenance.filters.scope_upcoming') }}</option>
                        <option value="all" @selected($scope === 'all')>{{ __('schedules.maintenance.filters.scope_all') }}</option>
                    </select>
                </div>

                <div class="md:col-span-3">
                    <label for="date" class="sp-label">{{ __('schedules.maintenance.filters.date_label') }}</label>
                    <input id="date" type="date" name="date" x-model="date" @change="fetchResults()" value="{{ $date }}" class="sp-input">
                </div>

                <div class="md:col-span-2 flex">
                    <a
                        href="{{ route('maintenance-slots.index') }}"
                        x-show="facilityId !== '' || scope !== 'upcoming' || date !== ''"
                        x-cloak
                        @click.prevent="resetFilters()"
                        class="sp-btn sp-btn-secondary w-full"
                    >
                        {{ __('schedules.actions.reset') }}
                    </a>
                </div>
            </div>
        </form>

        <div id="maintenance-results" :class="{ 'opacity-60 transition-opacity': isLoading }" class="space-y-5">
        @if ($slots->isEmpty())
            <section class="sp-card p-8 text-center space-y-3" role="status">
                @if ($hasFilters)
                    <h2 class="text-base font-bold">{{ __('schedules.maintenance.empty.no_match_title') }}</h2>
                    <p class="text-sm sp-muted max-w-md mx-auto">{{ __('schedules.maintenance.empty.no_match_desc') }}</p>
                    <div class="pt-1">
                        <a href="{{ route('maintenance-slots.index') }}" class="sp-btn sp-btn-secondary">
                            {{ __('schedules.actions.reset') }}
                        </a>
                    </div>
                @else
                    <h2 class="text-base font-bold">{{ __('schedules.maintenance.empty.no_data_title') }}</h2>
                    <p class="text-sm sp-muted max-w-md mx-auto">{{ __('schedules.maintenance.empty.no_data_desc') }}</p>
                    <div class="pt-1">
                        <a href="{{ route('maintenance-slots.create') }}" class="sp-btn sp-btn-primary">
                            {{ __('schedules.maintenance.actions.add') }}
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
                            <th scope="col" class="px-4 py-3 font-semibold">{{ __('schedules.maintenance.fields.facility_id') }}</th>
                            <th scope="col" class="px-4 py-3 font-semibold">{{ __('schedules.maintenance.fields.maintenance_date') }}</th>
                            <th scope="col" class="px-4 py-3 font-semibold">{{ __('schedules.maintenance.fields.reason') }}</th>
                            <th scope="col" class="px-4 py-3 font-semibold">{{ __('schedules.maintenance.fields.created_by') }}</th>
                            <th scope="col" class="px-4 py-3 font-semibold text-right">{{ __('schedules.maintenance.fields.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y sp-divider">
                        @forelse ($slots as $item)
                            <tr>
                                <td class="px-4 py-3.5 align-middle">
                                    <p class="font-semibold">{{ $item->facility?->name ?? '-' }}</p>
                                    <p class="text-xs sp-muted">{{ $item->facility?->category?->name ?? '-' }} &middot; {{ $item->facility?->location ?? '-' }}</p>
                                </td>
                                <td class="px-4 py-3.5 align-middle tabular-nums">
                                    <p class="font-medium">{{ $item->maintenance_date?->format('d M Y') }}</p>
                                    <p class="text-xs sp-muted">{{ $item->formatTime($item->start_time) }} - {{ $item->formatTime($item->end_time) }}</p>
                                </td>
                                <td class="px-4 py-3.5 align-middle text-xs max-w-xs">{{ $item->reason }}</td>
                                <td class="px-4 py-3.5 align-middle text-xs sp-muted">{{ $item->creator?->name ?? '-' }}</td>
                                <td class="px-4 py-3.5 align-middle text-right">
                                    <div class="inline-flex items-center justify-end gap-2">
                                        <a href="{{ route('maintenance-slots.edit', $item) }}" class="sp-btn sp-btn-secondary text-xs px-3">
                                            {{ __('schedules.maintenance.actions.edit') }}
                                        </a>
                                        <form
                                            method="POST"
                                            action="{{ route('maintenance-slots.destroy', $item) }}"
                                            data-confirm-title="{{ __('schedules.maintenance.confirm_delete.title') }}"
                                            data-confirm-text="{{ __('schedules.maintenance.confirm_delete.text', [
                                                'facility' => $item->facility?->name ?? '-',
                                                'date' => $item->maintenance_date?->format('d M Y') ?? '',
                                                'start' => $item->formatTime($item->start_time),
                                                'end' => $item->formatTime($item->end_time),
                                            ]) }}"
                                            data-confirm-button="{{ __('schedules.maintenance.confirm_delete.confirm_button') }}"
                                            data-cancel-button="{{ __('schedules.maintenance.confirm_delete.cancel_button') }}"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="sp-btn sp-btn-danger-outline text-xs px-3">
                                                {{ __('schedules.maintenance.actions.delete') }}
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
                @forelse ($slots as $item)
                    <article class="sp-card p-4 space-y-3">
                        <div class="space-y-1">
                            <h2 class="font-semibold text-base">{{ $item->facility?->name ?? '-' }}</h2>
                            <p class="text-xs sp-muted tabular-nums">
                                {{ $item->maintenance_date?->format('d M Y') }} &middot;
                                {{ $item->formatTime($item->start_time) }} - {{ $item->formatTime($item->end_time) }}
                            </p>
                        </div>
                        <p class="text-sm">{{ $item->reason }}</p>
                        <p class="text-xs sp-muted">
                            {{ __('schedules.maintenance.fields.created_by') }}: {{ $item->creator?->name ?? '-' }}
                        </p>
                        <div class="pt-2 border-t sp-divider flex flex-wrap gap-2">
                            <a href="{{ route('maintenance-slots.edit', $item) }}" class="sp-btn sp-btn-secondary flex-1">
                                {{ __('schedules.maintenance.actions.edit') }}
                            </a>
                            <form
                                method="POST"
                                action="{{ route('maintenance-slots.destroy', $item) }}"
                                class="flex-1"
                                data-confirm-title="{{ __('schedules.maintenance.confirm_delete.title') }}"
                                data-confirm-text="{{ __('schedules.maintenance.confirm_delete.text', [
                                    'facility' => $item->facility?->name ?? '-',
                                    'date' => $item->maintenance_date?->format('d M Y') ?? '',
                                    'start' => $item->formatTime($item->start_time),
                                    'end' => $item->formatTime($item->end_time),
                                ]) }}"
                                data-confirm-button="{{ __('schedules.maintenance.confirm_delete.confirm_button') }}"
                                data-cancel-button="{{ __('schedules.maintenance.confirm_delete.cancel_button') }}"
                            >
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="sp-btn sp-btn-danger-outline w-full">
                                    {{ __('schedules.maintenance.actions.delete') }}
                                </button>
                            </form>
                        </div>
                    </article>
                @empty
                @endforelse
            </div>

            @if ($slots->hasPages())
                <div class="pt-2">
                    {{ $slots->links() }}
                </div>
            @endif
        @endif
        </div>
        </div>
    </div>
</x-app-layout>
