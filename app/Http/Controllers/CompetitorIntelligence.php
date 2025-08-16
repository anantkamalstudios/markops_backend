<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CompetitorIntelligence extends Controller
{
    public function overview()
    {
        return view('competitorIntelligence.overview');
    }
    public function platformwise()
    {
        return view('competitorIntelligence.platformwise');
    }
    public function competitorAdCreatives()
    {
        return view('competitorIntelligence.competitorAdCreatives');
    }
    public function launchtimeline()
    {
        return view('competitorIntelligence.launchtimeline');
    }
    public function adEngagementTrend()
    {
        return view('competitorIntelligence.adEngagementTrend');
    }
    public function budgetfrequency()
    {
        return view('competitorIntelligence.budgetfrequency');
    }
    public function adsLibrary()
    {
        return view('competitorIntelligence.adsLibrary');
    }
    public function channelPresence()
    {
        return view('competitorIntelligence.channelPresence');
    }
}
