<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CompareBenchmark extends Controller
{
    public function liveAds()
    {
        return view('compareBenchmark.liveAds');
    }
    public function adHistory()
    {
        return view('compareBenchmark.adHistory');
    }
    public function campaigncomparison()
    {
        return view('compareBenchmark.campaigncomparison');
    }
    
}
