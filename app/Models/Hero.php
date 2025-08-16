<?php
// app/Models/Hero.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hero extends Model
{
    use HasFactory;

    // Tell Laravel the correct table name
    protected $table = 'hero_sections';

    protected $fillable = [
        'image',
        'greetings',
        'title',
        'paragraph',
        'button_1_text',
        'button_1_url',
        'button_2_text',
        'button_2_url',
    ];
}