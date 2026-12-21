<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): RedirectResponse
    {
        return redirect()->route($request->user()->dashboardRouteName());
    }

    public function admin(): View
    {
        // Only query real database records from users; venue and revenue figures belong to teammates' modules.
        $stats = [
            'total_active' => User::count(),
            'admins' => User::where('role', User::ROLE_ADMIN)->count(),
            'staff' => User::where('role', User::ROLE_STAFF)->count(),
            'customers' => User::where('role', User::ROLE_CUSTOMER)->count(),
            'archived' => User::onlyTrashed()->count(),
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
        return view('dashboards.staff', [
            'user' => $request->user(),
        ]);
    }

    public function customer(Request $request): View
    {
        return view('dashboards.customer', [
            'user' => $request->user(),
        ]);
    }
}
