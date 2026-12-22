<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Facility;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $categoryId = $request->integer('category_id') ?: null;
        $location = trim((string) $request->query('location', ''));
        $minPrice = $request->query('min_price');
        $maxPrice = $request->query('max_price');
        $dayOfWeek = $request->integer('day_of_week') ?: null;
        $operatingHour = trim((string) $request->query('operating_hour', ''));

        $baseQuery = Facility::query()
            ->where('is_active', true)
            ->whereHas('category', fn ($q) => $q->where('is_active', true));

        $locations = (clone $baseQuery)
            ->pluck('location')
            ->filter()
            ->unique()
            ->sort()
            ->values();

        $facilitySuggestions = (clone $baseQuery)
            ->orderBy('name')
            ->get(['name', 'location']);

        $query = (clone $baseQuery)->with(['category', 'schedules']);

        if ($search !== '') {
            $query->where(function ($builder) use ($search): void {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($categoryId !== null) {
            $query->where('category_id', $categoryId);
        }

        if ($location !== '') {
            $query->where('location', $location);
        }

        if (is_numeric($minPrice) && (int) $minPrice >= 0) {
            $query->where('price_per_hour', '>=', (int) $minPrice);
        } else {
            $minPrice = '';
        }

        if (is_numeric($maxPrice) && (int) $maxPrice >= 0) {
            $query->where('price_per_hour', '<=', (int) $maxPrice);
        } else {
            $maxPrice = '';
        }

        $validDay = $dayOfWeek !== null && array_key_exists($dayOfWeek, Facility::DAY_KEYS);
        $validHour = preg_match('/^\d{2}:\d{2}$/', $operatingHour) === 1;

        if ($validDay || $validHour) {
            $query->whereHas('schedules', function ($scheduleQuery) use ($validDay, $dayOfWeek, $validHour, $operatingHour): void {
                $scheduleQuery->where('is_open', true);

                if ($validDay) {
                    $scheduleQuery->where('day_of_week', $dayOfWeek);
                }

                if ($validHour) {
                    $hourNorm = Facility::normalizeTime($operatingHour);
                    $scheduleQuery->where('open_time', '<=', $hourNorm)
                        ->where('close_time', '>', $hourNorm);
                }
            });
        }

        $facilities = $query
            ->orderBy('name')
            ->paginate(9)
            ->withQueryString();

        return view('customer.facilities.index', [
            'facilities' => $facilities,
            'facilitySuggestions' => $facilitySuggestions,
            'categories' => Category::query()->where('is_active', true)->orderBy('name')->get(),
            'locations' => $locations,
            'dayKeys' => Facility::DAY_KEYS,
            'search' => $search,
            'categoryId' => $categoryId,
            'location' => $location,
            'minPrice' => $minPrice,
            'maxPrice' => $maxPrice,
            'dayOfWeek' => $validDay ? $dayOfWeek : null,
            'operatingHour' => $validHour ? $operatingHour : '',
            'hasFilters' => $search !== ''
                || $categoryId !== null
                || $location !== ''
                || $minPrice !== ''
                || $maxPrice !== ''
                || $validDay
                || $validHour,
        ]);
    }

    public function show(Request $request, Facility $facility): View|RedirectResponse
    {
        if (! $facility->is_active || ! $facility->category || ! $facility->category->is_active) {
            abort(404);
        }

        $facility->load(['category', 'schedules']);

        $today = now()->toDateString();
        $rawDate = trim((string) $request->query('date', ''));
        $selectedDate = $today;

        if ($rawDate !== '') {
            try {
                $parsed = Carbon::createFromFormat('Y-m-d', $rawDate);

                if ($parsed !== false && $parsed->format('Y-m-d') === $rawDate) {
                    if ($parsed->toDateString() < $today) {
                        return redirect()
                            ->route('customer.facilities.show', $facility)
                            ->with('warning', __('facilities.customer.past_date_blocked'));
                    }

                    $selectedDate = $parsed->toDateString();
                }
            } catch (\Throwable) {
                $selectedDate = $today;
            }
        }

        $slots = $facility->getSlotsForDate($selectedDate);
        $upcomingSlots = $slots->where('status', '!=', 'past')->values();
        $pastCount = $slots->where('status', 'past')->count();

        return view('customer.facilities.show', [
            'facility' => $facility,
            'selectedDate' => $selectedDate,
            'minDate' => $today,
            'slots' => $slots,
            'upcomingSlots' => $upcomingSlots,
            'pastCount' => $pastCount,
            'availableCount' => $upcomingSlots->where('status', 'available')->count(),
            'maintenanceCount' => $upcomingSlots->where('status', 'maintenance')->count(),
            'minSlotPrice' => $upcomingSlots->min('price'),
            'maxSlotPrice' => $upcomingSlots->max('price'),
        ]);
    }
}
