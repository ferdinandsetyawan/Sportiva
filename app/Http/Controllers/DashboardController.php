<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Facility;
use App\Models\FacilitySchedule;
use App\Models\Feedback;
use App\Models\MaintenanceSlot;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): RedirectResponse
    {
        return redirect()->route($request->user()->dashboardRouteName());
    }

    public function admin(): View
    {
        $stats = [
            'total_active' => User::count(),
            'admins' => User::where('role', User::ROLE_ADMIN)->count(),
            'staff' => User::where('role', User::ROLE_STAFF)->count(),
            'customers' => User::where('role', User::ROLE_CUSTOMER)->count(),
            'archived' => User::onlyTrashed()->count(),
            'active_facilities' => Schema::hasTable('facilities')
                ? Facility::where('is_active', true)->count()
                : 0,
            'active_categories' => Schema::hasTable('categories')
                ? Category::where('is_active', true)->count()
                : 0,
            'pending_feedback' => Schema::hasTable('feedback')
                ? Feedback::where('status', 'pending')->count()
                : 0,
        ];

        $recentUsers = User::query()
            ->latest()
            ->take(5)
            ->get(['id', 'name', 'email', 'phone', 'role', 'created_at']);

        return view('dashboards.admin', [
            'stats' => $stats,
            'recentUsers' => $recentUsers,
        ]);
    }

    public function staff(Request $request): View
    {
        $today = now()->toDateString();

        $opsStats = [
            'active_facilities' => Schema::hasTable('facilities')
                ? Facility::where('is_active', true)->count()
                : 0,
            'open_schedules' => Schema::hasTable('facility_schedules')
                ? FacilitySchedule::where('is_open', true)->count()
                : 0,
            'upcoming_maintenance' => Schema::hasTable('maintenance_slots')
                ? MaintenanceSlot::whereDate('maintenance_date', '>=', $today)->count()
                : 0,
        ];

        $upcomingMaintenance = Schema::hasTable('maintenance_slots')
            ? MaintenanceSlot::query()
                ->with('facility')
                ->whereDate('maintenance_date', '>=', $today)
                ->orderBy('maintenance_date')
                ->orderBy('start_time')
                ->take(5)
                ->get()
            : collect();

        return view('dashboards.staff', [
            'user' => $request->user(),
            'opsStats' => $opsStats,
            'upcomingMaintenance' => $upcomingMaintenance,
        ]);
    }

    public function customer(Request $request): View
    {
        $user = $request->user();

        $featuredFacilities = Schema::hasTable('facilities')
            ? Facility::query()
                ->where('is_active', true)
                ->with(['category', 'schedules'])
                ->orderBy('price_per_hour')
                ->take(4)
                ->get()
            : collect();

        $myFeedbackCount = Schema::hasTable('feedback')
            ? Feedback::where('user_id', $user->id)->count()
            : 0;

        $activeFacilityCount = Schema::hasTable('facilities')
            ? Facility::where('is_active', true)->count()
            : 0;

        return view('dashboards.customer', [
            'user' => $user,
            'featuredFacilities' => $featuredFacilities,
            'myFeedbackCount' => $myFeedbackCount,
            'activeFacilityCount' => $activeFacilityCount,
        ]);
    }
}
