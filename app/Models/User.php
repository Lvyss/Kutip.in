<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'username',
        'email',
        'password',
        'role',
        'avatar_url',
        'bio',
        'banned_at',
        'ban_reason'
    ];

    protected $hidden = [
        'password',
        'remember_token', // Fixed: remember_token (bukan rememberToken)
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'banned_at' => 'datetime', // Tambah ini
        ];
    }

    // Relationships
    public function quotes()
    {
        return $this->hasMany(Quote::class, 'posted_by');
    }

    public function sources()
    {
        return $this->hasMany(Source::class, 'added_by');
    }

    public function categories()
    {
        return $this->hasMany(Category::class, 'added_by');
    }

    public function collectedQuotes()
    {
        return $this->belongsToMany(Quote::class, 'user_quotes_collection', 'user_id', 'quote_id')
                    ->withTimestamps();
    }

    // Role check methods
    public function isSuperAdmin()
    {
        return $this->role === 'super_admin';
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isUser()
    {
        return $this->role === 'user';
    }

    // ✅ TAMBAHIN METHOD BAN/UNBAN DI SINI:
    
    // Check if user is banned
    public function isBanned()
    {
        return !is_null($this->banned_at);
    }

    // Scope for active (not banned) users
    public function scopeActive($query)
    {
        return $query->whereNull('banned_at');
    }

    // Scope for banned users
    public function scopeBanned($query)
    {
        return $query->whereNotNull('banned_at');
    }

    // Ban user
    public function ban($reason = null)
    {
        $this->update([
            'banned_at' => now(),
            'ban_reason' => $reason
        ]);
    }

    // Unban user
    public function unban()
    {
        $this->update([
            'banned_at' => null,
            'ban_reason' => null
        ]);
    }

    // Get ban status with reason
    public function getBanStatusAttribute()
    {
        if ($this->isBanned()) {
            return [
                'status' => 'banned',
                'reason' => $this->ban_reason,
                'banned_at' => $this->banned_at->format('M d, Y H:i'),
                'banned_since' => $this->banned_at->diffForHumans()
            ];
        }
        
        return [
            'status' => 'active',
            'reason' => null,
            'banned_at' => null,
            'banned_since' => null
        ];
    }

    // Check if user can be banned (not self and not super admin)
    public function canBeBannedBy($admin)
    {
        // Cannot ban yourself
        if ($this->id == $admin->id) {
            return false;
        }
        
        // Super admin cannot ban another super admin
        if ($this->isSuperAdmin() && $admin->isSuperAdmin()) {
            return false;
        }
        
        // Only super admin can ban admins
        if ($this->isAdmin() && !$admin->isSuperAdmin()) {
            return false;
        }
        
        return true;
    }
}