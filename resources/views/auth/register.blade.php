{{-- User Registration View: allows joining as User, Volunteer, or Veterinarian --}}
@extends('layouts.app')

@section('content')
<div class="row justify-content-center my-5 animate__animated animate__fadeIn">
    <div class="col-md-6 col-lg-5">
        <div class="card p-4 shadow-lg border-0">
            <div class="card-body">
                <div class="text-center mb-4">
                    <i class="fas fa-user-plus text-primary fs-1 mb-2"></i>
                    <h3 class="fw-bold text-dark">Create Account</h3>
                    <p class="text-muted small">Join our network of pet lovers and helpers</p>
                </div>

                {{-- Display validation errors (e.g. duplicate email or short password) --}}
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i>{{ $errors->first() }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                {{-- Registration form posting to AuthController@register --}}
                <form method="POST" action="{{ route('register.post') }}">
@csrf
                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Full Name</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="fas fa-user text-muted"></i></span>
                            <input type="text" class="form-control" id="name" name="name" placeholder="John Doe" required value="{{ old('name') }}">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Email Address</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="fas fa-envelope text-muted"></i></span>
                            <input type="email" class="form-control" id="email" name="email" placeholder="john@example.com" required value="{{ old('email') }}">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="role" class="form-label fw-semibold">I want to join as a</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="fas fa-briefcase text-muted"></i></span>
                            <select class="form-select" id="role" name="role" required>
                                <option value="user" {{ old('role') == 'user' ? 'selected' : '' }}>Pet Owner / General User</option>
                                <option value="volunteer" {{ old('role') == 'volunteer' ? 'selected' : '' }}>Volunteer Rescuer</option>
                                <option value="vet" {{ old('role') == 'vet' ? 'selected' : '' }}>Veterinarian Doctor</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label fw-semibold">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="fas fa-lock text-muted"></i></span>
                            <input type="password" class="form-control" id="password" name="password" placeholder="At least 6 characters" required>
                        </div>
                    </div>

                    <button class="btn btn-primary w-100 py-2 fw-semibold mb-3" name="register" type="submit">
                        <i class="fas fa-user-plus me-2"></i>Sign Up
                    </button>

                    <div class="text-center mt-3">
                        <span class="text-muted small">Already have an account? </span>
                        <a href="{{ route('login') }}" class="text-primary fw-bold text-decoration-none small">Login Here</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
