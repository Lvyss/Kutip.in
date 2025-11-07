<?php
// app/Http/Controllers/Admin/DashboardController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Quote;
use App\Models\User;
use App\Models\Source;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_quotes' => Quote::count(),
            'pending_quotes' => Quote::where('status', 'pending')->count(),
            'approved_quotes' => Quote::where('status', 'approved')->count(),
            'total_users' => User::count(),
            'total_sources' => Source::count(),
        ];

        $recentPendingQuotes = Quote::where('status', 'pending')
            ->with(['user', 'source', 'category'])
            ->latest()
            ->take(5)
            ->get();

        $recentUsers = User::latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentPendingQuotes', 'recentUsers'));
    }
}
?>