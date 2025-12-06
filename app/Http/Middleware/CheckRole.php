<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();
        
        // User hanya bisa akses user routes
        if ($user->role === 'user' && $role === 'user') {
            return $next($request);
        }

        // Admin bisa akses admin routes saja
        if ($user->role === 'admin' && $role === 'admin') {
            return $next($request);
        }

        // Super admin hanya bisa akses super_admin routes saja
        if ($user->role === 'super_admin' && $role === 'super_admin') {
            return $next($request);
        }

        // Jika tidak authorized, redirect ke dashboard sesuai role
        return $this->redirectToDashboard($user->role);
    }

    protected function redirectToDashboard($role)
    {
        switch ($role) {
            case 'super_admin':
                return redirect()->route('superadmin.dashboard');
            case 'admin':
                return redirect()->route('admin.dashboard');
            case 'user':
                return redirect()->route('user.dashboard');
            default:
                return redirect()->route('welcome');
        }
    }
}