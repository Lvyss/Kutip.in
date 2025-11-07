<?php
// app/Models/Favorite.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Favorite extends Model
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

    // Prevent duplicate favorites
    public static function boot()
    {
        parent::boot();

        static::creating(function ($favorite) {
            $existingFavorite = static::where('user_id', $favorite->user_id)
                                    ->where('quote_id', $favorite->quote_id)
                                    ->first();
            
            if ($existingFavorite) {
                return false;
            }
        });
    }
}
?>