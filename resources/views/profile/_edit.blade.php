@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4><strong>Update Profile</strong></h4>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('profile.update') }}">
                @csrf

                {{-- BASIC INFO --}}
                <h5 class="mb-3">Basic Info</h5>

                @if($user->name)
                <div class="mb-3">
                    <label>Name</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}">
                </div>
                @endif

                @if($user->email)
                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}">
                </div>
                @endif

                @if($user->purpose)
                <div class="mb-3">
                    <label>Purpose</label>
                    <input type="text" name="purpose" class="form-control" value="{{ old('purpose', $user->purpose) }}" readonly>
                </div>
                @endif

                @if($user->company_type)
                <div class="mb-3">
                    <label>Company Type</label>
                    <input type="text" name="company_type" class="form-control" value="{{ old('company_type', $user->company_type) }}" readonly>
                </div>
                @endif

                {{-- REGISTERED INFO --}}
                <h5 class="mt-4">Business Registration</h5>

                @if($user->din)
                <div class="mb-3">
                    <label>DIN</label>
                    <input type="text" name="din" class="form-control" value="{{ old('din', $user->din) }}">
                </div>
                @endif

                @if($user->gst)
                <div class="mb-3">
                    <label>GST</label>
                    <input type="text" name="gst" class="form-control" value="{{ old('gst', $user->gst) }}">
                </div>
                @endif

                @if($user->tan)
                <div class="mb-3">
                    <label>TAN</label>
                    <input type="text" name="tan" class="form-control" value="{{ old('tan', $user->tan) }}">
                </div>
                @endif

                @if($user->company_reg)
                <div class="mb-3">
                    <label>Company Registration Number</label>
                    <input type="text" name="company_reg" class="form-control" value="{{ old('company_reg', $user->company_reg) }}">
                </div>
                @endif

                @if($user->deed)
                <div class="mb-3">
                    <label>Deed Details</label>
                    <input type="text" name="deed" class="form-control" value="{{ old('deed', $user->deed) }}">
                </div>
                @endif

                {{-- NON-REGISTERED --}}
                <h5 class="mt-4">Identity</h5>

                @if($user->pancard)
                <div class="mb-3">
                    <label>PAN Card</label>
                    <input type="text" name="pancard" class="form-control" value="{{ old('pancard', $user->pancard) }}">
                </div>
                @endif

                @if($user->equiv_details)
                <div class="mb-3">
                    <label>Equivalent ID</label>
                    <input type="text" name="equiv_details" class="form-control" value="{{ old('equiv_details', $user->equiv_details) }}">
                </div>
                @endif

                {{-- WEB PRESENCE --}}
                <h5 class="mt-4">Web Presence</h5>

                @if($user->domain)
                <div class="mb-3">
                    <label>Domain</label>
                    <input type="text" name="domain" class="form-control" value="{{ old('domain', $user->domain) }}">
                </div>
                @endif

                @if($user->website)
                <div class="mb-3">
                    <label>Website</label>
                    <input type="text" name="website" class="form-control" value="{{ old('website', $user->website) }}">
                </div>
                @endif

                {{-- TOOLS --}}
                <h5 class="mt-4">Tools</h5>

                @if($user->cms_tools)
                <div class="mb-3">
                    <label>CMS Tools</label>
                    <input type="text" name="cms_tools" class="form-control" value="{{ old('cms_tools', $user->cms_tools) }}">
                </div>
                @endif

                @if($user->php_tools)
                <div class="mb-3">
                    <label>PHP Tools</label>
                    <input type="text" name="php_tools" class="form-control" value="{{ old('php_tools', $user->php_tools) }}">
                </div>
                @endif

                @if($user->seo_details)
                <div class="mb-3">
                    <label>SEO Details</label>
                    <input type="text" name="seo_details" class="form-control" value="{{ old('seo_details', $user->seo_details) }}">
                </div>
                @endif

                {{-- ADS --}}
                <h5 class="mt-4">Ad Managers</h5>

                @foreach (['fb_ad_manager', 'google_ad_manager', 'bing', 'linkedin', 'quora', 'medium', 'tiktok', 'pintrest'] as $field)
                    @if($user->$field)
                    <div class="mb-3">
                        <label>{{ ucwords(str_replace('_', ' ', $field)) }}</label>
                        <input type="text" name="{{ $field }}" class="form-control" value="{{ old($field, $user->$field) }}">
                    </div>
                    @endif
                @endforeach

                {{-- SOCIAL LINKS --}}
                <h5 class="mt-4">Social Links</h5>

                @foreach (['facebook_url', 'instagram_url', 'youtube_url', 'tiktok_url', 'pinterest_url'] as $field)
                    @if($user->$field)
                    <div class="mb-3">
                        <label>{{ ucwords(str_replace('_', ' ', $field)) }}</label>
                        <input type="text" name="{{ $field }}" class="form-control" value="{{ old($field, $user->$field) }}">
                    </div>
                    @endif
                @endforeach

                {{-- SUBMIT --}}
                <div class="mt-4">
                    <button class="btn btn-success">Update Profile</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
