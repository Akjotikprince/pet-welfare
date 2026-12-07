{{-- User Login View: submits email & password to AuthController@login --}}
@extends('layouts.app')

@section('content')
<div class="row justify-content-center my-5 animate__animated animate__fadeIn">
    <div class="col-md-5">
        <div class="card p-4 shadow-lg border-0">
            <div class="card-body">
                <div class="text-center mb-4">
                    <i class="fas fa-paw text-primary fs-1 mb-2"></i>
                    <h3 class="fw-bold text-dark">Welcome Back</h3>
                    <p class="text-muted small">Login to manage your pet reports and adoptions</p>
                </div>

                {{-- Show validation/authentication errors (e.g. invalid password) --}}
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i>{{ $errors->first() }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                {{-- Login form with CSRF protection and old email repopulation --}}
                <form method="POST" action="{{ route('login.post') }}">
@csrf
                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Email address</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="fas fa-envelope text-muted"></i></span>
                            <input type="email" class="form-control" id="email" name="email" placeholder="name@example.com" required value="{{ old('email') }}">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label fw-semibold">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="fas fa-lock text-muted"></i></span>
                            <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required>
                        </div>
                    </div>

                    <button class="btn btn-primary w-100 py-2 fw-semibold mb-3" name="login" type="submit">
                        <i class="fas fa-sign-in-alt me-2"></i>Login
                    </button>

                    <div class="text-center mt-3">
                        <span class="text-muted small">Don't have an account? </span>
                        <a href="{{ route('register') }}" class="text-primary fw-bold text-decoration-none small">Register Here</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
