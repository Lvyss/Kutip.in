<?php
// app/Models/Category.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug'
    ];

    // Relationships
    public function quotes()
    {
        return $this->hasMany(Quote::class);
    }

    // Automatic slug generation
    public static function boot()
    {
        parent::boot();

        static::creating(function ($category) {
            if (empty($category->slug)) {
                $category->slug = \Illuminate\Support\Str::slug($category->name);
            }
        });
    }

    // Helper methods
    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function getQuotesCount()
    {
        return $this->quotes()->where('status', 'approved')->count();
    }
}
?>