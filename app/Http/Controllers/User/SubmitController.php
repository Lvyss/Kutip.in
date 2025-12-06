<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Quote;
use App\Models\Source;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class SubmitController extends Controller
{
    public function submitQuote(Request $request)
    {
        // Konversi string 'true'/'false' ke boolean untuk validasi
        $newSource = $request->new_source === 'true';
        $newCategory = $request->new_category === 'true';
        
        // Rules untuk validasi
        $rules = [
            'quote_text' => 'required|string|min:10|max:500',
        ];
        
        // Rules untuk source
        if ($newSource) {
            $rules['new_source_title'] = 'required|string|max:255';
            $rules['new_source_type'] = 'required|in:book,movie,series,manga,figure,game,other';
            $rules['new_source_description'] = 'nullable|string|max:1000';
            $rules['new_source_cover'] = 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048';
        } else {
            $rules['source_id'] = 'required|exists:sources,id';
        }
        
        // Rules untuk category
        if ($newCategory) {
            $rules['new_category_name'] = 'required|string|max:100';
        } else {
            $rules['category_id'] = 'required|exists:categories,id';
        }
        
        $request->validate($rules);
        
        // Debug log untuk melihat data
        \Log::info('Submit Quote Data:', [
            'new_source' => $request->new_source,
            'new_source_bool' => $newSource,
            'new_category' => $request->new_category,
            'new_category_bool' => $newCategory,
            'source_id' => $request->source_id,
            'category_id' => $request->category_id,
        ]);

        // Handle new source if needed
        if ($newSource) {
            $coverUrl = null;
            
            // Handle image upload
            if ($request->hasFile('new_source_cover')) {
                $path = $request->file('new_source_cover')->store('sources', 'public');
                $coverUrl = Storage::url($path);
            }
            
            $source = Source::create([
                'title' => $request->new_source_title,
                'type' => $request->new_source_type,
                'description' => $request->new_source_description,
                'cover_image_url' => $coverUrl,
                'added_by' => auth()->id(),
                'status' => 'pending',
            ]);
            $source_id = $source->id;
        } else {
            $source_id = $request->source_id;
        }

        // Handle new category if needed
        if ($newCategory) {
            $category = Category::create([
                'name' => $request->new_category_name,
                'slug' => Str::slug($request->new_category_name),
                'added_by' => auth()->id(),
                'status' => 'pending',
            ]);
            $category_id = $category->id;
        } else {
            $category_id = $request->category_id;
        }

        // Create quote
        Quote::create([
            'quote_text' => $request->quote_text,
            'source_id' => $source_id,
            'category_id' => $category_id,
            'posted_by' => auth()->id(),
            'status' => 'pending',
        ]);

        return redirect()->route('user.dashboard')
            ->with('success', 'Quote submitted successfully! Waiting for admin approval.');
    }

    // Submit new source only (with image upload)
    public function submitSource(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:book,movie,series,manga,figure,game,other',
            'description' => 'nullable|string|max:1000',
            'cover' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $coverUrl = null;
        
        // Handle image upload
        if ($request->hasFile('cover')) {
            $path = $request->file('cover')->store('sources', 'public');
            $coverUrl = Storage::url($path);
        }

        Source::create([
            'title' => $request->title,
            'type' => $request->type,
            'description' => $request->description,
            'cover_image_url' => $coverUrl,
            'added_by' => auth()->id(),
            'status' => 'pending',
        ]);

        return back()->with('success', 'Source submitted successfully! Waiting for admin approval.');
    }

    // Submit new category only
    public function submitCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:categories,name',
        ]);

        Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'added_by' => auth()->id(),
            'status' => 'pending',
        ]);

        return back()->with('success', 'Category submitted successfully! Waiting for admin approval.');
    }
}