{{-- Admin Forum Moderation View: review all forum topics and delete violating threads --}}
@extends('layouts.admin')

@section('content')
<div class="card border-0 shadow-sm p-4 animate__animated animate__fadeIn">
    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-2">
        <div>
            <h3 class="fw-bold text-dark mb-1"><i class="fas fa-comment-slash text-warning me-2"></i>Forum Thread Moderation</h3>
            <p class="text-secondary mb-0 small">Review and remove inappropriate topics or community posts</p>
        </div>
    </div>

    {{-- Forum posts table showing author role badges, timestamps, and delete controls --}}
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Thread Title</th>
                    <th>Author</th>
                    <th>Role</th>
                    <th>Created On</th>
                    <th>Short Description</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @if ($all_posts->count() > 0)
                    @foreach ($all_posts as $row)
                        <tr>
                            <td class="fw-bold text-dark">{{ $row->title }}</td>
                            <td>{{ $row->user->name }}</td>
                            <td>
                                @if ($row->user->role === 'admin')
                                    <span class="badge bg-danger">Admin</span>
                                @elseif ($row->user->role === 'volunteer')
                                    <span class="badge bg-success">Volunteer</span>
                                @elseif ($row->user->role === 'vet')
                                    <span class="badge bg-info">Vet</span>
                                @else
                                    <span class="badge bg-secondary">User</span>
                                @endif
                            </td>
                            <td class="small text-muted">{{ $row->created_at->format('M d, Y - h:i A') }}</td>
                            <td class="small text-secondary text-truncate" style="max-width: 250px;">
                                {{ $row->content }}
                            </td>
                            <td class="text-end">
                                <form method="POST" action="{{ route('admin.forum.destroy', $row->id) }}" class="d-inline" onsubmit="return confirm('Delete this forum post thread permanently?');">
@csrf
                                    <input type="hidden" name="post_id" value="{{ $row->id }}">
                                    <button type="submit" name="delete_post" class="btn btn-sm btn-outline-danger">
                                        <i class="fas fa-trash-alt me-1"></i>Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">No forum posts found.</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
@endsection
