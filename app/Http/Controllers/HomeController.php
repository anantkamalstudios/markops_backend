<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Hero;
use App\Models\Client;
use App\Models\About;
use App\Models\HowItWork;
use App\Models\Performance;
use App\Models\WhyUseOurApp;
use App\Models\TrackModel;
use App\Models\FaqModel;
use App\Models\TestimonialModel;
use App\Models\Plan;
use App\Models\Blog;
use App\Models\Competitor;

class HomeController extends Controller
{
    /**
     * Return CMS data as JSON response.
     */
    public function home()
    {

        // echo "Home Controller";
        // die;
        $users = User::all();
        $heroes = Hero::all();
        $Client = Client::all();
        $about = About::all();
        $HowItWork = HowItWork::all();
        $performance = Performance::all();
        $WhyUseOurApp = WhyUseOurApp::all();
        $TrackModel = TrackModel::all();
        $FaqModel = FaqModel::all();
        $TestimonialModel = TestimonialModel::all();
        $plan = Plan::all();
        $blog = Blog::all();
        $competitor = Competitor::all();

        return response()->json([
            
            'data' => [
                'users' => $users,
                'heroes' => $heroes,
                'Client' => $Client,
                'about' => $about,
                'how_it_work' => $HowItWork,
                'performance' => $performance,
                'why_use_our_app' => $WhyUseOurApp,
                'TrackModel' => $TrackModel,
                'FaqModel' => $FaqModel,
                'TestimonialModel' => $TestimonialModel,
                'plan' => $plan,
                'blog' => $blog,
                'competitor' => $competitor,
            ],
        ]);
    }    


}