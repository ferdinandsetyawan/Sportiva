<x-app-layout :title="$facility->name">
    <x-slot name="header">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div class="space-y-1">
                <h1 class="text-2xl font-bold">{{ $facility->name }}</h1>
                <p class="text-sm sp-muted">{{ __('facilities.show_subtitle') }}</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.facilities.index') }}" class="sp-btn sp-btn-secondary">
                    {{ __('facilities.actions.back_to_list') }}
                </a>
                <a href="{{ route('admin.facilities.edit', $facility) }}" class="sp-btn sp-btn-primary">
                    {{ __('facilities.actions.edit') }}
                </a>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        <section class="sp-card p-6 grid grid-cols-1 md:grid-cols-12 gap-6">
            <div class="md:col-span-5">
                @if ($facility->photoUrl())
                    <img
                        src="{{ $facility->photoUrl() }}"
                        alt="{{ $facility->name }}"
                        class="w-full h-64 rounded-lg object-cover border sp-divider"
                    >
                @else
                    <div class="w-full h-64 rounded-lg sp-subtle-box flex items-center justify-center text-sm sp-muted">
                        {{ __('facilities.hints.no_photo') }}
                    </div>
                @endif
            </div>

            <div class="md:col-span-7 space-y-4">
                <div class="flex flex-wrap gap-2">
                    <span class="sp-badge sp-badge-accent">{{ $facility->category?->name ?? '-' }}</span>
                    <span class="sp-badge {{ $facility->is_active ? 'sp-badge-success' : 'sp-badge-warning' }}">
                        {{ $facility->is_active ? __('facilities.status.active') : __('facilities.status.inactive') }}
                    </span>
                </div>

                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div class="sp-subtle-box p-3.5">
                        <dt class="text-xs font-semibold sp-muted">{{ __('facilities.fields.price_per_hour') }}</dt>
                        <dd class="mt-1 text-lg font-bold tabular-nums">
                            Rp {{ number_format($facility->price_per_hour, 0, ',', '.') }}
                        </dd>
                    </div>
                    <div class="sp-subtle-box p-3.5">
                        <dt class="text-xs font-semibold sp-muted">{{ __('facilities.fields.location') }}</dt>
                        <dd class="mt-1 font-semibold">{{ $facility->location }}</dd>
                    </div>
                    <div class="sp-subtle-box p-3.5">
                        <dt class="text-xs font-semibold sp-muted">{{ __('facilities.fields.capacity') }}</dt>
                        <dd class="mt-1 font-semibold">
                            {{ $facility->capacity ? __('facilities.hints.capacity_unit', ['count' => $facility->capacity]) : '-' }}
                        </dd>
                    </div>
                    <div class="sp-subtle-box p-3.5">
                        <dt class="text-xs font-semibold sp-muted">{{ __('facilities.fields.address') }}</dt>
                        <dd class="mt-1 text-xs">{{ $facility->address ?: '-' }}</dd>
                    </div>
                </dl>

                @if ($facility->description)
                    <div class="space-y-1">
                        <h2 class="text-sm font-semibold">{{ __('facilities.fields.description') }}</h2>
                        <p class="text-sm sp-muted leading-relaxed">{{ $facility->description }}</p>
                    </div>
                @endif
            </div>
        </section>

        {{-- Operating Schedules --}}
        <section class="sp-card p-6 space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 class="text-base font-bold">{{ __('schedules.title') }}</h2>
                <a href="{{ route('schedules.create', ['facility_id' => $facility->id]) }}" class="sp-btn sp-btn-secondary text-xs">
                    {{ __('schedules.actions.add') }}
                </a>
            </div>

            @if ($facility->schedules->isEmpty())
                <p class="text-sm sp-muted">{{ __('facilities.empty.no_schedules') }}</p>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="border-b sp-divider bg-[var(--surface-subtle)]">
                                <th class="px-3 py-2 font-semibold">{{ __('schedules.fields.day_of_week') }}</th>
                                <th class="px-3 py-2 font-semibold">{{ __('schedules.fields.status') }}</th>
                                <th class="px-3 py-2 font-semibold">{{ __('schedules.fields.operating_hours') }}</th>
                                <th class="px-3 py-2 font-semibold">{{ __('schedules.fields.peak_rule') }}</th>
                                <th class="px-3 py-2 font-semibold text-right">{{ __('schedules.fields.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y sp-divider">
                            @foreach ($facility->schedules as $schedule)
                                <tr>
                                    <td class="px-3 py-2.5 font-semibold">{{ __('schedules.days.' . $schedule->dayKey()) }}</td>
                                    <td class="px-3 py-2.5">
                                        <span class="sp-badge {{ $schedule->is_open ? 'sp-badge-success' : 'sp-badge-danger' }}">
                                            {{ $schedule->is_open ? __('schedules.badges.open') : __('schedules.badges.closed') }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-2.5 tabular-nums">
                                        {{ $schedule->is_open ? $schedule->formatTime($schedule->open_time) . ' - ' . $schedule->formatTime($schedule->close_time) : '-' }}
                                    </td>
                                    <td class="px-3 py-2.5 tabular-nums text-xs">
                                        @if ($schedule->is_open && $schedule->hasPeakPricing())
                                            <span class="sp-badge sp-badge-warning mr-1">{{ __('schedules.badges.peak_active') }}</span>
                                            {{ $schedule->formatTime($schedule->peak_start_time) }} - {{ $schedule->formatTime($schedule->peak_end_time) }}
                                            ({{ __('schedules.hints.peak_price_format', ['price' => number_format($schedule->peak_price_per_hour, 0, ',', '.')]) }})
                                        @else
                                            <span class="sp-muted">{{ __('schedules.hints.standard_only') }}</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-2.5 text-right">
                                        <a href="{{ route('schedules.edit', $schedule) }}" class="sp-link text-xs">
                                            {{ __('schedules.actions.edit') }}
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        {{-- Upcoming Maintenance Slots --}}
        <section class="sp-card p-6 space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 class="text-base font-bold">{{ __('schedules.maintenance.title') }}</h2>
                <a href="{{ route('maintenance-slots.create', ['facility_id' => $facility->id]) }}" class="sp-btn sp-btn-secondary text-xs">
                    {{ __('facilities.actions.add_maintenance') }}
                </a>
            </div>

            @forelse ($upcomingMaintenance as $block)
                <div class="sp-subtle-box p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-sm">
                    <div class="space-y-0.5">
                        <p class="font-semibold tabular-nums">
                            {{ $block->maintenance_date?->format('d M Y') }} &middot;
                            {{ $block->formatTime($block->start_time) }} - {{ $block->formatTime($block->end_time) }}
                        </p>
                        <p class="text-xs sp-muted">{{ $block->reason }}</p>
                    </div>
                    <a href="{{ route('maintenance-slots.edit', $block) }}" class="sp-link text-xs self-start sm:self-center">
                        {{ __('schedules.maintenance.actions.edit') }}
                    </a>
                </div>
            @empty
                <p class="text-sm sp-muted">{{ __('facilities.empty.no_maintenance') }}</p>
            @endforelse
        </section>
    </div>
</x-app-layout>
