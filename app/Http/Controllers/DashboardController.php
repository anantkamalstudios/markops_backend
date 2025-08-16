<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $chartData = Cache::remember('dashboard_chart_data_' . $user->id, 3600, function () use ($user) {
            $data = [
                'engagement' => ['labels' => [], 'datasets' => []],
                'ads' => ['labels' => ['Meta', 'TikTok', 'GMB', 'Instagram'], 'data' => [0, 0, 0, 0]],
                'content' => ['labels' => ['Image', 'Video', 'Text'], 'data' => [0, 0, 0]],
            ];

            // Meta
            if ($user->meta_access_token) {
                $metaResponse = Http::get('https://graph.facebook.com/v20.0/me/posts', [
                    'access_token' => $user->meta_access_token,
                    'fields' => 'likes.summary(true),comments.summary(true),created_time',
                    'limit' => 5,
                ]);
                if ($metaResponse->successful()) {
                    $posts = $metaResponse->json()['data'] ?? [];
                    $engagement = [];
                    $labels = [];
                    foreach ($posts as $post) {
                        $likes = $post['likes']['summary']['total_count'] ?? 0;
                        $comments = $post['comments']['summary']['total_count'] ?? 0;
                        $engagement[] = ($likes + $comments) / 1000 * 100; // Simplified
                        $labels[] = date('Y-m-d', strtotime($post['created_time']));
                    }
                    $data['engagement']['datasets'][] = [
                        'label' => 'Meta',
                        'data' => $engagement,
                        'borderColor' => 'rgba(24, 119, 242, 1)',
                        'fill' => false,
                    ];
                    $data['engagement']['labels'] = $labels;
                    $data['ads']['data'][0] = count($posts); // Simplified ad count
                }
            }

            // X, TikTok, GMB, Instagram similar logic (omitted for brevity)

            return $data;
        });

        return view('dashboard', ['chartData' => $chartData]);
    }

    public function overview(){
        return view('dashboard.overview');
    }
    public function campaignbyplatform(){
        return view('dashboard.campaignbyplatform');
    }
    public function topperformingcampaigns(){
        return view('dashboard.topperformingcampaigns');
    }
    public function dailyperformanceTrends(){
        return view('dashboard.dailyperformanceTrends');
    }
    public function trending(){
        return view('dashboard.trending');
    }
    public function keywords_alerts(){
        return view('dashboard.keywords_alerts');
    }
    public function competitors_alerts(){
        return view('dashboard.competitors_alerts');
    }
    public function campaignhealth(){
        return view('dashboard.campaign-health');
    }
}
