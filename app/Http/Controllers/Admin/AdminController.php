<?php
// app/Http/Controllers/Admin/AdminController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Manage admins - show all admins and users
     */
    public function manageAdmins()
    {
        // Check if user is superadmin
        if (!auth()->user()->isSuperAdmin()) {
            abort(403, 'Only SuperAdmin can manage administrators.');
        }

        $admins = User::whereIn('role', ['admin', 'superadmin'])
            ->latest()
            ->get();

        $regularUsers = User::where('role', 'user')
            ->latest()
            ->get();

        return view('admin.super.admins', compact('admins', 'regularUsers'));
    }

    /**
     * Promote user to admin
     */
    public function promoteToAdmin(Request $request, User $user)
    {
        // Check if user is superadmin
        if (!auth()->user()->isSuperAdmin()) {
            abort(403, 'Only SuperAdmin can promote users to admin.');
        }

        $request->validate([
            'role' => 'required|in:admin,superadmin'
        ]);

        // Prevent modifying yourself
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot modify your own role!');
        }

        $user->update(['role' => $request->role]);

        return back()->with('success', "User {$user->name} promoted to {$request->role} successfully!");
    }

    /**
     * Demote admin to regular user
     */
    public function demoteAdmin(User $user)
    {
        // Check if user is superadmin
        if (!auth()->user()->isSuperAdmin()) {
            abort(403, 'Only SuperAdmin can demote administrators.');
        }

        // Prevent modifying yourself
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot demote yourself!');
        }

        $user->update(['role' => 'user']);

        return back()->with('success', "Admin {$user->name} demoted to regular user successfully!");
    }

    /**
     * System settings page
     */
}
?>