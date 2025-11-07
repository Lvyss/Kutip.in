<?php
// app/Http/Controllers/HomeController.php

namespace App\Http\Controllers;

use App\Models\Quote;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Trending Quotes (paling banyak likes dalam 7 hari terakhir)
        $trendingQuotes = Quote::where('status', 'approved')
            ->withCount(['likes' => function ($query) {
                $query->where('created_at', '>=', now()->subDays(7));
            }])
            ->orderBy('likes_count', 'desc')
            ->take(10)
            ->get();

        // Kutipan Terbaru
        $recentQuotes = Quote::where('status', 'approved')
            ->with(['user', 'source', 'category'])
            ->latest()
            ->take(10)
            ->get();

        // Quote of the Day (random quote yang approved)
        $quoteOfTheDay = Quote::where('status', 'approved')
            ->inRandomOrder()
            ->first();

        // Kategori Populer
        $popularCategories = Category::withCount('quotes')
            ->orderBy('quotes_count', 'desc')
            ->take(8)
            ->get();

        return view('home', compact(
            'trendingQuotes', 
            'recentQuotes', 
            'quoteOfTheDay', 
            'popularCategories'
        ));
    }
}
?>