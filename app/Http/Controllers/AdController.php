<?php

// namespace App\Http\Controllers;

// use Illuminate\Http\Request;

// class AdController extends Controller
// {
//     public function index(Request $request)
//     {
//         $ads = [
//             ['copy' => 'Summer Sale!', 'type' => 'Image', 'date' => '2025-06-01', 'platform' => 'Meta'],
//             ['copy' => 'New Product Launch', 'type' => 'Video', 'date' => '2025-05-20', 'platform' => 'TikTok'],
//         ];
//         return view('ads', ['ads' => $ads]);
//     }
// }


namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class AdController extends Controller
{
    public function index(Request $request)
    {
        $platform = $request->input('platform', 'Meta');
        $objective = $request->input('objective', 'All');

        $ads = Cache::remember("ads_{$platform}_{$objective}", 3600, function () use ($platform, $objective) {
            $ads = [];

            if ($platform === 'Meta' || $platform === 'All') {
                $metaResponse = Http::get('https://graph.facebook.com/v20.0/adlibrary/ad', [
                    'access_token' => env('META_ACCESS_TOKEN'),
                    'fields' => 'ad_snapshot_url,creative_body,display_format,started_running_time',
                    'search_page_ids' => 'example_page_id', // Replace with dynamic ID
                ]);
                if ($metaResponse->successful()) {
                    foreach ($metaResponse->json()['data'] as $ad) {
                        $ads[] = [
                            'copy' => $ad['creative_body'] ?? 'N/A',
                            'type' => $ad['display_format'] ?? 'Unknown',
                            'date' => date('Y-m-d', strtotime($ad['started_running_time'])),
                            'platform' => 'Meta',
                        ];
                    }
                }
            }

            if ($platform === 'TikTok' || $platform === 'All') {
                $tikTokResponse = Http::withHeaders(['Authorization' => 'Bearer ' . env('TIKTOK_ADS_ACCESS_TOKEN')])
                    ->get('https://ads.tiktok.com/open_api/v1.3/ad/get/');
                if ($tikTokResponse->successful()) {
                    foreach ($tikTokResponse->json()['data']['list'] as $ad) {
                        $ads[] = [
                            'copy' => $ad['ad_name'] ?? 'N/A',
                            'type' => $ad['creative_type'] ?? 'Unknown',
                            'date' => date('Y-m-d', $ad['create_time']),
                            'platform' => 'TikTok',
                        ];
                    }
                }
            }

            return $ads;
        });

        return view('ads', ['ads' => $ads, 'platform' => $platform, 'objective' => $objective]);
    }
}