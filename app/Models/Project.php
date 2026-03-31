<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Project extends Model
{
    protected $fillable = ['title', 'slug', 'description', 'image', 'tech_stack', 'github_link', 'live_link', 'is_featured'];

    // Tech stack ko array mein convert karne ke liye
    protected $casts = [
        'tech_stack' => 'array',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($project) {
            $project->slug = Str::slug($project->title);
        });
    }
}
