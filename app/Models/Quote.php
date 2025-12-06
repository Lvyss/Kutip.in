<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quote extends Model
{
    protected $fillable = [
        'quote_text',
        'source_id',
        'category_id',
        'posted_by',
        'status',
    ];

    public function source()
    {
        return $this->belongsTo(Source::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function postedBy()
    {
        return $this->belongsTo(User::class, 'posted_by');
    }

    // TAMBAHKAN INI - Alias untuk user
    public function user()
    {
        return $this->belongsTo(User::class, 'posted_by');
    }

    public function collectedByUsers()
    {
        return $this->belongsToMany(User::class, 'user_quotes_collection', 'quote_id', 'user_id')
                    ->withTimestamps();
    }
}