@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">Users</h5>
            </div>
            <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if ($users->count())
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($users as $user)
                                    <tr>
                                        <td>{{ $user->id }}</td>
                                        <td>{{ $user->name }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td>
                                            <!-- Button trigger modal -->
                                            <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                                data-bs-target="#userModal{{ $user->id }}">
                                                View Details
                                            </button>

                                            <form action="{{ route('users.destroy', $user->id) }}" method="POST"
                                                style="display:inline-block;"
                                                onsubmit="return confirm('Are you sure you want to delete this user?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" title="Delete" class="btn btn-sm btn-danger">
                                                    Delete
                                                </button>
                                            </form>




                                            <!-- Modal -->
                                            <div class="modal fade" id="userModal{{ $user->id }}" tabindex="-1"
                                                aria-labelledby="userModalLabel{{ $user->id }}" aria-hidden="true">
                                                <div class="modal-dialog modal-lg">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="userModalLabel{{ $user->id }}">
                                                                User Details: {{ $user->name }}
                                                            </h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                                aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="table-responsive">
                                                                <table class="table table-bordered">
                                                                    <tbody>
                                                                        {{-- Required Fields --}}
                                                                        <tr>
                                                                            <th>ID</th>
                                                                            <td>{{ $user->id }}</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th>Name</th>
                                                                            <td>{{ $user->name }}</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th>Email</th>
                                                                            <td>{{ $user->email }}</td>
                                                                        </tr>

                                                                        {{-- Optional Fields --}}
                                                                        @if ($user->membership)
                                                                            <tr>
                                                                                <th>Membership</th>
                                                                                <td>{{ $user->membership }}</td>
                                                                            </tr>
                                                                        @endif

                                                                        @if ($user->role)
                                                                            <tr>
                                                                                <th>Role</th>
                                                                                <td>{{ $user->role }}</td>
                                                                            </tr>
                                                                        @endif

                                                                        @if ($user->purpose)
                                                                            <tr>
                                                                                <th>Purpose</th>
                                                                                <td>{{ $user->purpose }}</td>
                                                                            </tr>
                                                                        @endif

                                                                        @if ($user->company_type)
                                                                            <tr>
                                                                                <th>Company Type</th>
                                                                                <td>{{ $user->company_type }}</td>
                                                                            </tr>
                                                                        @endif

                                                                        @if ($user->din)
                                                                            <tr>
                                                                                <th>DIN</th>
                                                                                <td>{{ $user->din }}</td>
                                                                            </tr>
                                                                        @endif

                                                                        @if ($user->gst)
                                                                            <tr>
                                                                                <th>GST</th>
                                                                                <td>{{ $user->gst }}</td>
                                                                            </tr>
                                                                        @endif

                                                                        @if ($user->tan)
                                                                            <tr>
                                                                                <th>TAN</th>
                                                                                <td>{{ $user->tan }}</td>
                                                                            </tr>
                                                                        @endif

                                                                        @if ($user->company_reg)
                                                                            <tr>
                                                                                <th>Company Reg</th>
                                                                                <td>{{ $user->company_reg }}</td>
                                                                            </tr>
                                                                        @endif

                                                                        @if ($user->deed)
                                                                            <tr>
                                                                                <th>Deed</th>
                                                                                <td>{{ $user->deed }}</td>
                                                                            </tr>
                                                                        @endif

                                                                        @if ($user->domain)
                                                                            <tr>
                                                                                <th>Domain</th>
                                                                                <td>{{ $user->domain }}</td>
                                                                            </tr>
                                                                        @endif

                                                                        @if ($user->website)
                                                                            <tr>
                                                                                <th>Website</th>
                                                                                <td><a href="{{ $user->website }}"
                                                                                        target="_blank">{{ $user->website }}</a>
                                                                                </td>
                                                                            </tr>
                                                                        @endif

                                                                        @if ($user->research_category)
                                                                            <tr>
                                                                                <th>Research Category</th>
                                                                                <td>{{ $user->research_category }}</td>
                                                                            </tr>
                                                                        @endif

                                                                        {{-- Social URLs --}}
                                                                        @if ($user->facebook_url)
                                                                            <tr>
                                                                                <th>Facebook</th>
                                                                                <td><a href="{{ $user->facebook_url }}"
                                                                                        target="_blank">{{ $user->facebook_url }}</a>
                                                                                </td>
                                                                            </tr>
                                                                        @endif

                                                                        @if ($user->instagram_url)
                                                                            <tr>
                                                                                <th>Instagram</th>
                                                                                <td><a href="{{ $user->instagram_url }}"
                                                                                        target="_blank">{{ $user->instagram_url }}</a>
                                                                                </td>
                                                                            </tr>
                                                                        @endif

                                                                        @if ($user->youtube_url)
                                                                            <tr>
                                                                                <th>YouTube</th>
                                                                                <td><a href="{{ $user->youtube_url }}"
                                                                                        target="_blank">{{ $user->youtube_url }}</a>
                                                                                </td>
                                                                            </tr>
                                                                        @endif

                                                                        @if ($user->medium)
                                                                            <tr>
                                                                                <th>Medium</th>
                                                                                <td><a href="{{ $user->medium }}"
                                                                                        target="_blank">{{ $user->medium }}</a>
                                                                                </td>
                                                                            </tr>
                                                                        @endif

                                                                        @if ($user->pinterest_url)
                                                                            <tr>
                                                                                <th>Pinterest</th>
                                                                                <td><a href="{{ $user->pinterest_url }}"
                                                                                        target="_blank">{{ $user->pinterest_url }}</a>
                                                                                </td>
                                                                            </tr>
                                                                        @endif

                                                                        {{-- Dates --}}
                                                                        @if ($user->created_at)
                                                                            <tr>
                                                                                <th>Created At</th>
                                                                                <td>{{ $user->created_at }}</td>
                                                                            </tr>
                                                                        @endif

                                                                        @if ($user->updated_at)
                                                                            <tr>
                                                                                <th>Updated At</th>
                                                                                <td>{{ $user->updated_at }}</td>
                                                                            </tr>
                                                                        @endif

                                                                        {{-- Fallback --}}
                                                                        @if (
                                                                            !$user->membership &&
                                                                                !$user->role &&
                                                                                !$user->purpose &&
                                                                                !$user->company_type &&
                                                                                !$user->din &&
                                                                                !$user->gst &&
                                                                                !$user->tan &&
                                                                                !$user->company_reg &&
                                                                                !$user->deed &&
                                                                                !$user->domain &&
                                                                                !$user->website &&
                                                                                !$user->research_category &&
                                                                                !$user->facebook_url &&
                                                                                !$user->instagram_url &&
                                                                                !$user->youtube_url &&
                                                                                !$user->medium &&
                                                                                !$user->pinterest_url)
                                                                            <tr>
                                                                                <td colspan="2">No additional details
                                                                                    available.</td>
                                                                            </tr>
                                                                        @endif
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-primary"
                                                                data-bs-dismiss="modal">Close</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- End Modal -->
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p>No users found.</p>
                @endif
            </div>
        </div>
    </div>
@endsection
