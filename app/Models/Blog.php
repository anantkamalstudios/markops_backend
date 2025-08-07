<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    use HasFactory;

    protected $table = 'blogs';  
    protected $fillable = [
        'image',
        'title',
        'tag',
        'author',    
        'published_at',  
    ];

    protected $dates = ['published_at'];
    protected $casts = [
    'published_at' => 'datetime',
];


}