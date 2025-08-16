@extends('layouts.app')

@section('content')
    <div class="container">
        {{-- Testimonials List --}}
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">Testimonials</h5>
            </div>
            <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if ($items->count())
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Name</th>
                                <th>Designation</th>
                                <th>Rating</th>
                                <th>Paragraph</th>
                                <th style="width: 150px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($items as $item)
                                <tr>
                                    <td>
                                        @if ($item->image)
                                            <!--<img src="{{ asset($item->image) }}" alt="Image" style="max-width: 80px;">-->
                                            <img src="{{ url('public/' . $item->image) }}" alt="Image" style="max-width: 80px;">
                                        @else
                                            No Image
                                        @endif
                                    </td>
                                    <td>{{ $item->name }}</td>
                                    <td>{{ $item->designation }}</td>
                                    <td>
                                        @for ($i = 0; $i < $item->rating; $i++)
                                            ⭐
                                        @endfor
                                    </td>
                                    <td>{{ $item->paragraph }}</td>
                                    <td>
                                        <a href="{{ route('cms.testimonial.view', ['edit' => $item->id]) }}"
                                            style="color: #0d6efd;"><i class="fas fa-edit"></i></a>

                                        <form action="{{ route('cms.testimonial.delete') }}" method="POST"
                                            style="display:inline-block; margin-left: 10px;"
                                            onsubmit="return confirm('Are you sure?')">
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" name="id" value="{{ $item->id }}">
                                            <button type="submit" style="border:none; background:none; color: #dc3545;">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p>No testimonials found.</p>
                @endif
            </div>
        </div>

        {{-- Add/Edit Testimonial Form --}}
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">{{ $editItem ? 'Edit Testimonial' : 'Add Testimonial' }}</h5>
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

                <form action="{{ route('cms.testimonial.storeOrUpdate') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @if ($editItem)
                        <input type="hidden" name="id" value="{{ $editItem->id }}">
                    @endif

                    <div class="mb-3">
                        <label for="testimonialName" class="form-label">Name</label>
                        <input type="text" name="name" id="testimonialName"
                            class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name', $editItem->name ?? '') }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="testimonialDesignation" class="form-label">Designation</label>
                        <input type="text" name="designation" id="testimonialDesignation"
                            class="form-control @error('designation') is-invalid @enderror"
                            value="{{ old('designation', $editItem->designation ?? '') }}">
                    </div>

                    <div class="mb-3">
                        <label for="testimonialRating" class="form-label">Rating (1 to 5)</label>
                        <select name="rating" id="testimonialRating" class="form-select">
                            @for ($i = 1; $i <= 5; $i++)
                                <option value="{{ $i }}"
                                    {{ old('rating', $editItem->rating ?? 1) == $i ? 'selected' : '' }}>
                                    {{ $i }} Star{{ $i > 1 ? 's' : '' }}
                                </option>
                            @endfor
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="testimonialParagraph" class="form-label">Paragraph</label>
                        <textarea name="paragraph" id="testimonialParagraph" rows="4"
                            class="form-control @error('paragraph') is-invalid @enderror">{{ old('paragraph', $editItem->paragraph ?? '') }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label for="testimonialImage" class="form-label">Image</label>
                        <input type="file" name="image" id="testimonialImage"
                            class="form-control @error('image') is-invalid @enderror">
                        @if ($editItem && $editItem->image)
                            <!--<img src="{{ asset($editItem->image) }}" alt="Image"-->
                            <!--    style="max-width: 100px; margin-top: 10px;">-->
                            <img src="{{ url('public/' . $editItem->image) }}" alt="Image" style="max-width: 80px;">
                        @endif
                    </div>

                    <button type="submit" class="btn btn-primary">{{ $editItem ? 'Update' : 'Add' }}</button>
                    @if ($editItem)
                        <a href="{{ route('cms.testimonial.view') }}" class="btn btn-secondary">Cancel</a>
                    @endif
                </form>
            </div>
        </div>
    </div>
@endsection
