<?php
// app/Models/Like.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Like extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'quote_id'
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function quote()
    {
        return $this->belongsTo(Quote::class);
    }

    // Prevent duplicate likes
    public static function boot()
    {
        parent::boot();

        static::creating(function ($like) {
            // Check if like already exists
            $existingLike = static::where('user_id', $like->user_id)
                                ->where('quote_id', $like->quote_id)
                                ->first();
            
            if ($existingLike) {
                return false; // Cancel the creation
            }
        });
    }
}
?>