<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;

class ConnectController extends Controller
{
    public function redirectToMeta()
    {
        $clientId = env('META_CLIENT_ID');
        $redirectUri = route('connect.meta.callback');
        $scope = 'pages_read_engagement,instagram_basic,ads_read';
        $url = "https://www.facebook.com/v20.0/dialog/oauth?client_id={$clientId}&redirect_uri={$redirectUri}&scope={$scope}&response_type=code";
        return redirect($url);
    }

    public function handleMetaCallback(Request $request)
    {
        $code = $request->input('code');
        if (!$code) {
            return redirect()->route('dashboard')->withErrors(['connect' => 'Meta authentication failed']);
        }

        $response = Http::post('https://graph.facebook.com/v20.0/oauth/access_token', [
            'client_id' => env('META_CLIENT_ID'),
            'client_secret' => env('META_CLIENT_SECRET'),
            'redirect_uri' => route('connect.meta.callback'),
            'code' => $code,
        ]);

        if ($response->successful()) {
            $token = $response->json()['access_token'];
            Auth::user()->update(['meta_access_token' => $token]);
            return redirect()->route('dashboard')->with('success', 'Connected to Meta');
        }

        return redirect()->route('dashboard')->withErrors(['connect' => 'Failed to connect to Meta']);
    }

    public function redirectToX()
    {
        $clientId = env('X_CLIENT_ID');
        $redirectUri = route('connect.x.callback');
        $scope = 'tweet.read users.read';
        $state = bin2hex(random_bytes(16));
        session(['x_oauth_state' => $state]);
        $url = "https://twitter.com/i/oauth2/authorize?response_type=code&client_id={$clientId}&redirect_uri={$redirectUri}&scope={$scope}&state={$state}&code_challenge=challenge&code_challenge_method=plain";
        return redirect($url);
    }

    public function handleXCallback(Request $request)
    {
        $code = $request->input('code');
        $state = $request->input('state');
        if (!$code || $state !== session('x_oauth_state')) {
            return redirect()->route('dashboard')->withErrors(['connect' => 'X authentication failed']);
        }

        $response = Http::asForm()->post('https://api.twitter.com/2/oauth2/token', [
            'grant_type' => 'authorization_code',
            'client_id' => env('X_CLIENT_ID'),
            'client_secret' => env('X_CLIENT_SECRET'),
            'redirect_uri' => route('connect.x.callback'),
            'code' => $code,
            'code_verifier' => 'challenge',
        ]);

        if ($response->successful()) {
            $token = $response->json()['access_token'];
            Auth::user()->update(['x_access_token' => $token]);
            return redirect()->route('dashboard')->with('success', 'Connected to X');
        }

        return redirect()->route('dashboard')->withErrors(['connect' => 'Failed to connect to X']);
    }

    public function redirectToTikTok()
    {
        $clientKey = env('TIKTOK_CLIENT_KEY');
        $redirectUri = route('connect.tiktok.callback');
        $state = bin2hex(random_bytes(16));
        session(['tiktok_oauth_state' => $state]);
        $url = "https://open-api.tiktok.com/platform/oauth/connect?client_key={$clientKey}&scope=user.info.basic,video.list&response_type=code&redirect_uri={$redirectUri}&state={$state}";
        return redirect($url);
    }

    public function handleTikTokCallback(Request $request)
    {
        $code = $request->input('code');
        $state = $request->input('state');
        if (!$code || $state !== session('tiktok_oauth_state')) {
            return redirect()->route('dashboard')->withErrors(['connect' => 'TikTok authentication failed']);
        }

        $response = Http::post('https://open-api.tiktok.com/oauth/access_token', [
            'client_key' => env('TIKTOK_CLIENT_KEY'),
            'client_secret' => env('TIKTOK_CLIENT_SECRET'),
            'code' => $code,
            'grant_type' => 'authorization_code',
            'redirect_uri' => route('connect.tiktok.callback'),
        ]);

        if ($response->successful()) {
            $token = $response->json()['data']['access_token'];
            Auth::user()->update(['tiktok_access_token' => $token]);
            return redirect()->route('dashboard')->with('success', 'Connected to TikTok');
        }

        return redirect()->route('dashboard')->withErrors(['connect' => 'Failed to connect to TikTok']);
    }

    public function redirectToGmb()
    {
        $clientId = env('GMB_CLIENT_ID');
        $redirectUri = route('connect.gmb.callback');
        $scope = 'https://www.googleapis.com/auth/business.manage';
        $state = bin2hex(random_bytes(16));
        session(['gmb_oauth_state' => $state]);
        $url = "https://accounts.google.com/o/oauth2/auth?client_id={$clientId}&redirect_uri={$redirectUri}&scope={$scope}&response_type=code&state={$state}&access_type=offline&prompt=consent";
        return redirect($url);
    }

    public function handleGmbCallback(Request $request)
    {
        $code = $request->input('code');
        $state = $request->input('state');
        if (!$code || $state !== session('gmb_oauth_state')) {
            return redirect()->route('dashboard')->withErrors(['connect' => 'Google My Business authentication failed']);
        }

        $response = Http::asForm()->post('https://oauth2.googleapis.com/token', [
            'client_id' => env('GMB_CLIENT_ID'),
            'client_secret' => env('GMB_CLIENT_SECRET'),
            'redirect_uri' => route('connect.gmb.callback'),
            'grant_type' => 'authorization_code',
            'code' => $code,
        ]);

        if ($response->successful()) {
            $token = $response->json()['access_token'];
            Auth::user()->update(['gmb_access_token' => $token]);
            return redirect()->route('dashboard')->with('success', 'Connected to Google My Business');
        }

        return redirect()->route('dashboard')->withErrors(['connect' => 'Failed to connect to Google My Business']);
    }

    public function redirectToInstagram()
    {
        $clientId = env('INSTAGRAM_CLIENT_ID');
        $redirectUri = route('connect.instagram.callback');
        $scope = 'user_profile,user_media';
        $state = bin2hex(random_bytes(16));
        session(['instagram_oauth_state' => $state]);
        $url = "https://api.instagram.com/oauth/authorize?client_id={$clientId}&redirect_uri={$redirectUri}&scope={$scope}&response_type=code&state={$state}";
        return redirect($url);
    }

    public function handleInstagramCallback(Request $request)
    {
        $code = $request->input('code');
        $state = $request->input('state');
        if (!$code || $state !== session('instagram_oauth_state')) {
            return redirect()->route('dashboard')->withErrors(['connect' => 'Instagram authentication failed']);
        }

        $response = Http::asForm()->post('https://api.instagram.com/oauth/access_token', [
            'client_id' => env('INSTAGRAM_CLIENT_ID'),
            'client_secret' => env('INSTAGRAM_CLIENT_SECRET'),
            'grant_type' => 'authorization_code',
            'redirect_uri' => route('connect.instagram.callback'),
            'code' => $code,
        ]);

        if ($response->successful()) {
            $token = $response->json()['access_token'];
            Auth::user()->update(['instagram_access_token' => $token]);
            // Exchange short-lived token for long-lived token
            $longLivedResponse = Http::get('https://graph.instagram.com/access_token', [
                'grant_type' => 'ig_exchange_token',
                'client_secret' => env('INSTAGRAM_CLIENT_SECRET'),
                'access_token' => $token,
            ]);
            if ($longLivedResponse->successful()) {
                $longLivedToken = $longLivedResponse->json()['access_token'];
                Auth::user()->update(['instagram_access_token' => $longLivedToken]);
            }
            return redirect()->route('dashboard')->with('success', 'Connected to Instagram');
        }

        return redirect()->route('dashboard')->withErrors(['connect' => 'Failed to connect to Instagram']);
    }
}
