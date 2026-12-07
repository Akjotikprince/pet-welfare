{{-- Admin Dashboard View: system-wide counts, recent users table, and quick moderation links --}}
@extends('layouts.admin')

@section('content')
<div class="animate__animated animate__fadeIn">
    <div class="mb-4">
        <h2 class="fw-bold text-dark mb-1"><i class="fas fa-tachometer-alt me-2 text-primary"></i>Admin Overview Panel</h2>
        <p class="text-secondary mb-0 small">Operational metrics and user profiles moderation</p>
    </div>

    {{-- Top 6 summary metric cards across all platform tables --}}
    <!-- Metrics Cards -->
    <div class="row g-4 mb-5">
        <div class="col-md-4 col-lg-2">
            <div class="card p-3 border-0 shadow-sm text-center">
                <i class="fas fa-users text-primary fs-3 mb-2"></i>
                <h3 class="fw-bold text-dark mb-0">{{ $users_count }}</h3>
                <span class="text-muted small">Total Users</span>
            </div>
        </div>
        <div class="col-md-4 col-lg-2">
            <div class="card p-3 border-0 shadow-sm text-center">
                <i class="fas fa-bullhorn text-danger fs-3 mb-2"></i>
                <h3 class="fw-bold text-dark mb-0">{{ $lost_count }}</h3>
                <span class="text-muted small">Lost Reports</span>
            </div>
        </div>
        <div class="col-md-4 col-lg-2">
            <div class="card p-3 border-0 shadow-sm text-center">
                <i class="fas fa-eye text-success fs-3 mb-2"></i>
                <h3 class="fw-bold text-dark mb-0">{{ $found_count }}</h3>
                <span class="text-muted small">Spotted Pets</span>
            </div>
        </div>
        <div class="col-md-4 col-lg-2">
            <div class="card p-3 border-0 shadow-sm text-center">
                <i class="fas fa-hand-holding-heart text-info fs-3 mb-2"></i>
                <h3 class="fw-bold text-dark mb-0">{{ $adopt_count }}</h3>
                <span class="text-muted small">Adoptions</span>
            </div>
        </div>
        <div class="col-md-4 col-lg-2">
            <div class="card p-3 border-0 shadow-sm text-center">
                <i class="fas fa-comments text-warning fs-3 mb-2"></i>
                <h3 class="fw-bold text-dark mb-0">{{ $forum_count }}</h3>
                <span class="text-muted small">Forum Topics</span>
            </div>
        </div>
        <div class="col-md-4 col-lg-2">
            <div class="card p-3 border-0 shadow-sm text-center">
                <i class="fas fa-user-md text-secondary fs-3 mb-2"></i>
                <h3 class="fw-bold text-dark mb-0">{{ $vets_count }}</h3>
                <span class="text-muted small">Listed Vets</span>
            </div>
        </div>
    </div>

    {{-- Bottom split row: 5 newest members on left, admin shortcuts on right --}}
    <!-- Split Columns -->
    <div class="row g-4">
        <!-- User Management Summary -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-2">
                    <h5 class="fw-bold text-dark mb-0"><i class="fas fa-users me-2 text-primary"></i>Recently Joined Users</h5>
                    <a href="{{ route('admin.users') }}" class="btn btn-sm btn-outline-primary">Manage Users</a>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Registered On</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recent_users as $r_user)
                                <tr>
                                    <td class="fw-bold text-dark">{{ $r_user->name }}</td>
                                    <td>{{ $r_user->email }}</td>
                                    <td>
                                        @if ($r_user->role === 'admin')
                                            <span class="badge bg-danger">Admin</span>
                                        @elseif ($r_user->role === 'volunteer')
                                            <span class="badge bg-success">Volunteer</span>
                                        @elseif ($r_user->role === 'vet')
                                            <span class="badge bg-info">Vet</span>
                                        @else
                                            <span class="badge bg-secondary">User</span>
                                        @endif
                                    </td>
                                    <td class="small text-muted">{{ $r_user->created_at->format('M d, Y - h:i A') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Management Shortcuts -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm p-4 h-100">
                <h5 class="fw-bold text-dark mb-4 border-bottom pb-2"><i class="fas fa-cogs me-2 text-secondary"></i>Administrative Shortcuts</h5>
                <div class="d-grid gap-3">
                    <a href="{{ route('admin.users') }}" class="btn btn-outline-dark p-3 text-start hover-shadow">
                        <h6 class="fw-bold mb-1"><i class="fas fa-user-shield me-2 text-danger"></i>Manage Users & Permissions</h6>
                        <span class="text-secondary small">Edit user profile roles, view active profiles or remove members.</span>
                    </a>
                    
                    <a href="{{ route('admin.reports') }}" class="btn btn-outline-dark p-3 text-start hover-shadow">
                        <h6 class="fw-bold mb-1"><i class="fas fa-folder-open me-2 text-warning"></i>Manage Lost & Spotted Reports</h6>
                        <span class="text-secondary small">Moderate active missing pet flyers and spotter reports.</span>
                    </a>

                    <a href="{{ route('admin.adoptions') }}" class="btn btn-outline-dark p-3 text-start hover-shadow">
                        <h6 class="fw-bold mb-1"><i class="fas fa-heart me-2 text-info"></i>Manage Adoption Listings</h6>
                        <span class="text-secondary small">Approve listings or update adopted Companion cards.</span>
                    </a>
                    
                    <a href="{{ route('admin.forum') }}" class="btn btn-outline-dark p-3 text-start hover-shadow">
                        <h6 class="fw-bold mb-1"><i class="fas fa-comment-slash me-2 text-primary"></i>Moderate Forum Posts</h6>
                        <span class="text-secondary small">Review community questions, comments, or delete violating threads.</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
