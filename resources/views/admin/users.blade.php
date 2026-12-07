{{-- Admin User Management View: update member roles inline or delete non-self accounts --}}
@extends('layouts.admin')

@section('content')
<div class="card border-0 shadow-sm p-4 animate__animated animate__fadeIn">
    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-2">
        <div>
            <h3 class="fw-bold text-dark mb-1"><i class="fas fa-users-cog text-danger me-2"></i>User Directory Management</h3>
            <p class="text-secondary mb-0 small">Update member permissions, roles, or remove accounts from the platform</p>
        </div>
    </div>

    {{-- Users table with auto-submitting role selector and delete confirmation --}}
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>User ID</th>
                    <th>Full Name</th>
                    <th>Email Address</th>
                    <th>User Role</th>
                    <th>Registered On</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @if ($users->count() > 0)
                    @foreach ($users as $row)
                        <tr>
                            <td>#{{ $row->id }}</td>
                            <td class="fw-bold text-dark">{{ $row->name }}</td>
                            <td>{{ $row->email }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.users.role', $row->id) }}" class="d-flex align-items-center gap-2">
@csrf
                                    <input type="hidden" name="user_id" value="{{ $row->id }}">
                                    <select class="form-select form-select-sm w-auto" name="role" onchange="this.form.submit()">
                                        <option value="user" {{ ($row->role === 'user') ? 'selected' : '' }}>User</option>
                                        <option value="volunteer" {{ ($row->role === 'volunteer') ? 'selected' : '' }}>Volunteer</option>
                                        <option value="vet" {{ ($row->role === 'vet') ? 'selected' : '' }}>Vet</option>
                                        <option value="admin" {{ ($row->role === 'admin') ? 'selected' : '' }}>Admin</option>
                                    </select>
                                    <input type="hidden" name="update_role" value="1">
                                </form>
                            </td>
                            <td class="small text-muted">{{ $row->created_at->format('M d, Y - h:i A') }}</td>
                            <td class="text-end">
                                @if ($row->id != auth()->id())
                                    <form method="POST" action="{{ route('admin.users.destroy', $row->id) }}" onsubmit="return confirm('Are you sure you want to delete this user? All their lost/found reports and forum threads will also be deleted.');" class="d-inline">
@csrf
                                        <input type="hidden" name="user_id" value="{{ $row->id }}">
                                        <button type="submit" name="delete_user" class="btn btn-sm btn-outline-danger">
                                            <i class="fas fa-trash-alt me-1"></i>Delete
                                        </button>
                                    </form>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary small py-2 px-3 border"><i class="fas fa-lock me-1"></i>You (Admin)</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">No users found.</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
@endsection
