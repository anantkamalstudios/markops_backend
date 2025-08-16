@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    {{ $about ? 'Update About' : 'Add About' }}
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

                <form method="POST" action="{{ route('cms.about.storeOrUpdate') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label>Title</label>
                        <input type="text" name="title" class="form-control"
                            value="{{ old('title', $about->title ?? '') }}" required>
                    </div>

                    <div class="mb-3">
                        <label>Description</label>
                        <textarea class="form-control summernote" name="description" required>{{ old('description', $about->description ?? '') }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label>Image</label>
                        <input type="file" name="image" class="form-control">
                        @if ($about && $about->image)
                            <!--<img src="{{ asset($about->image) }}" alt="About Image"-->
                            <!--    style="max-width: 150px; margin-top: 10px;">-->
                            <img src="{{ asset('public/' . $about->image) }}" style="max-width: 150px; margin-top: 10px;" >

                        @endif
                    </div>

                    <button type="submit" class="btn btn-primary">{{ $about ? 'Update' : 'Add' }}</button>
                    <a href="{{ route('cms.view') }}" class="btn btn-secondary">Back</a>
                </form>
            </div>
        </div>

        {{-- @if ($about)
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Current About Information</h5>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th>Title</th>
                            <td>{{ $about->title }}</td>
                        </tr>
                        <tr>
                            <th>Description</th>
                            <td>{!! nl2br(e($about->description)) !!}</td>
                        </tr>
                        <tr>
                            <th>Image</th>
                            <td>
                                @if ($about->image)
                                    <!--<img src="{{ asset($about->image) }}" alt="About Image" style="max-width: 150px;">-->
                                    <img src="{{ asset('public/' . $about->image) }}" style="max-width: 150px; margin-top: 10px;" >
                                @else
                                    No image uploaded.
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Actions</th>
                            <td>
                                <form action="{{ route('cms.about.delete') }}" method="POST"
                                    onsubmit="return confirm('Are you sure?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger">Delete About</button>
                                </form>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        @endif --}}
    </div>
@endsection
