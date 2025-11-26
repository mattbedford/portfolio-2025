<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'description',
        'body',
        'image',
        'url',
        'technologies',
        'featured',
        'sort_order',
        'published_at',
    ];

    protected $casts = [
        'technologies' => 'array',
        'featured' => 'boolean',
        'published_at' => 'datetime',
    ];
}
