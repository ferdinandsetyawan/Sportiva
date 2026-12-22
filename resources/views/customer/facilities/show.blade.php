<x-app-layout :title="$facility->name">
    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div class="space-y-1">
                <h1 class="sp-display text-3xl sm:text-4xl font-extrabold uppercase text-[var(--ink-primary)]">{{ $facility->name }}</h1>
                <p class="text-sm sp-muted">{{ __('facilities.customer.detail_subtitle') }}</p>
            </div>
            <a href="{{ route('customer.facilities.index') }}" class="sp-btn sp-btn-secondary">
                {{ __('facilities.customer.back_to_catalog') }}
            </a>
        </div>
    </x-slot>

    <div class="space-y-6">
        {{-- Facility Overview --}}
        <section class="sp-card p-6 grid grid-cols-1 md:grid-cols-12 gap-6">
            <div class="md:col-span-5">
                @if ($facility->photoUrl())
                    <img
                        src="{{ $facility->photoUrl() }}"
                        alt="{{ $facility->name }}"
                        width="640"
                        height="420"
                        class="w-full h-64 rounded-lg object-cover border sp-divider"
                    >
                @else
                    <div class="w-full h-64 rounded-lg sp-subtle-box flex items-center justify-center text-sm sp-muted">
                        {{ __('facilities.hints.no_photo') }}
                    </div>
                @endif
            </div>

            <div class="md:col-span-7 space-y-4">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="sp-badge sp-badge-accent">{{ $facility->category?->name ?? '-' }}</span>
                    <span class="sp-badge">{{ $facility->location }}</span>
                </div>

                <div class="space-y-1">
                    <p class="text-xs font-semibold sp-muted">{{ __('facilities.fields.price_per_hour') }}</p>
                    <p class="text-2xl font-bold tabular-nums">
                        Rp {{ number_format($facility->price_per_hour, 0, ',', '.') }}
                        <span class="text-sm font-normal sp-muted">{{ __('facilities.hints.per_hour') }}</span>
                    </p>
                </div>

                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
                    <div class="sp-subtle-box p-3">
                        <dt class="text-xs font-semibold sp-muted">{{ __('facilities.fields.capacity') }}</dt>
                        <dd class="mt-0.5 font-semibold">
                            {{ $facility->capacity ? __('facilities.hints.capacity_unit', ['count' => $facility->capacity]) : '-' }}
                        </dd>
                    </div>
                    <div class="sp-subtle-box p-3">
                        <dt class="text-xs font-semibold sp-muted">{{ __('facilities.fields.address') }}</dt>
                        <dd class="mt-0.5 text-xs">{{ $facility->address ?: $facility->location }}</dd>
                    </div>
                </dl>

                @if ($facility->description)
                    <p class="text-sm sp-muted leading-relaxed">{{ $facility->description }}</p>
                @endif
            </div>
        </section>

        {{-- Daily Slot Availability (powered by Facility::getSlotsForDate() Collection) --}}
        <section class="sp-card p-6 space-y-5" aria-labelledby="availability-heading">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div class="space-y-1">
                    <h2 id="availability-heading" class="text-lg font-bold">{{ __('facilities.customer.availability_title') }}</h2>
                    <div class="flex flex-wrap gap-2 text-xs">
                        <span class="sp-badge sp-badge-success">
                            {{ __('facilities.customer.summary_available', ['count' => $availableCount]) }}
                        </span>
                        <span class="sp-badge sp-badge-danger">
                            {{ __('facilities.customer.summary_maintenance', ['count' => $maintenanceCount]) }}
                        </span>
                        @if ($pastCount > 0)
                            <span class="sp-badge">
                                {{ __('facilities.customer.summary_past', ['count' => $pastCount]) }}
                            </span>
                        @endif
                    </div>
                </div>

                <form method="GET" action="{{ route('customer.facilities.show', $facility) }}" class="flex flex-wrap items-end gap-2">
                    <div>
                        <label for="date" class="sp-label">{{ __('facilities.customer.select_date_label') }}</label>
                        <input
                            id="date"
                            type="date"
                            name="date"
                            value="{{ $selectedDate }}"
                            min="{{ $minDate }}"
                            onchange="this.form.submit()"
                            class="sp-input"
                        >
                    </div>
                </form>
            </div>

            @if ($slots->isEmpty())
                <div class="sp-subtle-box p-6 text-center space-y-1" role="status">
                    <p class="font-semibold text-sm">{{ __('facilities.customer.day_closed_title') }}</p>
                    <p class="text-xs sp-muted">{{ __('facilities.customer.day_closed_desc') }}</p>
                </div>
            @elseif ($upcomingSlots->isEmpty())
                <div class="sp-subtle-box p-6 text-center space-y-3" role="status">
                    <div class="space-y-1">
                        <p class="font-semibold text-sm">{{ __('facilities.customer.all_slots_passed_title') }}</p>
                        <p class="text-xs sp-muted">{{ __('facilities.customer.all_slots_passed_desc') }}</p>
                    </div>
                    <a
                        href="{{ route('customer.facilities.show', ['facility' => $facility, 'date' => \Carbon\Carbon::parse($selectedDate)->addDay()->toDateString()]) }}"
                        class="sp-btn sp-btn-primary"
                    >
                        {{ __('facilities.customer.check_tomorrow') }}
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                    @foreach ($upcomingSlots as $slot)
                        <div class="sp-subtle-box p-4 flex flex-col justify-between gap-2 {{ $slot['status'] === 'maintenance' ? 'opacity-80' : '' }}">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="font-bold text-sm tabular-nums">{{ $slot['label'] }}</span>
                                <span class="sp-badge {{ $slot['status'] === 'available' ? 'sp-badge-success' : 'sp-badge-danger' }}">
                                    {{ $slot['status'] === 'available' ? __('facilities.customer.slot_available') : __('facilities.customer.slot_maintenance') }}
                                </span>
                            </div>

                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="text-sm font-semibold tabular-nums">
                                    Rp {{ number_format($slot['price'], 0, ',', '.') }}
                                </span>
                                @if ($slot['is_peak'])
                                    <span class="sp-badge sp-badge-warning">{{ __('facilities.customer.slot_peak') }}</span>
                                @else
                                    <span class="sp-badge">{{ __('facilities.customer.slot_normal') }}</span>
                                @endif
                            </div>

                            @if ($slot['status'] === 'maintenance' && $slot['maintenance_reason'])
                                <p class="text-xs sp-muted">{{ $slot['maintenance_reason'] }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>

                {{-- TODO (Orang 3): Ganti tautan ini ke halaman form Booking & Midtrans Snap dengan parameter facility_id, date, start_time, end_time. --}}
                <div class="pt-4 border-t sp-divider flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    @if ($availableCount > 0)
                        <p class="text-xs sp-muted">{{ __('facilities.customer.booking_hook_note') }}</p>
                        <a href="{{ route('modules.show', ['module' => 'bookings']) }}" class="sp-btn sp-btn-primary shrink-0">
                            {{ __('facilities.actions.proceed_booking') }}
                        </a>
                    @else
                        <p class="text-xs sp-muted">{{ __('facilities.customer.no_available_slots_note') }}</p>
                    @endif
                </div>
            @endif
        </section>

        {{-- Weekly Schedule & Peak Pricing --}}
        <section class="sp-card p-6 space-y-4">
            <h2 class="text-base font-bold">{{ __('facilities.customer.weekly_schedule_title') }}</h2>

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
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
