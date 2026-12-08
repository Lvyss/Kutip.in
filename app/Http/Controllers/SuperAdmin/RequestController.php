<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Quote;
use App\Models\Source;
use App\Models\User;
use App\Models\Category;
use Illuminate\Http\Request;
use Cloudinary\Cloudinary;

class RequestController extends Controller
{
    // Valid types constant
    private $validTypes = ['book', 'movie', 'series', 'anime', 'figure', 'game'];
    
    // Tampilkan semua requests dari user
    public function requests()
    {
        return view('superadmin.requests', [
            'quotes' => Quote::where('status', 'pending')->with('postedBy')->get(),
            'sources' => Source::where('status', 'pending')->with('addedBy')->get(),
            'categories' => Category::where('status', 'pending')->with('addedBy')->get(),
        ]);
    }
    
    // Approve request
    public function approve($type, $id)
    {
        $model = $this->getModel($type);
        $item = $model::find($id);
        $item->status = 'approved';
        $item->save();
        
        return back()->with('success', 'Approved!');
    }
    
    // Reject request
    public function reject($type, $id)
    {
        $model = $this->getModel($type);
        $item = $model::find($id);
        $item->status = 'rejected';
        $item->save();
        
        return back()->with('success', 'Rejected!');
    }
    
    // CRUD Quotes
    public function quotes()
    {
        // Get per_page from request, default 20
        $perPage = request('per_page', 20);
        
        $quotes = Quote::with(['postedBy', 'source', 'category'])
            ->when(request('search'), function($query, $search) {
                $query->where('quote_text', 'like', "%{$search}%")
                      ->orWhereHas('postedBy', function($q) use ($search) {
                          $q->where('username', 'like', "%{$search}%");
                      })
                      ->orWhereHas('source', function($q) use ($search) {
                          $q->where('title', 'like', "%{$search}%");
                      });
            })
            ->when(request('status'), function($query, $status) {
                $query->where('status', $status);
            })
            ->when(request('category'), function($query, $categoryId) {
                $query->where('category_id', $categoryId);
            })
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
        
        // Counts
        $totalQuotes = Quote::count();
        $approvedCount = Quote::where('status', 'approved')->count();
        $pendingCount = Quote::where('status', 'pending')->count();
        $rejectedCount = Quote::where('status', 'rejected')->count();
        
        $sources = Source::where('status', 'approved')->get();
        $categories = Category::where('status', 'approved')->get();
        $users = User::all();
        
        return view('superadmin.quotes', compact(
            'quotes', 
            'sources', 
            'categories', 
            'users',
            'totalQuotes',
            'approvedCount',
            'pendingCount',
            'rejectedCount',
            'perPage'
        ));
    }
    
    public function storeQuote(Request $request)
    {
        $request->validate([
            'quote_text' => 'required|string|max:1000',
            'source_id' => 'nullable|exists:sources,id',
            'category_id' => 'nullable|exists:categories,id',
            'status' => 'required|in:pending,approved,rejected',
            'posted_by' => 'required|exists:users,id'
        ]);
        
        Quote::create([
            'quote_text' => $request->quote_text,
            'source_id' => $request->source_id,
            'category_id' => $request->category_id,
            'posted_by' => $request->posted_by,
            'status' => $request->status
        ]);
        
        return back()->with('success', 'Quote created!');
    }
    
    // Edit Quote
    public function editQuote($id)
    {
        $quote = Quote::with(['source', 'category'])->findOrFail($id);
        $sources = Source::where('status', 'approved')->get();
        $categories = Category::where('status', 'approved')->get();
        
        return view('superadmin.quotes-edit', compact('quote', 'sources', 'categories'));
    }

    // Update Quote
    public function updateQuote(Request $request, $id)
    {
        $quote = Quote::findOrFail($id);
        
        $request->validate([
            'quote_text' => 'required|string|max:1000',
            'source_id' => 'nullable|exists:sources,id',
            'category_id' => 'nullable|exists:categories,id',
            'status' => 'required|in:pending,approved,rejected'
        ]);
        
        // Hanya update field yang diisi
        $updateData = [
            'quote_text' => $request->quote_text,
            'status' => $request->status
        ];
        
        // Tambahkan source_id hanya jika diisi
        if ($request->filled('source_id')) {
            $updateData['source_id'] = $request->source_id;
        }
        
        // Tambahkan category_id hanya jika diisi
        if ($request->filled('category_id')) {
            $updateData['category_id'] = $request->category_id;
        }
        
        $quote->update($updateData);
        return back()->with('success', 'Quote updated successfully!');
    }

    public function deleteQuote($id)
    {
        Quote::find($id)->delete();
        return back()->with('success', 'Quote deleted!');
    }
    
    // CRUD Sources
    public function sources()
    {
        $perPage = request('per_page', 20);
        
        $sources = Source::with(['addedBy'])
            ->when(request('search'), function($query, $search) {
                $query->where('title', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%");
            })
            ->when(request('type'), function($query, $type) {
                $query->where('type', $type);
            })
            ->when(request('status'), function($query, $status) {
                $query->where('status', $status);
            })
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
        
        // Counts
        $totalSources = Source::count();
        $approvedCount = Source::where('status', 'approved')->count();
        $pendingCount = Source::where('status', 'pending')->count();
        $rejectedCount = Source::where('status', 'rejected')->count();
        
        // Type counts dengan types baru
        $typeCounts = [];
        foreach ($this->validTypes as $type) {
            $typeCounts[$type] = Source::where('type', $type)->count();
        }
        
        $users = User::all();
        
        return view('superadmin.sources', compact(
            'sources',
            'users',
            'totalSources',
            'approvedCount',
            'pendingCount',
            'rejectedCount',
            'typeCounts',
            'perPage'
        ));
    }
    
public function storeSource(Request $request)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'type' => 'required|in:' . implode(',', $this->validTypes),
        'description' => 'nullable|string|max:2000',
        'cover_image' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:5120',
        'cover_image_url' => 'nullable|string',
        'status' => 'required|in:pending,approved,rejected',
        'added_by' => 'required|exists:users,id'
    ]);
    
    $data = [
        'title' => $request->title,
        'type' => $request->type,
        'description' => $request->description,
        'added_by' => $request->added_by,
        'status' => $request->status
    ];
    
    // Handle file upload to Cloudinary
    if ($request->hasFile('cover_image')) {
        // Setup Cloudinary
        $cloudinary = new Cloudinary([
            'cloud' => [
                'cloud_name' => env('CLOUDINARY_CLOUD_NAME'),
                'api_key'    => env('CLOUDINARY_API_KEY'),
                'api_secret' => env('CLOUDINARY_API_SECRET'),
            ],
            'url' => [
                'secure' => true
            ]
        ]);
        
        // Upload ke Cloudinary - INI YANG BERBEDA
        $uploadResult = $cloudinary->uploadApi()->upload(
            $request->file('cover_image')->getRealPath(),
            [
                'folder' => 'sources',
                'public_id' => 'source_' . time() . '_' . uniqid(),
            ]
        );
        
        $data['cover_image_url'] = $uploadResult['secure_url'];
    } elseif ($request->filled('cover_image_url')) {
        $data['cover_image_url'] = $request->cover_image_url;
    }
    
    Source::create($data);
    
    return back()->with('success', 'Source created successfully!');
}
    
    public function editSource($id)
    {
        $source = Source::with(['addedBy', 'quotes.postedBy'])
            ->withCount('quotes')
            ->findOrFail($id);
        
        $users = User::all();
        
        return view('superadmin.sources-edit', compact('source', 'users'));
    }
    
public function updateSource(Request $request, $id)
{
    $source = Source::findOrFail($id);
    
    $request->validate([
        'title' => 'required|string|max:255',
        'type' => 'required|in:' . implode(',', $this->validTypes),
        'description' => 'nullable|string|max:2000',
        'cover_image' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:5120',
        'cover_image_url' => 'nullable|string',
        'status' => 'required|in:pending,approved,rejected'
    ]);
    
    $updateData = [
        'title' => $request->title,
        'type' => $request->type,
        'description' => $request->description,
        'status' => $request->status
    ];
    
    // Handle file upload to Cloudinary
    if ($request->hasFile('cover_image')) {
        // Setup Cloudinary
        $cloudinary = new Cloudinary([
            'cloud' => [
                'cloud_name' => env('CLOUDINARY_CLOUD_NAME'),
                'api_key'    => env('CLOUDINARY_API_KEY'),
                'api_secret' => env('CLOUDINARY_API_SECRET'),
            ],
            'url' => [
                'secure' => true
            ]
        ]);
        
        // Hapus gambar lama dari Cloudinary jika ada
        if ($source->cover_image_url) {
            try {
                // Extract public_id dari URL Cloudinary
                $urlParts = parse_url($source->cover_image_url);
                $path = pathinfo($urlParts['path']);
                $publicId = $path['filename'];
                
                // Jika ada folder di URL
                if (strpos($urlParts['path'], 'sources/') !== false) {
                    $publicId = 'sources/' . $path['filename'];
                }
                
                $cloudinary->uploadApi()->destroy($publicId);
            } catch (\Exception $e) {
                // Log error tapi lanjutkan
                \Log::error('Failed to delete Cloudinary image: ' . $e->getMessage());
            }
        }
        
        // Upload gambar baru ke Cloudinary
        $uploadResult = $cloudinary->uploadApi()->upload(
            $request->file('cover_image')->getRealPath(),
            [
                'folder' => 'sources',
                'public_id' => 'source_' . time() . '_' . uniqid(),
            ]
        );
        
        $updateData['cover_image_url'] = $uploadResult['secure_url'];
    } elseif ($request->filled('cover_image_url')) {
        $updateData['cover_image_url'] = $request->cover_image_url;
    }
    
    $source->update($updateData);
    
    return back()->with('success', 'Source updated successfully!');
}
    
public function deleteSource($id)
{
    $source = Source::findOrFail($id);
    
    // Cek jika source punya quotes
    if ($source->quotes()->count() > 0) {
        return back()->with('error', 'Cannot delete source that has quotes!');
    }
    
    // Delete image from Cloudinary if exists
    if ($source->cover_image_url) {
        try {
            // Setup Cloudinary
            $cloudinary = new Cloudinary([
                'cloud' => [
                    'cloud_name' => env('CLOUDINARY_CLOUD_NAME'),
                    'api_key'    => env('CLOUDINARY_API_KEY'),
                    'api_secret' => env('CLOUDINARY_API_SECRET'),
                ],
                'url' => [
                    'secure' => true
                ]
            ]);
            
            // Extract public_id dari URL Cloudinary
            $urlParts = parse_url($source->cover_image_url);
            $path = pathinfo($urlParts['path']);
            $publicId = $path['filename'];
            
            // Jika ada folder di URL
            if (strpos($urlParts['path'], 'sources/') !== false) {
                $publicId = 'sources/' . $path['filename'];
            }
            
            $cloudinary->uploadApi()->destroy($publicId);
        } catch (\Exception $e) {
            \Log::error('Failed to delete Cloudinary image: ' . $e->getMessage());
        }
    }
    
    $source->delete();
    return back()->with('success', 'Source deleted successfully!');
}

    // CRUD Categories
    public function categories()
    {
        $perPage = request('per_page', 20);
        
        $categories = Category::with(['addedBy'])
            ->withCount('quotes')
            ->when(request('search'), function($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('slug', 'like', "%{$search}%");
            })
            ->when(request('status'), function($query, $status) {
                $query->where('status', $status);
            })
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
        
        // Counts
        $totalCategories = Category::count();
        $approvedCount = Category::where('status', 'approved')->count();
        $pendingCount = Category::where('status', 'pending')->count();
        $rejectedCount = Category::where('status', 'rejected')->count();
        
        return view('superadmin.categories', compact(
            'categories',
            'totalCategories',
            'approvedCount',
            'pendingCount',
            'rejectedCount',
            'perPage'
        ));
    }

    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:categories,name',
            'status' => 'required|in:pending,approved,rejected'
        ]);
        
        Category::create([
            'name' => $request->name,
            'slug' => \Illuminate\Support\Str::slug($request->name),
            'added_by' => auth()->id(),
            'status' => $request->status
        ]);
        
        return back()->with('success', 'Category created successfully!');
    }

    // Tambahkan method update untuk quick status
    public function updateCategory(Request $request, $id)
    {
        $category = Category::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:100',
            'status' => 'required|in:pending,approved,rejected'
        ]);
        
        $category->update([
            'name' => $request->name,
            'status' => $request->status
        ]);
        
        return back()->with('success', 'Category updated successfully!');
    }

    public function deleteCategory($id)
    {
        $category = Category::findOrFail($id);
        
        // Cek jika category punya quotes
        if ($category->quotes()->count() > 0) {
            return back()->with('error', 'Cannot delete category that has quotes!');
        }
        
        $category->delete();
        return back()->with('success', 'Category deleted successfully!');
    }

    public function editCategory($id)
    {
        $category = Category::with(['addedBy'])
            ->withCount('quotes')
            ->findOrFail($id);
        
        return view('superadmin.categories-edit', compact('category'));
    }
    
    // Helper
    private function getModel($type)
    {
        return match($type) {
            'quote' => Quote::class,
            'source' => Source::class,
            'category' => Category::class,
        };
    }
    
    // Get valid types for views
    public function getValidTypes()
    {
        return $this->validTypes;
    }
}