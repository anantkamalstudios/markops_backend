@extends('layouts.app')

@section('content')
    <div class="container">

        {{-- Blogs List --}}
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">Blogs</h5>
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
                                <th>Title</th>
                                <th>Tag</th>
                                <th>Author</th>
                                <th>Published At</th>
                                <th style="width: 120px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($items as $item)
                                <tr>
                                    <td>
                                        @if ($item->image)
                                            <!--<img src="{{ asset($item->image) }}" alt="Image" style="max-width: 100px;">-->
                                            <img src="{{ url('public/' . $item->image) }}" alt="Image" style="max-width: 80px;">
                                        @else
                                            No Image
                                        @endif
                                    </td>
                                    <td>{{ $item->title }}</td>
                                    <td>{{ $item->tag }}</td>
                                    <td>{{ $item->author }}</td>
                                    <td>{{ $item->published_at ? $item->published_at->format('M d, Y') : '-' }}</td>
                                    <td>
                                        <a href="{{ route('cms.blog.view', ['edit' => $item->id]) }}" title="Edit"
                                            style="color: #0d6efd; font-size: 1.2rem;">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('cms.blog.delete') }}" method="POST"
                                            style="display:inline-block; margin-left: 10px;"
                                            onsubmit="return confirm('Are you sure?')">
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" name="id" value="{{ $item->id }}">
                                            <button type="submit" title="Delete"
                                                style="border:none; background:none; padding:0; color:#dc3545; font-size:1.2rem; cursor:pointer;">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p>No blogs found.</p>
                @endif
            </div>
        </div>

        {{-- Add/Edit Blog Form --}}
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">{{ $editItem ? 'Edit Blog' : 'Add Blog' }}</h5>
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

                <form action="{{ route('cms.blog.storeOrUpdate') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @if ($editItem)
                        <input type="hidden" name="id" value="{{ $editItem->id }}">
                    @endif

                    <div class="mb-3">
                        <label for="blogTitle" class="form-label">Title</label>
                        <input type="text" id="blogTitle" name="title" class="form-control"
                            value="{{ old('title', $editItem->title ?? '') }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="blogTag" class="form-label">Tag</label>
                        <input type="text" id="blogTag" name="tag" class="form-control"
                            value="{{ old('tag', $editItem->tag ?? '') }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control summernote" rows="6">{{ old('description', $editItem->description ?? '') }}</textarea>
                    </div>


                    <div class="mb-3">
                        <label for="blogImage" class="form-label">Image</label>
                        <input type="file" id="blogImage" name="image" class="form-control" accept="image/*">
                        @if (!empty($editItem->image))
                            <!--<img src="{{ asset($editItem->image) }}" alt="Image"-->
                            <!--    style="max-width: 150px; margin-top: 10px;">-->
                            <img src="{{ url('public/' . $editItem->image) }}" alt="Image" style="max-width: 80px;">
                        @endif
                    </div>

                    <button type="submit" class="btn btn-primary">{{ $editItem ? 'Update Blog' : 'Add Blog' }}</button>
                    @if ($editItem)
                        <a href="{{ route('cms.blog.view') }}" class="btn btn-secondary">Cancel</a>
                    @endif
                </form>
            </div>
        </div>

    </div>
@endsection
