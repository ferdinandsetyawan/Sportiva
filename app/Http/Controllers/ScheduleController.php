<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreScheduleRequest;
use App\Http\Requests\UpdateScheduleRequest;
use App\Models\Facility;
use App\Models\FacilitySchedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    public function index(Request $request): View
    {
        $facilityId = $request->integer('facility_id') ?: null;
        $dayOfWeek = $request->integer('day_of_week') ?: null;

        $query = FacilitySchedule::query()
            ->with('facility.category')
            ->whereHas('facility');

        if ($facilityId !== null) {
            $query->where('facility_id', $facilityId);
        }

        if ($dayOfWeek !== null && array_key_exists($dayOfWeek, Facility::DAY_KEYS)) {
            $query->where('day_of_week', $dayOfWeek);
        } else {
            $dayOfWeek = null;
        }

        $schedules = $query
            ->orderBy('facility_id')
            ->orderBy('day_of_week')
            ->paginate(14)
            ->withQueryString();

        return view('schedules.index', [
            'schedules' => $schedules,
            'facilities' => Facility::query()->orderBy('name')->get(),
            'dayKeys' => Facility::DAY_KEYS,
            'facilityId' => $facilityId,
            'dayOfWeek' => $dayOfWeek,
            'hasFilters' => $facilityId !== null || $dayOfWeek !== null,
        ]);
    }

    public function create(Request $request): View
    {
        return view('schedules.create', [
            'facilities' => Facility::query()->orderBy('name')->get(),
            'dayKeys' => Facility::DAY_KEYS,
            'selectedFacilityId' => $request->integer('facility_id') ?: null,
        ]);
    }

    public function store(StoreScheduleRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $isOpen = $request->boolean('is_open');
        $hasPeak = $isOpen
            && ! empty($validated['peak_start_time'])
            && ! empty($validated['peak_end_time'])
            && isset($validated['peak_price_per_hour']);

        FacilitySchedule::create([
            'facility_id' => $validated['facility_id'],
            'day_of_week' => $validated['day_of_week'],
            'is_open' => $isOpen,
            'open_time' => Facility::normalizeTime($validated['open_time']),
            'close_time' => Facility::normalizeTime($validated['close_time']),
            'peak_start_time' => $hasPeak ? Facility::normalizeTime($validated['peak_start_time']) : null,
            'peak_end_time' => $hasPeak ? Facility::normalizeTime($validated['peak_end_time']) : null,
            'peak_price_per_hour' => $hasPeak ? $validated['peak_price_per_hour'] : null,
        ]);

        return redirect()
            ->route('schedules.index')
            ->with('success', __('schedules.messages.created'));
    }

    public function edit(FacilitySchedule $schedule): View
    {
        return view('schedules.edit', [
            'schedule' => $schedule,
            'facilities' => Facility::query()->orderBy('name')->get(),
            'dayKeys' => Facility::DAY_KEYS,
        ]);
    }

    public function update(UpdateScheduleRequest $request, FacilitySchedule $schedule): RedirectResponse
    {
        $validated = $request->validated();
        $isOpen = $request->boolean('is_open');
        $hasPeak = $isOpen
            && ! empty($validated['peak_start_time'])
            && ! empty($validated['peak_end_time'])
            && isset($validated['peak_price_per_hour']);

        $schedule->update([
            'facility_id' => $validated['facility_id'],
            'day_of_week' => $validated['day_of_week'],
            'is_open' => $isOpen,
            'open_time' => Facility::normalizeTime($validated['open_time']),
            'close_time' => Facility::normalizeTime($validated['close_time']),
            'peak_start_time' => $hasPeak ? Facility::normalizeTime($validated['peak_start_time']) : null,
            'peak_end_time' => $hasPeak ? Facility::normalizeTime($validated['peak_end_time']) : null,
            'peak_price_per_hour' => $hasPeak ? $validated['peak_price_per_hour'] : null,
        ]);

        return redirect()
            ->route('schedules.index')
            ->with('success', __('schedules.messages.updated'));
    }

    public function destroy(FacilitySchedule $schedule): RedirectResponse
    {
        $schedule->delete();

        return redirect()
            ->route('schedules.index')
            ->with('success', __('schedules.messages.deleted'));
    }
}
