@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Edit Hero Section</h4>
                </div>
                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <form method="POST" action="{{ route('cms.hero.update', $hero->id) }}" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label>Image</label>
                            <input type="file" name="image" class="form-control" id="imageInput">
                            @if ($hero->image)
                                <!--<img id="imagePreview" src="{{ url($hero->image) }}" alt="Current Image" height="100"-->
                                <!--    class="mt-2">-->
                                 <img "imagePreview" src="{{ asset('public/' . $hero->image) }}" height="100" alt="Image">
                            @else
                                <img id="imagePreview" src="#" alt="Preview" height="100" class="mt-2"
                                    style="display:none;">
                            @endif
                        </div>


                        <div class="mb-3">
                            <label>Greetings</label>
                            <input type="text" name="greetings" class="form-control" value="{{ $hero->greetings }}"
                                required>
                        </div>

                        <div class="mb-3">
                            <label>Title</label>
                            <input type="text" name="title" class="form-control" value="{{ $hero->title }}" required>
                        </div>

                        <div class="mb-3">
                            <label>Paragraph</label>
                            <textarea name="paragraph" class="form-control" rows="5" required>{{ $hero->paragraph }}</textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Button One Text</label>
                                <input type="text" name="button_1_text" class="form-control"
                                    value="{{ $hero->button_1_text }}">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Button One URL</label>
                                <input type="url" name="button_1_url" class="form-control"
                                    value="{{ $hero->button_1_url }}">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Button Two Text</label>
                                <input type="text" name="button_2_text" class="form-control"
                                    value="{{ $hero->button_2_text }}">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Button Two URL</label>
                                <input type="url" name="button_2_url" class="form-control"
                                    value="{{ $hero->button_2_url }}">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="{{ route('cms.hero.view') }}" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
