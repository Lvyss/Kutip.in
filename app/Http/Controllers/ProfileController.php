<?php
// app/Http/Controllers/ProfileController.php

namespace App\Http\Controllers;

use App\Models\Quote;
use App\Models\Favorite;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    // ... method edit(), update(), destroy() dari Breeze tetap ada

    /**
     * Custom Profile Show Page
     */
    public function show()
    {
        $user = auth()->user();
        
        // Quotes yang sudah di-approve
        $approvedQuotes = Quote::where('user_id', $user->id)
            ->where('status', 'approved')
            ->with(['source', 'category'])
            ->latest()
            ->get();

        // Quotes pending
        $pendingQuotes = Quote::where('user_id', $user->id)
            ->where('status', 'pending')
            ->with(['source', 'category'])
            ->latest()
            ->get();

        // Favorite quotes
        $favoriteQuotes = Favorite::where('user_id', $user->id)
            ->with('quote.source', 'quote.category', 'quote.user')
            ->latest()
            ->get();

        // Stats
        $stats = [
            'approved_quotes' => $approvedQuotes->count(),
            'pending_quotes' => $pendingQuotes->count(),
            'total_quotes' => $approvedQuotes->count() + $pendingQuotes->count(),
            'favorite_quotes' => $favoriteQuotes->count(),
        ];

        return view('profile.show', compact(
            'user', 
            'approvedQuotes', 
            'pendingQuotes', 
            'favoriteQuotes',
            'stats'
        ));
    }
}
?>