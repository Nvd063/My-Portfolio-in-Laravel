<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Education extends Model
{
    use HasFactory;

    // Table name define kar dete hain kyunki plural 'education' hi rehta hai
    protected $table = 'education';

    protected $fillable = [
        'degree',
        'institution',
        'duration',
        'grade',
        'description',
        'order'
    ];
}