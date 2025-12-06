<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Quote;
use App\Models\Source;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * WELCOME PAGE - Untuk guest (belum login)
     */
    public function welcome(Request $request)
    {

        // ✅ TAMBAH CHECK JIKA SUDAH LOGIN
    if (Auth::check()) {
        $user = Auth::user();
        if ($user->isSuperAdmin()) {
            return redirect()->route('superadmin.dashboard');
        } elseif ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        } else {
            return redirect()->route('user.dashboard');
        }
    }

        $query = Quote::where('status', 'approved')
            ->with(['source', 'category', 'postedBy']);
        
        // Search by quote text
        if ($request->has('search') && $request->search != '') {
            $query->where(function($q) use ($request) {
                $q->where('quote_text', 'like', '%' . $request->search . '%')
                  ->orWhereHas('source', function($sq) use ($request) {
                      $sq->where('title', 'like', '%' . $request->search . '%');
                  })
                  ->orWhereHas('postedBy', function($pq) use ($request) {
                      $pq->where('username', 'like', '%' . $request->search . '%');
                  });
            });
        }
        
        // Filter by source type
        if ($request->has('source_type') && $request->source_type != '') {
            $query->whereHas('source', function($q) use ($request) {
                $q->where('type', $request->source_type);
            });
        }
        
        // Filter by category
        if ($request->has('category') && $request->category != '') {
            $query->whereHas('category', function($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }
        
        // Untuk welcome page, ambil lebih banyak quotes (misal 15)
        $quotes = $query->inRandomOrder()->paginate(15);
        
        // Get all categories for dropdown
        $categories = Category::where('status', 'approved')->get();
        
        // Hitung total quotes untuk display
        $totalQuotes = Quote::where('status', 'approved')->count();
        $totalCategories = $categories->count();
        
        return view('welcome', compact('quotes', 'categories', 'totalQuotes', 'totalCategories'));
    }

public function dashboard(Request $request)
{
    $query = Quote::where('status', 'approved')
        ->with(['source', 'category', 'postedBy']);
    
    // Search by quote text
    if ($request->has('search') && $request->search != '') {
        $query->where(function($q) use ($request) {
            $q->where('quote_text', 'like', '%' . $request->search . '%')
              ->orWhereHas('source', function($sq) use ($request) {
                  $sq->where('title', 'like', '%' . $request->search . '%');
              })
              ->orWhereHas('postedBy', function($pq) use ($request) {
                  $pq->where('username', 'like', '%' . $request->search . '%');
              });
        });
    }
    
    // Filter by source type
    if ($request->has('source_type') && $request->source_type != '') {
        $query->whereHas('source', function($q) use ($request) {
            $q->where('type', $request->source_type);
        });
    }
    
    // Filter by category
    if ($request->has('category') && $request->category != '') {
        $query->whereHas('category', function($q) use ($request) {
            $q->where('slug', $request->category);
        });
    }
    
    $quotes = $query->inRandomOrder()->paginate(10);
    
    $stats = [
        'my_quotes' => Quote::where('posted_by', auth()->id())->count(),
        'approved_quotes' => Quote::where('posted_by', auth()->id())->where('status', 'approved')->count(),
        'pending_quotes' => Quote::where('posted_by', auth()->id())->where('status', 'pending')->count(),
    ];
    
    // Get all categories for dropdown
    $categories = Category::where('status', 'approved')->get();
    
    return view('user.dashboard', compact('quotes', 'stats', 'categories'));
}



 public function explore()
    {
        // Ambil categories untuk grid
        $categories = Category::where('status', 'approved')
            ->withCount(['quotes' => function($q) {
                $q->where('status', 'approved');
            }])
            ->orderBy('name')
            ->get();
        
        // Sources type dengan warna untuk fallback jika gambar belum ada
        $sourceTypes = [
            [
                'value' => 'book', 
                'icon' => 'fas fa-book', 
                'label' => 'Book',
                'color' => 'bg-gradient-to-br from-blue-500 to-indigo-600'
            ],
            [
                'value' => 'movie', 
                'icon' => 'fas fa-film', 
                'label' => 'Movie',
                'color' => 'bg-gradient-to-br from-red-500 to-pink-600'
            ],
            [
                'value' => 'series', 
                'icon' => 'fas fa-tv', 
                'label' => 'Series',
                'color' => 'bg-gradient-to-br from-purple-500 to-violet-600'
            ],
            [
                'value' => 'anime', 
                'icon' => 'fas fa-book-open', 
                'label' => 'Anime',
                'color' => 'bg-gradient-to-br from-rose-500 to-red-600'
            ],
            [
                'value' => 'figure', 
                'icon' => 'fas fa-user-tie', 
                'label' => 'Figure',
                'color' => 'bg-gradient-to-br from-emerald-500 to-green-600'
            ],
            [
                'value' => 'game', 
                'icon' => 'fas fa-gamepad', 
                'label' => 'Game',
                'color' => 'bg-gradient-to-br from-amber-500 to-orange-600'
            ],
        ];
        
        return view('user.explore', compact('categories', 'sourceTypes'));
    }

 public function exploreByType($type)
    {
        $validTypes = ['book', 'movie', 'series', 'anime', 'figure', 'game'];
        if (!in_array($type, $validTypes)) {
            abort(404);
        }
        
        // Query quotes
        $quotes = Quote::where('status', 'approved')
            ->whereHas('source', function($q) use ($type) {
                $q->where('type', $type);
            })
            ->with(['source', 'category', 'postedBy'])
            ->latest()
            ->paginate(12);
        
        // Type configurations
        $typeConfigs = [
            'book' => [
                'label' => 'Book',
                'icon' => 'fas fa-book',
                'color' => 'bg-gradient-to-r from-blue-600 to-indigo-700',
                'description' => 'Books are portals to new worlds. Explore ancient history, dive into thrilling adventures, or unlock the secrets of science and philosophy with every page.'
            ],
            'movie' => [
                'label' => 'Movie',
                'icon' => 'fas fa-film',
                'color' => 'bg-gradient-to-r from-red-600 to-rose-700',
                'description' => 'Movies capture life\'s moments in frames of emotion. Experience epic stories, heartfelt dramas, and cinematic masterpieces.'
            ],
            'series' => [
                'label' => 'Series',
                'icon' => 'fas fa-tv',
                'color' => 'bg-gradient-to-r from-purple-600 to-violet-700',
                'description' => 'Series unfold stories across seasons, building characters and worlds that feel like home. Binge-worthy narratives that keep you coming back.'
            ],
            'anime' => [
                'label' => 'Anime',
                'icon' => 'fas fa-book-open',
                'color' => 'bg-gradient-to-r from-rose-600 to-red-700',
                'description' => 'Anime and anime blend art with storytelling. Enter worlds of fantasy, action, romance, and adventure through beautifully illustrated panels.'
            ],
            'figure' => [
                'label' => 'Figure',
                'icon' => 'fas fa-user-tie',
                'color' => 'bg-gradient-to-r from-emerald-600 to-green-700',
                'description' => 'Historical and influential figures share wisdom through their words. Learn from leaders, thinkers, and innovators who shaped our world.'
            ],
            'game' => [
                'label' => 'Game',
                'icon' => 'fas fa-gamepad',
                'color' => 'bg-gradient-to-r from-amber-600 to-orange-700',
                'description' => 'Games are interactive stories where choices matter. Explore virtual worlds, solve puzzles, and experience narratives that put you in control.'
            ],
        ];
        
        $config = $typeConfigs[$type] ?? [
            'label' => ucfirst($type),
            'icon' => 'fas fa-question',
            'color' => 'bg-gradient-to-r from-gray-600 to-gray-700',
            'description' => 'Explore quotes from various sources in this category.'
        ];
        
        // Get top categories for this type
        $topCategories = Category::where('status', 'approved')
            ->whereHas('quotes', function($q) use ($type) {
                $q->where('status', 'approved')
                  ->whereHas('source', function($sq) use ($type) {
                      $sq->where('type', $type);
                  });
            })
            ->withCount(['quotes' => function($q) use ($type) {
                $q->where('status', 'approved')
                  ->whereHas('source', function($sq) use ($type) {
                      $sq->where('type', $type);
                  });
            }])
            ->orderBy('quotes_count', 'desc')
            ->limit(5)
            ->get();
        
        // Get related types (exclude current)
        $relatedTypes = array_filter($typeConfigs, function($key) use ($type) {
            return $key !== $type;
        }, ARRAY_FILTER_USE_KEY);
        
        return view('user.explore-filtered', [
            'quotes' => $quotes,
            'filterType' => 'type',
            'filterValue' => $type,
            'filterLabel' => $config['label'],
            'pageTitle' => $config['label'] . " Quotes",
            'typeIcon' => $config['icon'],
            'typeColor' => $config['color'],
            'typeDescription' => $config['description'],
            'topCategories' => $topCategories,
            'relatedTypes' => array_slice($relatedTypes, 0, 3), // hanya 3 related
        ]);
    }

    // EXPLORE BY CATEGORY (diupdate dengan random color)
    public function exploreByCategory($slug)
    {
        $category = Category::where('slug', $slug)
            ->where('status', 'approved')
            ->firstOrFail();
        
        $quotes = Quote::where('status', 'approved')
            ->where('category_id', $category->id)
            ->with(['source', 'category', 'postedBy'])
            ->latest()
            ->paginate(12);
        
        // Random colors untuk category
        $categoryColors = [
            'bg-gradient-to-br from-green-500 to-emerald-600',
            'bg-gradient-to-br from-blue-500 to-cyan-600',
            'bg-gradient-to-br from-purple-500 to-violet-600',
            'bg-gradient-to-br from-rose-500 to-pink-600',
            'bg-gradient-to-br from-amber-500 to-orange-600',
            'bg-gradient-to-br from-indigo-500 to-blue-600',
            'bg-gradient-to-br from-teal-500 to-green-600',
            'bg-gradient-to-br from-fuchsia-500 to-purple-600',
        ];
        
        // Pilih warna berdasarkan hash dari slug (agar konsisten)
        $colorIndex = crc32($slug) % count($categoryColors);
        $categoryColor = $categoryColors[$colorIndex];
        
        return view('user.explore-filtered', [
            'quotes' => $quotes,
            'filterType' => 'category',
            'filterValue' => $slug,
            'filterLabel' => $category->name,
            'pageTitle' => $category->name . " Quotes",
            'categoryColor' => $categoryColor,
        ]);
    }
public function submit(Request $request)
{
    $approved_categories = Category::where('status', 'approved')->get();
    $approved_sources = Source::where('status', 'approved')->get();
    
    // Ambil source_id dari URL parameter (kalau ada)
    $prefilled_source_id = $request->get('source_id');
    
    return view('user.submit', compact('approved_categories', 'approved_sources', 'prefilled_source_id'));
}

public function profile(Request $request)
    {
        $user = auth()->user();
        
        $query = Quote::where('posted_by', $user->id)
            ->with(['source', 'category']);
        
        // Filter by status
        if ($request->has('status') && $request->status != 'all') {
            $query->where('status', $request->status);
        }
        
        $my_quotes = $query->latest()->paginate(10);
            
        return view('user.profile', compact('user', 'my_quotes'));
    }

    // Edit Profile Page
    public function editProfile()
    {
        $user = auth()->user();
        return view('user.profile-edit', compact('user'));
    }

    // Update Profile
public function updateProfile(Request $request)
{
    $user = auth()->user();
    
    $validator = Validator::make($request->all(), [
        'username' => 'required|string|max:50|unique:users,username,' . $user->id,
        'email' => 'required|email|unique:users,email,' . $user->id,
        'bio' => 'nullable|string|max:500',
        'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ], [
        'username.unique' => 'Username sudah digunakan',
        'email.unique' => 'Email sudah digunakan',
        'avatar.max' => 'Ukuran avatar maksimal 2MB',
    ]);
    
    if ($validator->fails()) {
        return redirect()->back()
            ->withErrors($validator)
            ->withInput();
    }
    
    $data = [
        'username' => $request->username,
        'email' => $request->email,
        'bio' => $request->bio,
    ];
    
    // Handle avatar upload - SAMA SEPERTI SOURCE
    if ($request->hasFile('avatar')) {
        // Delete old avatar if exists
        if ($user->avatar_url) {
            // Hapus file dari storage
            $oldPath = str_replace('/storage/', '', $user->avatar_url);
            Storage::disk('public')->delete($oldPath);
        }
        
        // Simpan file baru
        $path = $request->file('avatar')->store('avatars', 'public');
        $data['avatar_url'] = Storage::url($path); // Akan menghasilkan: /storage/avatars/filename.png
    }
    
    $user->update($data);
    
    return redirect()->route('user.profile')
        ->with('success', 'Profil berhasil diperbarui!');
}

    // Update Password
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
        ]);
        
        $user = auth()->user();
        
        // Check current password
        if (!Hash::check($request->current_password, $user->password)) {
            return redirect()->back()
                ->with('error', 'Password saat ini salah');
        }
        
        // Update password
        $user->update([
            'password' => Hash::make($request->new_password)
        ]);
        
        return redirect()->route('user.profile')
            ->with('success', 'Password berhasil diubah!');
    }

    // View other user's profile
    public function showProfile($id)
    {
        $user = User::findOrFail($id);
        $quotes = Quote::where('posted_by', $user->id)
            ->where('status', 'approved')
            ->with(['source', 'category'])
            ->latest()
            ->paginate(10);
            
        return view('user.profile-show', compact('user', 'quotes'));
    }

    // Source detail page
    public function sourceDetail($id)
    {
        $source = Source::where('status', 'approved')
            ->with(['addedBy', 'quotes' => function($q) {
                $q->where('status', 'approved')->with('postedBy');
            }])
            ->findOrFail($id);
            
        return view('user.source-detail', compact('source'));
    }
    
    // Delete My Quote (if pending)
    public function deleteQuote($id)
    {
        $quote = Quote::where('id', $id)
            ->where('posted_by', auth()->id())
            ->firstOrFail();
            
        // Only allow deletion if pending or rejected
        if (!in_array($quote->status, ['pending', 'rejected'])) {
            return redirect()->back()
                ->with('error', 'Hanya kutipan dengan status pending atau rejected yang bisa dihapus');
        }
        
        $quote->delete();
        
        return redirect()->route('user.profile')
            ->with('success', 'Kutipan berhasil dihapus');
    }
    
    // Edit My Quote (if pending)
    public function editQuote($id)
    {
        $quote = Quote::where('id', $id)
            ->where('posted_by', auth()->id())
            ->where('status', 'pending')
            ->with(['source', 'category'])
            ->firstOrFail();
            
        $approved_categories = Category::where('status', 'approved')->get();
        $approved_sources = Source::where('status', 'approved')->get();
        
        return view('user.quote-edit', compact('quote', 'approved_categories', 'approved_sources'));
    }
    
    // Update Quote
    public function updateQuote(Request $request, $id)
    {
        $quote = Quote::where('id', $id)
            ->where('posted_by', auth()->id())
            ->where('status', 'pending')
            ->firstOrFail();
            
        $request->validate([
            'quote_text' => 'required|string|max:1000',
            'source_id' => 'required|exists:sources,id',
            'category_id' => 'required|exists:categories,id',
        ]);
        
        $quote->update([
            'quote_text' => $request->quote_text,
            'source_id' => $request->source_id,
            'category_id' => $request->category_id,
        ]);
        
        return redirect()->route('user.profile')
            ->with('success', 'Kutipan berhasil diperbarui!');
    }
}