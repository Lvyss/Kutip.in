<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Source extends Model
{
    protected $fillable = [
        'title',
        'type',
        'description',
        'cover_image_url',
        'added_by',
        'status',
    ];

    public function addedBy()
    {
        return $this->belongsTo(User::class, 'added_by');
    }

public function quotes()
{
    return $this->hasMany(Quote::class);
}

public function user()
{
    return $this->belongsTo(User::class, 'added_by');
}
}