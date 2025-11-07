<?php
// app/Http/Controllers/Admin/UserController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::withCount(['quotes' => function($query) {
                $query->where('status', 'approved');
            }])
            ->latest()
            ->paginate(20);

        return view('admin.users.index', compact('users'));
    }

    public function show(User $user)
    {
        $user->loadCount(['quotes', 'quotes as approved_quotes_count' => function($query) {
            $query->where('status', 'approved');
        }]);

        $quotes = $user->quotes()
            ->with(['source', 'category'])
            ->latest()
            ->paginate(10);

        return view('admin.users.show', compact('user', 'quotes'));
    }

public function updateRole(Request $request, User $user)
{
    // Prevent non-superadmin from modifying admin roles
    if (!$request->user()->isSuperAdmin() && in_array($request->role, ['admin', 'superadmin'])) {
        return back()->with('error', 'Only SuperAdmin can assign admin roles!');
    }

    // Prevent self-demotion
    if ($user->id === auth()->id() && !in_array($request->role, ['admin', 'superadmin'])) {
        return back()->with('error', 'You cannot remove your own admin privileges!');
    }

    $user->update(['role' => $request->role]);

    return back()->with('success', 'User role updated successfully!');
}

    public function ban(User $user)
    {
        // Prevent self-ban
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot ban yourself!');
        }

        $user->update(['banned_at' => now()]);

        return back()->with('success', 'User banned successfully!');
    }

    public function unban(User $user)
    {
        $user->update(['banned_at' => null]);

        return back()->with('success', 'User unbanned successfully!');
    }
}
?>