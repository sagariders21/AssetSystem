<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $totalAssets = Asset::count();
        $activeAssets = Asset::where('status', 'active')->count();
        $maintenanceAssets = Asset::where('status', 'maintenance')->count();

        // Get recent activity logs based on user role
        $user = auth()->user();
        $recentActivities = [];

        if ($user->isStandardUser()) {
            // Standard users can only see activity logs for their assigned assets
            $assignedAssetIds = $user->assignedAssets()->pluck('id');
            $recentActivities = ActivityLog::where('model_type', 'App\Models\Asset')
                ->whereIn('model_id', $assignedAssetIds)
                ->with('user')
                ->latest()
                ->take(5)
                ->get();
        } else {
            // Admin and Developer can see all activity logs
            $recentActivities = ActivityLog::with('user')
                ->latest()
                ->take(5)
                ->get();
        }

        return view('home', compact('totalAssets', 'activeAssets', 'maintenanceAssets', 'recentActivities'));
    }
}
