@extends('layouts.app')

@section('content')
    <div class="container">
        {{-- TRACK STATS LIST --}}
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">Track Stats</h5>
            </div>
            <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                @if ($items->count())
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Value</th>
                                <th>Title</th>
                                <th style="width: 150px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($items as $item)
                                <tr>
                                    <td>{{ $item->value }}</td>
                                    <td>{{ $item->title }}</td>
                                    <td>
                                        <a href="{{ route('cms.track.view', ['edit' => $item->id]) }}" title="Edit"
                                            style="color: #0d6efd; font-size: 1.1rem; text-decoration: none;">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <form action="{{ route('cms.track.delete') }}" method="POST"
                                            style="display:inline-block; margin-left: 10px;"
                                            onsubmit="return confirm('Are you sure?')">
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" name="id" value="{{ $item->id }}">
                                            <button type="submit" title="Delete"
                                                style="border:none; background:none; padding:0; color: #dc3545; font-size: 1.1rem; cursor: pointer;">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p>No track stats found.</p>
                @endif
            </div>
        </div>

        {{-- ADD / EDIT TRACK STAT FORM --}}
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">{{ $editItem ? 'Edit Stat' : 'Add Stat' }}</h5>
            </div>
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('cms.track.storeOrUpdate') }}" method="POST">
                    @csrf
                    @if ($editItem)
                        <input type="hidden" name="id" value="{{ $editItem->id }}">
                    @endif

                    <div class="mb-3">
                        <label for="trackValue" class="form-label">Value</label>
                        <input type="text" name="value" id="trackValue"
                            class="form-control @error('value') is-invalid @enderror"
                            value="{{ old('value', $editItem->value ?? '') }}" required>
                        @error('value')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="trackTitle" class="form-label">Title</label>
                        <input type="text" name="title" id="trackTitle"
                            class="form-control @error('title') is-invalid @enderror"
                            value="{{ old('title', $editItem->title ?? '') }}" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">{{ $editItem ? 'Update Stat' : 'Add Stat' }}</button>
                    @if ($editItem)
                        <a href="{{ route('cms.track.view') }}" class="btn btn-secondary">Cancel</a>
                    @endif
                </form>
            </div>
        </div>
    </div>
@endsection
