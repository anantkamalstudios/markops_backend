@extends('layouts.app')

@section('content')
    <div class="container">
        {{-- MAIN FAQ SECTION --}}
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">Update FAQ Main Section</h5>
            </div>
            <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif
                @if ($errors->has('title') && request()->has('is_main'))
                    <div class="alert alert-danger">
                        {{ $errors->first('title') }}
                    </div>
                @endif

                <form action="{{ route('cms.faq.storeOrUpdate') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="is_main" value="1">

                    <div class="mb-3">
                        <label for="mainTitle" class="form-label">Title</label>
                        <input type="text" name="title" id="mainTitle"
                            class="form-control @error('title') is-invalid @enderror"
                            value="{{ old('title', $main->title ?? '') }}" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="mainSubtitle" class="form-label">Subtitle</label>
                        <input type="text" name="subtitle" id="mainSubtitle"
                            class="form-control @error('subtitle') is-invalid @enderror"
                            value="{{ old('subtitle', $main->subtitle ?? '') }}">
                        @error('subtitle')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="mainImage1" class="form-label">Image 1 (optional)</label>
                        <input type="file" name="image1" id="mainImage1"
                            class="form-control @error('image1') is-invalid @enderror" accept="image/*">
                        @error('image1')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        @if (!empty($main->image1))
                            <!--<img src="{{ asset($main->image1) }}" alt="Image 1"-->
                            <!--    style="max-width: 150px; margin-top: 10px;">-->
                            <img src="{{ url('public/' . $main->image1) }}" alt="Image 1" style="max-width: 150px; margin-top: 10px;">

                        @endif
                    </div>

                    <div class="mb-3">
                        <label for="mainImage2" class="form-label">Image 2 (optional)</label>
                        <input type="file" name="image2" id="mainImage2"
                            class="form-control @error('image2') is-invalid @enderror" accept="image/*">
                        @error('image2')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        @if (!empty($main->image2))
                            <img src="{{ url('public/' . $main->image2) }}" alt="Image 2" style="max-width: 150px; margin-top: 10px;">
                        @endif
                    </div>

                    <button type="submit" class="btn btn-primary">Save Main FAQ</button>
                </form>
            </div>
        </div>

        {{-- POINTS LIST --}}
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">FAQ Points</h5>
            </div>
            <div class="card-body">
                @if ($points->count())
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Heading</th>
                                <th>Paragraph</th>
                                <th style="width: 150px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($points as $point)
                                <tr>
                                    <td>{{ $point->heading }}</td>
                                    <td>{{ $point->paragraph }}</td>
                                    <td>
                                        <a href="{{ route('cms.faq.view', ['edit' => $point->id]) }}" title="Edit"
                                            style="color: #0d6efd; font-size: 1.1rem; text-decoration: none;">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <form action="{{ route('cms.faq.delete') }}" method="POST"
                                            style="display:inline-block; margin-left: 10px;"
                                            onsubmit="return confirm('Are you sure?')">
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" name="id" value="{{ $point->id }}">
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
                    <p>No FAQ points found.</p>
                @endif
            </div>
        </div>

        {{-- ADD / EDIT POINT FORM --}}
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">{{ $editItem ? 'Edit Point' : 'Add Point' }}</h5>
            </div>
            <div class="card-body">
                @if ($errors->any() && !request()->has('is_main'))
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                @if ($error !== 'The title field is required.' || !request()->has('is_main'))
                                    <li>{{ $error }}</li>
                                @endif
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('cms.faq.storeOrUpdate') }}" method="POST">
                    @csrf
                    @if ($editItem)
                        <input type="hidden" name="id" value="{{ $editItem->id }}">
                    @endif

                    <div class="mb-3">
                        <label for="pointHeading" class="form-label">Heading</label>
                        <input type="text" name="heading" id="pointHeading"
                            class="form-control @error('heading') is-invalid @enderror"
                            value="{{ old('heading', $editItem->heading ?? '') }}" required>
                        @error('heading')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="pointParagraph" class="form-label">Paragraph</label>
                        <textarea name="paragraph" id="pointParagraph" rows="4"
                            class="form-control @error('paragraph') is-invalid @enderror" required>{{ old('paragraph', $editItem->paragraph ?? '') }}</textarea>
                        @error('paragraph')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit"
                        class="btn btn-primary">{{ $editItem ? 'Update Point' : 'Add Point' }}</button>
                    @if ($editItem)
                        <a href="{{ route('cms.faq.view') }}" class="btn btn-secondary">Cancel</a>
                    @endif
                </form>
            </div>
        </div>
    </div>
@endsection
