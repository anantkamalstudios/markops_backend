<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HowItWork extends Model
{
    protected $table = 'how_it_works';

    protected $fillable = [
        'type',      // 'heading' or 'step'
        'title',     // for heading: the main heading; for step: step title
        'paragraph', // only for step
        'position',  // only for step (1, 2, 3)
    ];
}