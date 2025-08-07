@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Add Competitor</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('competitors.store') }}">
        @csrf
        <div class="mb-3">
            <label>Brand</label>
            <input type="text" name="brand" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Platforms</label><br>
            @foreach(['facebook', 'instagram', 'x', 'youtube', 'linkedin'] as $platform)
                <label>
                    <input type="checkbox" name="platforms[]" value="{{ $platform }}">
                    {{ ucfirst($platform) }}
                </label><br>
            @endforeach
        </div>

        <button type="submit" class="btn btn-primary">Save</button>
    </form>
</div>
@endsection
