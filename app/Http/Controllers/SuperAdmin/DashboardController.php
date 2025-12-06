<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Quote;
use App\Models\Source;
use App\Models\Category;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        // Hitung semua stats
        $stats = [
            'totalQuotes' => Quote::count(),
            'totalSources' => Source::count(),
            'totalCategories' => Category::count(),
            'pendingQuotes' => Quote::where('status', 'pending')->count(),
            'pendingSources' => Source::where('status', 'pending')->count(),
            'pendingCategories' => Category::where('status', 'pending')->count(),
        ];
        
        // Tambah user stats hanya untuk super admin
        if (auth()->user()->isSuperAdmin()) {
            $stats['totalUsers'] = User::count();
            $stats['activeUsers'] = User::whereNull('banned_at')->count();
            $stats['bannedUsers'] = User::whereNotNull('banned_at')->count();
        }
        
        // SELALU return ke superadmin.dashboard (view yang dynamic)
        return view('superadmin.dashboard', compact('stats'));
    }
}