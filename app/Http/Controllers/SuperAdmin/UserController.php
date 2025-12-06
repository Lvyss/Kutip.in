<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $perPage = request('per_page', 20);
        
        $users = User::withCount('quotes')
            ->when(request('search'), function($query, $search) {
                $query->where('username', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
            })
            ->when(request('role'), function($query, $role) {
                $query->where('role', $role);
            })
            ->when(request('status'), function($query, $status) {
                if ($status == 'banned') {
                    $query->whereNotNull('banned_at');
                } elseif ($status == 'active') {
                    $query->whereNull('banned_at');
                }
            })
            ->when(request('sort'), function($query, $sort) {
                switch($sort) {
                    case 'oldest':
                        $query->orderBy('created_at', 'asc');
                        break;
                    case 'name_asc':
                        $query->orderBy('username', 'asc');
                        break;
                    case 'name_desc':
                        $query->orderBy('username', 'desc');
                        break;
                    default: // newest
                        $query->orderBy('created_at', 'desc');
                }
            }, function($query) {
                $query->orderBy('created_at', 'desc');
            })
            ->paginate($perPage);
        
        // Counts
        $totalUsers = User::count();
        $activeUsers = User::whereNull('banned_at')->count();
        $bannedUsers = User::whereNotNull('banned_at')->count();
        $regularUsers = User::where('role', 'user')->whereNull('banned_at')->count();
        $adminUsers = User::where('role', 'admin')->whereNull('banned_at')->count();
        $superAdminUsers = User::where('role', 'super_admin')->whereNull('banned_at')->count();
        
        return view('superadmin.users', compact(
            'users',
            'totalUsers',
            'activeUsers',
            'bannedUsers',
            'regularUsers',
            'adminUsers',
            'superAdminUsers',
            'perPage'
        ));
    }
    
    public function updateRole(Request $request, $id)
    {
        // Prevent self role change
        if ($id == auth()->id()) {
            return back()->with('error', 'You cannot change your own role!');
        }
        
        $request->validate([
            'role' => 'required|in:user,admin,super_admin'
        ]);
        
        $user = User::findOrFail($id);
        
        // Cannot change role of banned user
        if ($user->isBanned()) {
            return back()->with('error', 'Cannot change role of banned user! Unban them first.');
        }
        
        $user->role = $request->role;
        $user->save();
        
        return back()->with('success', "{$user->username}'s role updated to {$request->role}!");
    }
    
    public function banUser(Request $request, $id)
    {
        // Prevent self ban
        if ($id == auth()->id()) {
            return back()->with('error', 'You cannot ban yourself!');
        }
        
        $request->validate([
            'ban_reason' => 'nullable|string|max:500'
        ]);
        
        $user = User::findOrFail($id);
        
        // Cannot ban other super admins
        if ($user->role == 'super_admin' && $user->id != auth()->id()) {
            return back()->with('error', 'Cannot ban another super admin!');
        }
        
        $user->ban($request->ban_reason);
        
        return back()->with('success', "User '{$user->username}' has been banned!");
    }
    
    public function unbanUser($id)
    {
        $user = User::findOrFail($id);
        
        if (!$user->isBanned()) {
            return back()->with('error', 'User is not banned!');
        }
        
        $user->unban();
        
        return back()->with('success', "User '{$user->username}' has been unbanned!");
    }
    
    public function show($id)
    {
        $user = User::with(['quotes' => function($query) {
            $query->latest()->take(10);
        }])->withCount('quotes')->findOrFail($id);
        
        return view('superadmin.users-show', compact('user'));
    }
}