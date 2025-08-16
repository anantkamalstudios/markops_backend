@extends('layouts.app')

@section('content')

<div class="container">
    <h2>Competitor List</h2>

    <form method="GET" action="#">
        <input type="text" name="search" placeholder="Search Brand" value="{{ request('search') }}">
        <button type="submit">Search</button>
    </form>

    <table class="table">
        <thead>
            <tr>
                <th>Brand</th>
                <th>Platforms</th>
                <th>Status</th>
                <th>Last Checked</th>
            </tr>
        </thead>
        <tbody>
            {{-- <php  print_r($competitors); die; ?> --}}
            @forelse ($competitors as $competitor)
                <tr>
                    <td>{{ $competitor->brand }}</td>
                    <td>{{ implode(', ', json_decode($competitor->platforms, true)) }}</td>
                    <td>{{ ucfirst($competitor->status) }}</td>
                    <td>{{ optional($competitor->last_checked)->toDateTimeString() ?? 'N/A' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">No records found</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $competitors->withQueryString()->links() }}
</div>
@endsection
