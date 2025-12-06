<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    // Show login form (untuk GET /login)
    public function showLogin()
    {
        // Jika sudah login, redirect ke dashboard sesuai role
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
        
        // Jika belum login, tampilkan form login biasa (untuk backup)
        // Bisa juga redirect ke welcome dengan modal parameter
        return redirect()->route('welcome');
    }

    // Login process (untuk POST /login)
// Login process (untuk POST /login)
public function login(Request $request)
{
    // Validasi
    $validator = Validator::make($request->all(), [
        'email' => 'required|email',
        'password' => 'required',
    ]);
    
    if ($validator->fails()) {
        // Jika request AJAX (dari modal)
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }
        // Jika request biasa
        return back()->withErrors($validator)->withInput();
    }
    
    $credentials = $request->only('email', 'password');
    
    // ========== TAMBAHKAN PENGE CEKAN BANNED DI SINI ==========
    // Cari user berdasarkan email
    $user = User::where('email', $credentials['email'])->first();
    
    // Cek jika user ditemukan dan akunnya banned
    if ($user && $user->isBanned()) {
        $errorResponse = [
            'email' => ['Akun Anda telah dibanned. Alasan: ' . ($user->ban_reason ?? 'Tidak ada alasan yang diberikan')],
        ];
        
        // Jika request AJAX
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => false,
                'errors' => $errorResponse
            ], 403); // HTTP 403 Forbidden
        }
        
        // Jika request biasa
        return back()->withErrors($errorResponse)->onlyInput('email');
    }
    // ========== END OF BANNED CHECK ==========
    
    if (Auth::attempt($credentials, $request->remember)) {
        $request->session()->regenerate();
        
        $user = Auth::user();
        
        // Jika request AJAX (dari modal)
        if ($request->expectsJson() || $request->ajax()) {
            // Tentukan redirect URL berdasarkan role
            $redirectUrl = '';
            if ($user->isSuperAdmin()) {
                $redirectUrl = route('superadmin.dashboard');
            } elseif ($user->isAdmin()) {
                $redirectUrl = route('admin.dashboard');
            } else {
                $redirectUrl = route('user.dashboard');
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Login successful!',
                'user' => [
                    'id' => $user->id,
                    'username' => $user->username,
                    'email' => $user->email,
                    'avatar_url' => $user->avatar_url,
                    'role' => $user->role,
                    'initial' => strtoupper(substr($user->username, 0, 1)),
                    'is_super_admin' => $user->isSuperAdmin(),
                    'is_admin' => $user->isAdmin(),
                    'is_user' => $user->isUser(),
                ],
                'redirect_url' => $redirectUrl // Kirim URL spesifik berdasarkan role
            ]);
        }
        
        // Redirect berdasarkan role (untuk form biasa)
        if ($user->isSuperAdmin()) {
            return redirect()->route('superadmin.dashboard');
        } elseif ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        } else {
            return redirect()->route('user.dashboard');
        }
    }
    
    // Jika gagal login
    $errorResponse = [
        'email' => ['Email atau password salah.'],
    ];
    
    // Jika request AJAX
    if ($request->expectsJson() || $request->ajax()) {
        return response()->json([
            'success' => false,
            'errors' => $errorResponse
        ], 401);
    }
    
    // Jika request biasa
    return back()->withErrors($errorResponse)->onlyInput('email');
}

    // Show register form (untuk GET /register)
    public function showRegister()
    {
        // Jika sudah login, redirect ke dashboard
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
        
        // Jika belum login, tampilkan form register biasa (untuk backup)
        return view('auth.register'); // Atau redirect()->route('welcome');
    }

    // Register process (untuk POST /register)
    public function register(Request $request)
    {
        // Validasi
        $validator = Validator::make($request->all(), [
            'username' => 'required|unique:users|min:3',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
        ]);
        
        if ($validator->fails()) {
            // Jika request AJAX
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }
            // Jika request biasa
            return back()->withErrors($validator)->withInput();
        }

        $user = User::create([
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user', // Default role
        ]);

        Auth::login($user);
        
        // Jika request AJAX
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Registration successful! Welcome to Kutipin!',
                'user' => [
                    'id' => $user->id,
                    'username' => $user->username,
                    'email' => $user->email,
                    'avatar_url' => $user->avatar_url,
                    'role' => $user->role,
                    'initial' => strtoupper(substr($user->username, 0, 1)),
                    'is_super_admin' => $user->isSuperAdmin(),
                    'is_admin' => $user->isAdmin(),
                    'is_user' => $user->isUser(),
                ],
                'redirect_url' => route('user.dashboard') // New user selalu ke user dashboard
            ]);
        }
        
        // Jika request biasa
        return redirect()->route('user.dashboard');
    }

    // Logout (untuk POST /logout)
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        // Jika request AJAX
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Logged out successfully!',
                'redirect_url' => route('welcome')
            ]);
        }
        
        // Jika request biasa
        return redirect('/');
    }
}