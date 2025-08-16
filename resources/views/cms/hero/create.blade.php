@extends('layouts.app')
@section('content')
    <div class="container">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Add Hero Section</h4>
                </div>
                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <form method="POST" action="{{ route('cms.hero.store') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label>Image</label>
                            <input type="file" name="image" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label>Greetings</label>
                            <input type="text" name="greetings" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Title</label>
                            <input type="text" name="title" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Paragraph</label>
                            <textarea name="paragraph" class="form-control" rows="5" required></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Button One Text</label>
                                <input type="text" name="button_1_text" class="form-control">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Button One URL</label>
                                <input type="url" name="button_1_url" class="form-control">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Button Two Text</label>
                                <input type="text" name="button_2_text" class="form-control">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Button Two URL</label>
                                <input type="url" name="button_2_url" class="form-control">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">Submit</button>
                        <a href="{{ route('cms.hero.view') }}" class="btn btn-secondary">Cancel</a>
                    </form>


                </div>
            </div>
        </div>
    </div>
@endsection
