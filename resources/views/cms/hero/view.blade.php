@extends('layouts.app')

@section('content')
    <div class="container">
        <!-- Page Header with Add Button -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div class="card-title mb-0">Hero Table</div>
                <a href="{{ route('cms.hero.create') }}" class="btn btn-black custom-hover">Add New</a>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover align-middle">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Image</th>
                                <th>Greetings</th>
                                <th>Title</th>
                                <th>Paragraph</th>
                                <th>Button 1</th>
                                <th>Button 2</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($heroes as $index => $hero)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        @if ($hero->image)
                                            <!--<img src="{{ asset($hero->image) }}" width="80" class="img-thumbnail"-->
                                            <!--    alt="Hero Image">-->
                                            <img src="{{ asset('public/' . $hero->image) }}" height="60" alt="Image">
                                        @else
                                            <span class="text-muted">No Image</span>
                                        @endif
                                    </td>
                                    <td>{{ $hero->greetings }}</td>
                                    <td>{{ $hero->title }}</td>
                                    <td>{{ $hero->paragraph }}</td>
                                    <td>
                                        <strong>{{ $hero->button_1_text }}</strong><br>
                                        <a href="{{ $hero->button_1_url }}" target="_blank">{{ $hero->button_1_url }}</a>
                                    </td>
                                    <td>
                                        <strong>{{ $hero->button_2_text }}</strong><br>
                                        <a href="{{ $hero->button_2_url }}" target="_blank">{{ $hero->button_2_url }}</a>
                                    </td>
                                    <td>
                                        <!-- Edit Icon Link -->
                                        <a href="{{ route('cms.hero.edit', $hero->id) }}" title="Edit"
                                            style="color: #0d6efd; font-size: 1.1rem; text-decoration: none;">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <!-- Delete Icon Form -->
                                        <form action="{{ route('cms.hero.delete', $hero->id) }}" method="POST"
                                            style="display:inline-block; margin-left: 10px;"
                                            onsubmit="return confirm('Are you sure you want to delete this item?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="Delete"
                                                style="border:none; background:none; padding:0; color: #dc3545; font-size: 1.1rem; cursor: pointer;">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted">No records found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
