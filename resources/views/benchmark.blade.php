@extends('layouts.app')
@section('content')
    <div class="container">
        <h1 class="mb-4">Benchmarking & Comparison</h1>
        <form method="POST" action="{{ route('benchmark.compare') }}" class="mb-4">
            @csrf
            <div class="input-group">
                <input type="text" name="name" class="form-control" placeholder="Enter competitor name" required>
                <button type="submit" class="btn btn-primary">Add Competitor</button>
            </div>
        </form>
        @if (!empty($competitors))
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Competitor</th>
                        <th>Followers</th>
                        <th>Content Count</th>
                        <th>Ads Published</th>
                        <th>Engagement Rate</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($competitors as $comp)
                        <tr>
                            <td>{{ $comp['name'] }}</td>
                            <td>{{ $comp['followers'] }}</td>
                            <td>{{ $comp['content'] }}</td>
                            <td>{{ $comp['ads'] }}</td>
                            <td>{{ $comp['engagement'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
        <div class="mt-4">Radar Chart (Placeholder)</div>
    </div>
@endsection


