<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth; 
use Illuminate\Support\Facades\Validator;

class MyProfile extends Controller
{
    public function profile()
    {
        $user = User::where('id', auth()->id())->first();
        return view('profile.edit', compact('user'));
    }


    public function update(Request $request)
    {
        $user = Auth::user();

        $validatedData = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'contact' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => ['sometimes', 'required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            
            'password' => ['sometimes', 'nullable', 'string', 'min:8'],

            'membership' => ['sometimes', 'nullable', 'string', 'max:255'],
            'role' => ['sometimes', 'nullable', 'string', 'max:255'],
            'meta_access_token' => ['sometimes', 'nullable', 'string'],
            'x_access_token' => ['sometimes', 'nullable', 'string'],
            'tiktok_access_token' => ['sometimes', 'nullable', 'string'],
            'tiktok_ads_access_token' => ['sometimes', 'nullable', 'string'],
            'gmb_access_token' => ['sometimes', 'nullable', 'string'],
            'instagram_access_token' => ['sometimes', 'nullable', 'string'],

            'purpose' => ['sometimes', 'nullable', 'string', 'max:255'],
            'company_type' => ['sometimes', 'nullable', 'string', 'max:255'],
            'din' => ['sometimes', 'nullable', 'string', 'max:255'],
            'gst' => ['sometimes', 'nullable', 'string', 'max:255'],
            'tan' => ['sometimes', 'nullable', 'string', 'max:255'],
            'company_reg' => ['sometimes', 'nullable', 'string', 'max:255'],
            'deed' => ['sometimes', 'nullable', 'string', 'max:255'],
            'pancard' => ['sometimes', 'nullable', 'string', 'max:255'],
            'equiv_details' => ['sometimes', 'nullable', 'string', 'max:255'],
            'domain' => ['sometimes', 'nullable', 'string', 'max:255'],
            'website' => ['sometimes', 'nullable', 'url', 'max:255'],
            'research_category' => ['sometimes', 'nullable', 'string', 'max:255'],

            'fb_ad_manager' => ['sometimes', 'nullable', 'string', 'max:255'],
            'google_ad_manager' => ['sometimes', 'nullable', 'string', 'max:255'],
            'bing' => ['sometimes', 'nullable', 'string', 'max:255'],
            'linkedin' => ['sometimes', 'nullable', 'string', 'max:255'],
            'quora' => ['sometimes', 'nullable', 'string', 'max:255'],
            'medium' => ['sometimes', 'nullable', 'url', 'max:255'],
            'tiktok' => ['sometimes', 'nullable', 'string', 'max:255'],
            'pintrest' => ['sometimes', 'nullable', 'string', 'max:255'],

            'facebook_url' => ['sometimes', 'nullable', 'url', 'max:255'],
            'instagram_url' => ['sometimes', 'nullable', 'url', 'max:255'],
            'youtube_url' => ['sometimes', 'nullable', 'url', 'max:255'],
            'tiktok_url' => ['sometimes', 'nullable', 'url', 'max:255'],
            'pinterest_url' => ['sometimes', 'nullable', 'url', 'max:255'],

            'cms_tools' => ['sometimes', 'nullable', 'string', 'max:255'],
            'php_tools' => ['sometimes', 'nullable', 'string', 'max:255'],
            'seo_details' => ['sometimes', 'nullable', 'string', 'max:255'],
            'action' => ['sometimes', 'nullable', 'string', 'max:255'],
        ]);

    
        if (!empty($validatedData['password'])) {
            $validatedData['password'] = bcrypt($validatedData['password']);
        } else {
            unset($validatedData['password']); 
        }

        $user->update($validatedData);

        return redirect()->route('profile')->with('success', 'Profile updated successfully.');
    }



}