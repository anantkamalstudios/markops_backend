<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    
    protected $table = 'users';
    protected $fillable = [
        'name',
        'email',
        'google_id',
        'action',
        'contact',
        'password',
        'membership',
        'role',
        'meta_access_token',
        'x_access_token',
        'tiktok_access_token',
        'tiktok_ads_access_token',
        'gmb_access_token',
        'instagram_access_token',
        'purpose',
        'company_type',
        'din',
        'gst',
        'tan',
        'company_reg',
        'deed',
        'pancard',
        'equiv_details',
        'domain',
        'website',
        'research_category',
        'fb_ad_manager',
        'google_ad_manager',
        'bing',
        'linkedin',
        'quora',
        'medium',
        'tiktok',
        'pintrest',
        'facebook_url',
        'instagram_url',
        'youtube_url',
        'tiktok_url',
        'pinterest_url',
        'cms_tools',
        'php_tools',
        'seo_details',
        'action'
       
    ];

    
    protected $hidden = [
        'password',
        'remember_token',
        'meta_access_token',
        'x_access_token',
        'tiktok_access_token',
        'tiktok_ads_access_token',
        'gmb_access_token',
        'instagram_access_token',
    ];

    
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];
    
    
}