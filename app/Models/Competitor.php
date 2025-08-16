<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Competitor extends Model
{
    use HasFactory;

    protected $fillable = [
        'featuretool',
        'adcreativelibrary',
        'bigspysocialpeta',
        'adspypowersdspy',
        'markops',
        'status',
        'last_checked',
        // 'title',          
        // 'subtitle',      
    ];

    protected $casts = [
        'last_checked' => 'datetime',
    ];
}
