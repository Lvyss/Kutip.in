<?php
// app/Http/Controllers/SourceController.php

namespace App\Http\Controllers;

use App\Models\Source;
use App\Models\Quote;
use Illuminate\Http\Request;

class SourceController extends Controller
{
    public function show(Source $source)
    {
        $quotes = $source->quotes()
            ->where('status', 'approved')
            ->with(['user', 'category'])
            ->latest()
            ->paginate(20);

        return view('sources.show', compact('source', 'quotes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:book,movie,anime,figure,comic',
            'description' => 'nullable|string',
            'author' => 'nullable|string|max:255',
            'year' => 'nullable|integer|min:1900|max:' . date('Y'),
            'cover_image' => 'nullable|image|max:2048'
        ]);

        $source = Source::create($request->all());

        return response()->json([
            'success' => true,
            'source' => $source,
            'message' => 'Source created successfully!'
        ]);
    }
}
?>