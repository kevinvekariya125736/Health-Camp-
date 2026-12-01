<?php

namespace App\Http\Controllers;

use App\Models\CampCategory;
use App\Models\HealthCamp;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total' => HealthCamp::count(),
            'upcoming' => HealthCamp::where('status', 'Upcoming')->count(),
            'completed' => HealthCamp::where('status', 'Completed')->count(),
            'cancelled' => HealthCamp::where('status', 'Cancelled')->count(),
        ];

        $upcoming = HealthCamp::with('category')
            ->where('status', 'Upcoming')
            ->whereDate('camp_date', '>=', today())
            ->orderBy('camp_date')->take(5)->get();

        $categories = CampCategory::withCount('healthCamps')
            ->orderByDesc('health_camps_count')->get();

        return view('dashboard', compact('stats', 'upcoming', 'categories'));
    }
}
