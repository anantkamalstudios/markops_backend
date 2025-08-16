@extends('layouts.app')
@section('content')
<div class="container animate__animated animate__fadeIn">
    <h1 class="mb-4">Ad Intelligence</h1>
    <form method="GET" action="{{ route('ads') }}" class="mb-4 row g-3" id="adsFilterForm">
        <div class="col-md-4">
            <div class="form-floating">
                <select name="platform" id="platform" class="form-select">
                    <option value="All" {{ $platform === 'All' ? 'selected' : '' }}>All Platforms</option>
                    <option value="Meta" {{ $platform === 'Meta' ? 'selected' : '' }}>Meta</option>
                    <option value="TikTok" {{ $platform === 'TikTok' ? 'selected' : '' }}>TikTok</option>
                </select>
                <label for="platform">Platform</label>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-floating">
                <select name="objective" id="objective" class="form-select">
                    <option value="All" {{ $objective === 'All' ? 'selected' : '' }}>All Objectives</option>
                    <option value="Sales" {{ $objective === 'Sales' ? 'selected' : '' }}>Sales</option>
                    <option value="Awareness" {{ $objective === 'Awareness' ? 'selected' : '' }}>Awareness</option>
                </select>
                <label for="objective">Objective</label>
            </div>
        </div>
        <div class="col-md-4 d-flex align-items-end">
            <button type="submit" class="btn btn-primary w-100" id="filterBtn">
                <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                Filter
            </button>
        </div>
    </form>
    <div class="table-responsive animate__animated animate__fadeInUp">
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Ad Copy</th>
                    <th>Creative Type</th>
                    <th>Publish Date</th>
                    <th>Platform</th>
                </tr>
            </thead>
            <tbody>
                @foreach($ads as $ad)
                <tr class="hover-scale">
                    <td>{{ $ad['copy'] }}</td>
                    <td>{{ $ad['type'] }}</td>
                    <td>{{ $ad['date'] }}</td>
                    <td>{{ $ad['platform'] }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection