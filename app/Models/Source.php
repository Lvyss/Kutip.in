<?php
// app/Models/Source.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Source extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'type',
        'description',
        'author',
        'year',
        'cover_image'
    ];

    protected $casts = [
        'year' => 'integer'
    ];

    // Relationships
    public function quotes()
    {
        return $this->hasMany(Quote::class);
    }

    // Scopes
    public function scopeBooks($query)
    {
        return $query->where('type', 'book');
    }

    public function scopeMovies($query)
    {
        return $query->where('type', 'movie');
    }

    public function scopeAnime($query)
    {
        return $query->where('type', 'anime');
    }

    // Helper methods
    public function getQuotesCount()
    {
        return $this->quotes()->where('status', 'approved')->count();
    }

    public function getCoverUrl()
    {
        return $this->cover_image 
            ? asset('storage/' . $this->cover_image)
            : asset('images/default-cover.png');
    }
}
?>