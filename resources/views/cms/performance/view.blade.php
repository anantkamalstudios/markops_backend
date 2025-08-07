@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    {{ $performance ? 'Update performance' : 'Add performance' }}
                </h5>
            </div>
            <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('cms.performance.storeOrUpdate') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label>Title</label>
                        <input type="text" name="title" class="form-control"
                            value="{{ old('title', $performance->title ?? '') }}" required>
                    </div>

                    <div class="mb-3">
                        <label>Description</label>
                        <textarea class="form-control summernote" name="description" required>{{ old('description', $performance->description ?? '') }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label>Image</label>
                        <input type="file" name="image" class="form-control">
                        @if ($performance && $performance->image)
                            <!--<img src="{{ asset($performance->image) }}" alt="performance Image"-->
                            <!--    style="max-width: 150px; margin-top: 10px;">-->
                            <img src="{{ asset('public/' . $performance->image) }}" style="max-width: 150px; margin-top: 10px;" >
                        @endif
                    </div>

                    <button type="submit" class="btn btn-primary">{{ $performance ? 'Update' : 'Add' }}</button>
                    <a href="{{ route('cms.view') }}" class="btn btn-secondary">Back</a>
                </form>
            </div>
        </div>

        {{-- @if ($performance)
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Current performance Information</h5>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th>Title</th>
                            <td>{{ $performance->title }}</td>
                        </tr>
                        <tr>
                            <th>Description</th>
                            <td>{!! nl2br(e($performance->description)) !!}</td>
                        </tr>
                        <tr>
                            <th>Image</th>
                            <td>
                                @if ($performance->image)
                                    <!--<img src="{{ asset($performance->image) }}" alt="performance Image" style="max-width: 150px;">-->
                                    <img src="{{ asset('public/' . $performance->image) }}" style="max-width: 150px; margin-top: 10px;" >
                                    
                                @else
                                    No image uploaded.
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Actions</th>
                            <td>
                                <form action="{{ route('cms.performance.delete') }}" method="POST"
                                    onsubmit="return confirm('Are you sure?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger">Delete performance</button>
                                </form>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        @endif --}}
    </div>
@endsection
