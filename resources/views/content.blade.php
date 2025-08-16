@extends('layouts.app')
@section('content')
    <div class="container">
        <h1 class="mb-4">Content Performance Analyzer</h1>
        <select class="form-select w-auto mb-4">
            <option>Meta</option>
            <option>X</option>
        </select>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Content</th>
                    <th>Likes</th>
                    <th>Shares</th>
                    <th>Engagement Rate</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($posts as $post)
                    <tr>
                        <td>{{ $post['content'] }}</td>
                        <td>{{ $post['likes'] }}</td>
                        <td>{{ $post['shares'] }}</td>
                        <td>{{ $post['engagement'] }}</td>
                        <td>{{ $post['date'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mt-4">Visualizations: Bar Chart, Word Cloud, Frequency Graph (Placeholder)</div>
    </div>
@endsection
