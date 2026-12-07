{{-- Main public layout template inherited by all non-admin pages --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'PetWelfare - Community Pet Care & Welfare')</title>
    <!-- Bootstrap 5.3.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Animate.css for smooth entrance transitions -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <!-- Custom Style CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body>

{{-- Top navigation bar with active link highlighting and auth menu --}}
<!-- Navigation Header -->
<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            <i class="fas fa-paw text-primary"></i>
            <span>PetWelfare</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('lost.*') ? 'active' : '' }}" href="{{ route('lost.index') }}">Lost Pets</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('found.*') ? 'active' : '' }}" href="{{ route('found.index') }}">Found Pets</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('adoption.*') ? 'active' : '' }}" href="{{ route('adoption.index') }}">Adoption</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('vets.*') ? 'active' : '' }}" href="{{ route('vets.index') }}">Vets</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('forum.*') ? 'active' : '' }}" href="{{ route('forum.index') }}">Forum</a>
                </li>
            </ul>

            {{-- Authenticated user dropdown menu vs. guest Login/Register buttons --}}
            <div class="d-flex align-items-center gap-2">
                @auth
                    <div class="dropdown">
                        <button class="btn btn-outline-dark dropdown-toggle d-flex align-items-center gap-2" type="button" id="userMenuDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-user-circle fs-5 text-primary"></i>
                            <span>{{ auth()->user()->name }}</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2" aria-labelledby="userMenuDropdown">
                            <li><a class="dropdown-item py-2" href="{{ route('dashboard') }}"><i class="fas fa-columns me-2 text-muted"></i>Dashboard</a></li>
                            <li><a class="dropdown-item py-2" href="{{ route('profile') }}"><i class="fas fa-user-cog me-2 text-muted"></i>My Profile</a></li>
                            @if (auth()->user()->role === 'admin')
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item py-2 text-danger fw-bold" href="{{ route('admin.dashboard') }}"><i class="fas fa-shield-alt me-2"></i>Admin Panel</a></li>
                            @endif
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item py-2" href="{{ route('logout') }}"><i class="fas fa-sign-out-alt me-2 text-muted"></i>Logout</a></li>
                        </ul>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="btn btn-link text-decoration-none nav-link px-3">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-primary">Register</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

{{-- Session flash alerts for success and error feedback --}}
<div class="container my-4">
    <!-- Flash Messages -->
    @if (session('success_message'))
        <div class="alert alert-success alert-dismissible fade show animate__animated animate__fadeIn" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success_message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if (session('error_message'))
        <div class="alert alert-danger alert-dismissible fade show animate__animated animate__fadeIn" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error_message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
</div>

{{-- Child view content gets injected here via @section('content') --}}
@yield('content')

    {{-- Site-wide dark footer with quick links and emergency contact --}}
    <footer class="mt-auto py-5 bg-dark text-light">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <h5 class="text-primary fw-bold mb-3"><i class="fas fa-paw me-2"></i>PetWelfare</h5>
                    <p class="text-secondary small">
                        Empowering local communities to protect, rescue, and find homes for pets in need. Connect with veterinarians, volunteers, and pet lovers near you.
                    </p>
                </div>
                <div class="col-md-2 offset-md-1">
                    <h6 class="fw-bold mb-3">Quick Links</h6>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('home') }}" class="text-secondary small d-block mb-2">Home</a></li>
                        <li><a href="{{ route('lost.index') }}" class="text-secondary small d-block mb-2">Lost Reports</a></li>
                        <li><a href="{{ route('found.index') }}" class="text-secondary small d-block mb-2">Found Reports</a></li>
                        <li><a href="{{ route('adoption.index') }}" class="text-secondary small d-block mb-2">Adoptions</a></li>
                    </ul>
                </div>
                <div class="col-md-2">
                    <h6 class="fw-bold mb-3">Resources</h6>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('vets.index') }}" class="text-secondary small d-block mb-2">Find a Vet</a></li>
                        <li><a href="{{ route('forum.index') }}" class="text-secondary small d-block mb-2">Community Forum</a></li>
                        <li><a href="{{ route('dashboard') }}" class="text-secondary small d-block mb-2">Dashboard</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h6 class="fw-bold mb-3">Emergency Contact</h6>
                    <p class="text-secondary small mb-2"><i class="fas fa-phone me-2 text-primary"></i> 1-800-PET-HELP</p>
                    <p class="text-secondary small mb-2"><i class="fas fa-envelope me-2 text-primary"></i> support@petwelfare.org</p>
                    <div class="d-flex gap-3 mt-3">
                        <a href="#" class="text-secondary fs-5"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="text-secondary fs-5"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-secondary fs-5"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>
            <hr class="border-secondary my-4">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <p class="text-secondary mb-0 small">&copy; {{ date('Y') }} PetWelfare Platform. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-center text-md-end mt-2 mt-md-0">
                    <span class="text-secondary small">Made with <i class="fas fa-heart text-danger"></i> for pets everywhere.</span>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom Main JS -->
    <script src="{{ asset('assets/js/main.js') }}"></script>
</body>
</html>
