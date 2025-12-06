<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Quote;
use App\Models\Source;
use App\Models\Category;

class ShareAdminData
{
    public function handle(Request $request, Closure $next)
    {
        if (auth()->check() && in_array(auth()->user()->role, ['super_admin', 'admin'])) {
            $pendingCount = Quote::where('status', 'pending')->count()
                          + Source::where('status', 'pending')->count()
                          + Category::where('status', 'pending')->count();
            
            view()->share('pendingCount', $pendingCount);
        }
        
        return $next($request);
    }
}