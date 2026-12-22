<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMaintenanceSlotRequest;
use App\Http\Requests\UpdateMaintenanceSlotRequest;
use App\Models\Facility;
use App\Models\MaintenanceSlot;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MaintenanceSlotController extends Controller
{
    public function index(Request $request): View
    {
        $facilityId = $request->integer('facility_id') ?: null;
        $scope = $request->query('scope') === 'all' ? 'all' : 'upcoming';
        $date = trim((string) $request->query('date', ''));

        $query = MaintenanceSlot::query()
            ->with(['facility.category', 'creator'])
            ->whereHas('facility');

        if ($facilityId !== null) {
            $query->where('facility_id', $facilityId);
        }

        if ($date !== '') {
            $query->whereDate('maintenance_date', $date);
        } elseif ($scope === 'upcoming') {
            $query->whereDate('maintenance_date', '>=', now()->toDateString());
        }

        $slots = $query
            ->orderBy('maintenance_date')
            ->orderBy('start_time')
            ->paginate(10)
            ->withQueryString();

        return view('maintenance-slots.index', [
            'slots' => $slots,
            'facilities' => Facility::query()->orderBy('name')->get(),
            'facilityId' => $facilityId,
            'scope' => $scope,
            'date' => $date,
            'hasFilters' => $facilityId !== null || $date !== '' || $scope === 'all',
        ]);
    }

    public function create(Request $request): View
    {
        return view('maintenance-slots.create', [
            'facilities' => Facility::query()->orderBy('name')->get(),
            'selectedFacilityId' => $request->integer('facility_id') ?: null,
        ]);
    }

    public function store(StoreMaintenanceSlotRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        MaintenanceSlot::create([
            'facility_id' => $validated['facility_id'],
            'maintenance_date' => $validated['maintenance_date'],
            'start_time' => Facility::normalizeTime($validated['start_time']),
            'end_time' => Facility::normalizeTime($validated['end_time']),
            'reason' => $validated['reason'],
            'created_by' => $request->user()?->id,
        ]);

        return redirect()
            ->route('maintenance-slots.index')
            ->with('success', __('schedules.maintenance.messages.created'));
    }

    public function edit(MaintenanceSlot $maintenanceSlot): View
    {
        return view('maintenance-slots.edit', [
            'maintenanceSlot' => $maintenanceSlot,
            'facilities' => Facility::query()->orderBy('name')->get(),
        ]);
    }

    public function update(UpdateMaintenanceSlotRequest $request, MaintenanceSlot $maintenanceSlot): RedirectResponse
    {
        $validated = $request->validated();

        $maintenanceSlot->update([
            'facility_id' => $validated['facility_id'],
            'maintenance_date' => $validated['maintenance_date'],
            'start_time' => Facility::normalizeTime($validated['start_time']),
            'end_time' => Facility::normalizeTime($validated['end_time']),
            'reason' => $validated['reason'],
        ]);

        return redirect()
            ->route('maintenance-slots.index')
            ->with('success', __('schedules.maintenance.messages.updated'));
    }

    public function destroy(MaintenanceSlot $maintenanceSlot): RedirectResponse
    {
        $maintenanceSlot->delete();

        return redirect()
            ->route('maintenance-slots.index')
            ->with('success', __('schedules.maintenance.messages.deleted'));
    }
}
