@extends('layouts.app')

@section('content')
    <div class="container">

        {{-- Success/Error --}}
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        {{-- HEADING --}}
        <div class="card mb-4">
            <div class="card-header">Update Heading</div>
            <div class="card-body">
                <form method="POST" action="{{ route('cms.howitwork.storeOrUpdate') }}">
                    @csrf
                    <input type="hidden" name="section" value="heading">
                    <div class="mb-3">
                        <label>Heading</label>
                        <input type="text" name="heading" class="form-control"
                            value="{{ old('heading', $heading->title ?? '') }}" required>
                    </div>
                    <button class="btn btn-primary">Save Heading</button>
                </form>
            </div>
        </div>

        {{-- STEPS --}}
        @for ($i = 1; $i <= 3; $i++)
            @php
                $step = $steps->where('position', $i)->first();
            @endphp
            <div class="card mb-4">
                <div class="card-header">Step {{ $i }}</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('cms.howitwork.storeOrUpdate') }}">
                        @csrf
                        <input type="hidden" name="section" value="step">
                        <input type="hidden" name="position" value="{{ $i }}">
                        @if ($step)
                            <input type="hidden" name="step_id" value="{{ $step->id }}">
                        @endif

                        <div class="mb-3">
                            <label>Title</label>
                            <input type="text" name="title" class="form-control"
                                value="{{ old('title', $step->title ?? '') }}" required>
                        </div>
                        <div class="mb-3">
                            <label>Paragraph</label>
                            <textarea name="paragraph" class="form-control" required>{{ old('paragraph', $step->paragraph ?? '') }}</textarea>
                        </div>
                        <button class="btn btn-primary">Save Step</button>
                    </form>
                </div>
            </div>
        @endfor

    </div>
@endsection
