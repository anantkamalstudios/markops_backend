<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Auth;

class CampaignController extends Controller
{
    public function campaign_list(){
        return view('campaign.campaign_list');
    }
    public function performance_metrics(){
        return view('campaign.performance_metrics');
    }
    public function adCreativeGallery(){
        return view('campaign.adCreativeGallery');
    }
    public function conversionfunnel(){
        return view('campaign.conversionfunnel');
    }
    public function budgetUtilization(){
        return view('campaign.budgetUtilization');
    }
}
