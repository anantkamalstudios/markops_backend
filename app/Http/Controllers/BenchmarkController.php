<?php
// namespace App\Http\Controllers;
// use Illuminate\Http\Request;

// class BenchmarkController extends Controller
// {
//     public function index()
//     {
//         return view('benchmark', ['competitors' => []]);
//     }

//     public function compare(Request $request)
//     {
//         $name = $request->input('name');
//         $competitors = session('competitors', []);
//         $competitors[] = [
//             'name' => $name,
//             'followers' => 1000,
//             'content' => 50,
//             'ads' => 10,
//             'engagement' => '4%',
//         ];
//         session(['competitors' => $competitors]);
//         return view('benchmark', ['competitors' => $competitors]);
//     }
// }



namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class BenchmarkController extends Controller
{
    public function index()
    {
        return view('benchmark', ['competitors' => session('competitors', [])]);
    }

    public function compare(Request $request)
    {
        $name = $request->validate(['name' => 'required|string|max:255'])['name'];
        $competitors = session('competitors', []);

        if (count($competitors) >= 5) {
            return back()->withErrors(['name' => 'Maximum 5 competitors allowed']);
        }

        $data = Cache::remember("benchmark_{$name}", 3600, function () use ($name) {
            $data = ['name' => $name, 'followers' => 0, 'content' => 0, 'ads' => 0, 'engagement' => '0%'];

            // Meta
            $metaResponse = Http::get('https://graph.facebook.com/v20.0/pages/search', [
                'q' => $name,
                'access_token' => env('META_ACCESS_TOKEN'),
                'fields' => 'fan_count,posts.limit(10){likes.summary(true),shares,comments.summary(true)}',
            ]);
            if ($metaResponse->successful() && !empty($metaResponse->json()['data'])) {
                $page = $metaResponse->json()['data'][0];
                $data['followers'] += $page['fan_count'] ?? 0;
                $data['content'] += count($page['posts']['data'] ?? []);
                $engagement = 0;
                foreach ($page['posts']['data'] as $post) {
                    $likes = $post['likes']['summary']['total_count'] ?? 0;
                    $shares = $post['shares']['count'] ?? 0;
                    $comments = $post['comments']['summary']['total_count'] ?? 0;
                    $engagement += ($likes + $shares + $comments) / ($page['fan_count'] ?: 1);
                }
                $data['engagement'] = number_format($engagement / max(1, count($page['posts']['data'])) * 100, 2) . '%';
            }

            // X
            $xResponse = Http::withHeaders(['Authorization' => 'Bearer ' . env('X_BEARER_TOKEN')])
                ->get("https://api.twitter.com/2/users/by/username/{$name}", [
                    'user.fields' => 'public_metrics',
                ]);
            if ($xResponse->successful()) {
                $user = $xResponse->json()['data'] ?? null;
                if ($user) {
                    $data['followers'] += $user['public_metrics']['followers_count'] ?? 0;
                    $tweetsResponse = Http::withHeaders(['Authorization' => 'Bearer ' . env('X_BEARER_TOKEN')])
                        ->get("https://api.twitter.com/2/users/{$user['id']}/tweets", [
                            'tweet.fields' => 'public_metrics',
                            'max_results' => 10,
                        ]);
                    if ($tweetsResponse->successful()) {
                        $data['content'] += count($tweetsResponse->json()['data'] ?? []);
                        $engagement = 0;
                        foreach ($tweetsResponse->json()['data'] as $tweet) {
                            $metrics = $tweet['public_metrics'];
                            $engagement += ($metrics['like_count'] + $metrics['retweet_count'] + $metrics['reply_count']) / ($user['public_metrics']['followers_count'] ?: 1);
                        }
                        $data['engagement'] = number_format($engagement / max(1, count($tweetsResponse->json()['data'])) * 100, 2) . '%';
                    }
                }
            }

            // TikTok (Ads count)
            $tikTokAdsResponse = Http::withHeaders(['Authorization' => 'Bearer ' . env('TIKTOK_ADS_ACCESS_TOKEN')])
                ->get('https://ads.tiktok.com/open_api/v1.3/ad/get/');
            if ($tikTokAdsResponse->successful()) {
                $data['ads'] = count($tikTokAdsResponse->json()['data']['list'] ?? []);
            }

            return $data;
        });

        $competitors[] = $data;
        session(['competitors' => $competitors]);

        return view('benchmark', ['competitors' => $competitors]);
    }
}