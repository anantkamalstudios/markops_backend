<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WhyUseOurApp extends Model
{
    use HasFactory;

    protected $table = 'why_use_our_apps';

    protected $fillable = [
        'type',
        'title',
        'image',
        'description',
        'icon',
    ];
}