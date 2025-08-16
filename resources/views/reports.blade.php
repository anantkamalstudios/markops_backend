@extends('layouts.app')
@section('content')
    <div class="container">
        <h1 class="mb-4">Smart Reports</h1>
        <form method="POST" action="{{ route('reports.generate') }}" class="mb-4">
            @csrf
            <div class="input-group">
                <select name="type" class="form-select w-auto me-2">
                    <option>Competitor Discovery</option>
                    <option>Ad Intelligence</option>
                </select>
                <button type="submit" class="btn btn-primary">Generate Report (PDF)</button>
            </div>
        </form>
        <div class="mt-4">Summary Cards (Placeholder)</div>
    </div>
@endsection
