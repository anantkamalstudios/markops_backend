<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Auth;

class CampaignPlanner extends Controller
{
    public function index(){
        return view('campaignPlanner.index');
    }
    public function audiencetargeting(){
        return view('campaignPlanner.audience-targeting');
    }
    public function performanceBenchmarks(){
        return view('campaignPlanner.performanceBenchmarks');
    }
}
