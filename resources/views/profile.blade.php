{{-- Account Profile Settings page: update name, email, and optional password --}}
@extends('layouts.app')

@section('content')
<div class="row justify-content-center my-4 animate__animated animate__fadeIn">
    <div class="col-lg-6 col-md-8">
        <div class="card shadow-sm border-0 p-4">
            <div class="card-body">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="bg-primary-subtle text-primary rounded-3 p-3">
                        <i class="fas fa-user-cog fs-3"></i>
                    </div>
                    <div>
                        <h3 class="fw-bold text-dark mb-0">My Profile</h3>
                        <p class="text-secondary mb-0 small">Update your personal account credentials and security settings</p>
                    </div>
                </div>

                {{-- Display the first validation error if profile update fails --}}
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i>{{ $errors->first() }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                {{-- Profile update form protected by @csrf token --}}
                <form method="POST" action="{{ route('profile.update') }}">
@csrf
                    <!-- Name -->
                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Full Name</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="fas fa-user text-muted"></i></span>
                            <input type="text" class="form-control" id="name" name="name" required value="{{ old('name', $user->name) }}">
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Email Address</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="fas fa-envelope text-muted"></i></span>
                            <input type="email" class="form-control" id="email" name="email" required value="{{ old('email', $user->email) }}">
                        </div>
                    </div>

                    <!-- User Role (Read Only) -->
                    <div class="mb-4">
                        <label class="form-label fw-semibold d-block">Account Role</label>
                        <span class="badge bg-secondary-subtle text-secondary border px-3 py-2 text-uppercase font-monospace">{{ $user->role }}</span>
                        <p class="text-muted small mt-1">Contact administrators if you wish to change your verified system role.</p>
                    </div>

                    <hr class="my-4">
                    <h5 class="fw-bold mb-3 text-dark"><i class="fas fa-key me-2 text-primary"></i>Change Password</h5>
                    <p class="text-secondary small mb-3">Leave blank if you do not wish to modify your current password.</p>

                    <!-- New Password -->
                    <div class="mb-3">
                        <label for="password_new" class="form-label fw-semibold">New Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="fas fa-lock text-muted"></i></span>
                            <input type="password" class="form-control" id="password_new" name="password_new" placeholder="Enter new password">
                        </div>
                    </div>

                    <!-- Confirm Password -->
                    <div class="mb-4">
                        <label for="password_confirm" class="form-label fw-semibold">Confirm New Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="fas fa-lock text-muted"></i></span>
                            <input type="password" class="form-control" id="password_confirm" name="password_confirm" placeholder="Repeat new password">
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-3 mt-4">
                        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">Cancel</a>
                        <button type="submit" name="update_profile" class="btn btn-primary"><i class="fas fa-save me-2"></i>Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
