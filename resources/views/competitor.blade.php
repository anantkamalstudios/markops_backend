@extends('layouts.app')
@section('content')
<div class="container animate__animated animate__fadeIn">
    <h1 class="mb-4">Competitor Discovery</h1>
    <form method="POST" action="{{ route('competitor.search') }}" class="mb-4" id="competitorForm">
        @csrf
        <div class="input-group">
            <div class="form-floating flex-grow-1">
                <input type="text" name="brand" id="brand" class="form-control @error('brand') is-invalid @enderror" placeholder="Enter brand name" value="{{ $brand ?? '' }}" required>
                <label for="brand">Enter brand name, username, or domain</label>
                @error('brand')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary" id="searchBtn">
                <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                Search
            </button>
        </div>
    </form>
    @if(!empty($results))
    <div class="table-responsive animate__animated animate__fadeInUp">
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Platform</th>
                    <th>Status</th>
                    <th>Last Activity</th>
                </tr>
            </thead>
            <tbody>
                @foreach($results as $result)
                <tr class="hover-scale">
                    <td>{{ $result['platform'] }}</td>
                    <td>
                        <span class="badge bg-{{ $result['status'] === 'Active' ? 'success' : 'warning' }}">{{ $result['status'] }}</span>
                    </td>
                    <td>{{ $result['last_activity'] }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>
@endsection