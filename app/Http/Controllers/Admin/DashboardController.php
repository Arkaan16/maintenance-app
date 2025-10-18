<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Asset;
use App\Models\User;
use App\Models\Category;
use App\Models\Location;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function index()
    {
        $totalAssets = Asset::count();
        $totalUsers = User::count();
        $totalCategories = Category::count();
        $totalLocations = Location::count();
        
        $assetsByStatus = Asset::with('status')->selectRaw('status_id, COUNT(*) as count')
            ->groupBy('status_id')
            ->with('status')
            ->get();
        
        return view('admin.dashboard', compact('totalAssets', 'totalUsers', 'totalCategories', 'totalLocations', 'assetsByStatus'));
    }
}
