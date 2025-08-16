@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Edit Client</h4>
                </div>
                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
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


                    <form method="POST" action="{{ route('cms.clients.update', $client->id) }}"
                        enctype="multipart/form-data">
                        @csrf
                        @method('POST') {{-- If using PUT/PATCH route, change to @method('PUT') --}}

                        {{-- Image Upload --}}
                        <div class="mb-3">
                            <label for="image" class="form-label">Client Image</label>
                            <input type="file" name="image" id="image"
                                class="form-control @error('image') is-invalid @enderror">
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            @if ($client->image)
                                <div class="mt-2">
                                    <!--<img id="imagePreview" src="{{ url($client->image) }}" alt="Current Image"-->
                                    <!--    height="100" class="mt-2">-->
                                         <img src="{{ asset('public/uploads/clients/' . $client->image) }}" height="60" alt="Image">
                                </div>
                            @endif
                        </div>

                        {{-- Title Input --}}
                        <div class="mb-3">
                            <label for="title" class="form-label">Client Title</label>
                            <input type="text" name="title" id="title" value="{{ old('title', $client->title) }}"
                                class="form-control @error('title') is-invalid @enderror" required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Buttons --}}
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Update Client</button>
                            <a href="{{ route('cms.clients.view') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>


                </div>
            </div>
        </div>
    </div>
@endsection
