<?php
// app/Http/Controllers/Admin/SourceController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Source;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SourceController extends Controller
{
    public function index()
    {
        $sources = Source::withCount('quotes')
            ->latest()
            ->paginate(20);

        return view('admin.sources.index', compact('sources'));
    }

    public function create()
    {
        return view('admin.sources.create');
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

        $data = $request->all();

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('sources', 'public');
        }

        Source::create($data);

        return redirect()->route('admin.sources.index')
            ->with('success', 'Source created successfully!');
    }

    public function edit(Source $source)
    {
        return view('admin.sources.edit', compact('source'));
    }

    public function update(Request $request, Source $source)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:book,movie,anime,figure,comic',
            'description' => 'nullable|string',
            'author' => 'nullable|string|max:255',
            'year' => 'nullable|integer|min:1900|max:' . date('Y'),
            'cover_image' => 'nullable|image|max:2048'
        ]);

        $data = $request->all();

        if ($request->hasFile('cover_image')) {
            // Delete old cover
            if ($source->cover_image) {
                Storage::disk('public')->delete($source->cover_image);
            }
            $data['cover_image'] = $request->file('cover_image')->store('sources', 'public');
        }

        $source->update($data);

        return redirect()->route('admin.sources.index')
            ->with('success', 'Source updated successfully!');
    }

    public function destroy(Source $source)
    {
        // Delete cover image if exists
        if ($source->cover_image) {
            Storage::disk('public')->delete($source->cover_image);
        }

        $source->delete();

        return back()->with('success', 'Source deleted successfully!');
    }
}
?>