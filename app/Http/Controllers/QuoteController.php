<?php
// app/Http/Controllers/QuoteController.php

namespace App\Http\Controllers;

use App\Models\Quote;
use App\Models\Category;
use App\Models\Source;
use App\Models\Favorite;
use App\Models\Like;
use Illuminate\Http\Request;

class QuoteController extends Controller
{
public function explore(Request $request)
{
    $query = Quote::where('status', 'approved')
        ->with(['user', 'source', 'category']);

    // Search by quote content
    if ($request->has('search') && $request->search != '') {
        $searchTerm = $request->search;
        $query->where('content', 'LIKE', "%{$searchTerm}%");
    }

    // Filter by category
    if ($request->has('category') && $request->category != '') {
        $query->whereHas('category', function ($q) use ($request) {
            $q->where('slug', $request->category);
        });
    }

    // Filter by source type
    if ($request->has('source_type') && $request->source_type != '') {
        $query->whereHas('source', function ($q) use ($request) {
            $q->where('type', $request->source_type);
        });
    }

    $quotes = $query->latest()->paginate(12); // Increased to 12 for better grid
    $categories = Category::all();
    $sourceTypes = ['book', 'movie', 'anime', 'figure', 'comic'];

    return view('quotes.explore', compact('quotes', 'categories', 'sourceTypes'));
}


    public function create()
{
    $sources = Source::all();
    $categories = Category::all();
    
    return view('quotes.create', compact('sources', 'categories'));
}
    public function store(Request $request)
    {
        $request->validate([
            'content' => 'required|string|max:1000',
            'source_id' => 'required|exists:sources,id',
            'category_id' => 'required|exists:categories,id',
            'explanation' => 'nullable|string|max:500'
        ]);

        Quote::create([
            'content' => $request->content,
            'source_id' => $request->source_id,
            'category_id' => $request->category_id,
            'user_id' => auth()->id(),
            'explanation' => $request->explanation,
            'status' => 'pending'
        ]);

        return redirect()->route('profile.show')
            ->with('success', 'Kutipan berhasil dikirim! Menunggu persetujuan admin.');
    }

    public function like(Quote $quote)
    {
        $like = $quote->likes()->where('user_id', auth()->id())->first();

        if ($like) {
            $like->delete();
            $message = 'Quote unliked';
        } else {
            $quote->likes()->create(['user_id' => auth()->id()]);
            $message = 'Quote liked';
        }

        // Update likes count
        $quote->update([
            'likes_count' => $quote->likes()->count()
        ]);

        return response()->json([
            'message' => $message,
            'likes_count' => $quote->likes_count
        ]);
    }

    public function favorite(Quote $quote)
    {
        $favorite = $quote->favorites()->where('user_id', auth()->id())->first();

        if ($favorite) {
            $favorite->delete();
            $message = 'Quote removed from favorites';
        } else {
            $quote->favorites()->create(['user_id' => auth()->id()]);
            $message = 'Quote added to favorites';
        }

        return response()->json(['message' => $message]);
    }

    public function update(Request $request, Quote $quote)
{
    $request->validate([
        'content' => 'required|string|max:1000',
        'source_id' => 'required|exists:sources,id',
        'category_id' => 'required|exists:categories,id',
        'explanation' => 'nullable|string|max:500',
        'status' => 'required|in:pending,approved,rejected'
    ]);

    $quote->update($request->all());

    // Redirect based on status
    if ($quote->status === 'pending') {
        return redirect()->route('admin.quotes.pending')
            ->with('success', 'Quote updated successfully!');
    } elseif ($quote->status === 'approved') {
        return redirect()->route('admin.quotes.approved')
            ->with('success', 'Quote updated successfully!');
    } else {
        return redirect()->route('admin.quotes.rejected')
            ->with('success', 'Quote updated successfully!');
    }
}
}
?>