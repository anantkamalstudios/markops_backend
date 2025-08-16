<?php
// namespace App\Http\Controllers;
// use Illuminate\Http\Request;

// class ContentController extends Controller
// {
//     public function index(Request $request)
//     {
//         $posts = [
//             ['content' => 'New product reveal!', 'likes' => 100, 'shares' => 20, 'engagement' => '5%', 'date' => '2025-06-05'],
//         ];
//         return view('content', ['posts' => $posts]);
//     }
// }



namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class ContentController extends Controller
{
    public function index(Request $request)
    {
        $platform = $request->input('platform', 'Meta');

        $posts = Cache::remember("content_{$platform}", 3600, function () use ($platform) {
            $posts = [];

            if ($platform === 'Meta') {
                $metaResponse = Http::get('https://graph.facebook.com/v20.0/example_page_id/posts', [
                    'access_token' => env('META_ACCESS_TOKEN'),
                    'fields' => 'message,likes.summary(true),shares,comments.summary(true),created_time',
                ]);
                if ($metaResponse->successful()) {
                    foreach ($metaResponse->json()['data'] as $post) {
                        $likes = $post['likes']['summary']['total_count'] ?? 0;
                        $shares = $post['shares']['count'] ?? 0;
                        $comments = $post['comments']['summary']['total_count'] ?? 0;
                        $engagement = ($likes + $shares + $comments) / 1000 * 100; // Simplified
                        $posts[] = [
                            'content' => $post['message'] ?? 'N/A',
                            'likes' => $likes,
                            'shares' => $shares,
                            'engagement' => number_format($engagement, 2) . '%',
                            'date' => date('Y-m-d', strtotime($post['created_time'])),
                        ];
                    }
                }
            } elseif ($platform === 'X') {
                $xResponse = Http::withHeaders(['Authorization' => 'Bearer ' . env('X_BEARER_TOKEN')])
                    ->get('https://api.twitter.com/2/users/example_user_id/tweets', [
                        'tweet.fields' => 'public_metrics,created_at',
                        'max_results' => 10,
                    ]);
                if ($xResponse->successful()) {
                    foreach ($xResponse->json()['data'] as $tweet) {
                        $metrics = $tweet['public_metrics'];
                        $engagement = ($metrics['like_count'] + $metrics['retweet_count'] + $metrics['reply_count']) / 1000 * 100;
                        $posts[] = [
                            'content' => $tweet['text'] ?? 'N/A',
                            'likes' => $metrics['like_count'],
                            'shares' => $metrics['retweet_count'],
                            'engagement' => number_format($engagement, 2) . '%',
                            'date' => date('Y-m-d', strtotime($tweet['created_at'])),
                        ];
                    }
                }
            }

            return $posts;
        });

        return view('content', ['posts' => $posts, 'platform' => $platform]);
    }
}