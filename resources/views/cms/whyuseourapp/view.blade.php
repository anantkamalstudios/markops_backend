@extends('layouts.app')
@section('content')
    <div class="container">
        {{-- Heading Card --}}
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">Update Heading</h5>
            </div>
            <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif
                @if ($errors->has('title') && request()->has('is_heading'))
                    <div class="alert alert-danger">
                        {{ $errors->first('title') }}
                    </div>
                @endif

                <form action="{{ route('cms.whyuseourapp.storeOrUpdate') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="is_heading" value="1">

                    <div class="mb-3">
                        <label for="headingTitle" class="form-label">Title</label>
                        <input type="text" name="title" id="headingTitle"
                            class="form-control @error('title') is-invalid @enderror"
                            value="{{ old('title', $heading->title ?? '') }}" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="headingImage" class="form-label">Image (optional)</label>
                        <input type="file" name="image" id="headingImage"
                            class="form-control @error('image') is-invalid @enderror">
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        @if (!empty($heading->image))
                            <img src="{{ asset('public/' . $heading->image) }}" alt="Heading Image"
                                style="max-width: 150px; margin-top: 10px;">
                        @endif
                    </div>

                    <button type="submit" class="btn btn-primary">Save Heading</button>
                </form>

            </div>
        </div>

        {{-- Features Card --}}
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">Features</h5>
            </div>
            <div class="card-body">
                @if ($features->count())
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Description</th>
                                <th>Icon</th>
                                <th style="width:150px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($features as $feature)
                                <tr>
                                    <td>{{ $feature->title }}</td>
                                    <td>{{ $feature->description }}</td>
                                    <td>
                                        @if ($feature->icon)
                                            <!--<img src="{{ asset($feature->icon) }}" alt="Feature Icon"-->
                                            <!--    style="max-width: 60px;">-->
                                            <img src="{{ asset('public/' . $feature->icon) }}" alt="Feature Icon" style="max-width: 150px; margin-top: 10px;">
                                        @else
                                            No Icon
                                        @endif
                                    </td>
                                    <td>
                                        <!-- Edit Icon Link -->
                                        <a href="{{ route('cms.whyuseourapp.view', ['edit' => $feature->id]) }}"
                                            title="Edit"
                                            style="color: #0d6efd; font-size: 1.1rem; text-decoration: none;">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <!-- Delete Icon Form -->
                                        <form action="{{ route('cms.whyuseourapp.delete') }}" method="POST"
                                            style="display:inline-block; margin-left: 10px;"
                                            onsubmit="return confirm('Are you sure?')">
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" name="id" value="{{ $feature->id }}">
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
                    <p>No features found.</p>
                @endif
            </div>
        </div>

        {{-- Add/Edit Feature Card --}}
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">{{ $editItem ? 'Edit Feature' : 'Add Feature' }}</h5>
            </div>
            <div class="card-body">
                @if ($errors->any() && !request()->has('is_heading'))
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                @if ($error !== 'The title field is required.' || !request()->has('is_heading'))
                                    <li>{{ $error }}</li>
                                @endif
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('cms.whyuseourapp.storeOrUpdate') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @if ($editItem)
                        <input type="hidden" name="id" value="{{ $editItem->id }}">
                    @endif

                    <div class="mb-3">
                        <label for="featureTitle" class="form-label">Title</label>
                        <input type="text" name="title" id="featureTitle"
                            class="form-control @error('title') is-invalid @enderror"
                            value="{{ old('title', $editItem->title ?? '') }}" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="featureDescription" class="form-label">Description</label>
                        <textarea name="description" id="featureDescription" rows="4"
                            class="form-control @error('description') is-invalid @enderror" required>{{ old('description', $editItem->description ?? '') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="featureIcon" class="form-label">Icon (optional)</label>
                        <input type="file" name="icon" id="featureIcon"
                            class="form-control @error('icon') is-invalid @enderror" accept="image/*">
                        @error('icon')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        @if (!empty($editItem->icon))
                         <img src="{{ asset('public/' . $editItem->icon) }}" alt="Feature Icon" style="max-width: 150px; margin-top: 10px;">


                        @endif


                    </div>

                    <button type="submit"
                        class="btn btn-primary">{{ $editItem ? 'Update Feature' : 'Add Feature' }}</button>
                    @if ($editItem)
                        <a href="{{ route('cms.whyuseourapp.view') }}" class="btn btn-secondary">Cancel</a>
                    @endif
                </form>



            </div>
        </div>
    </div>
@endsection
