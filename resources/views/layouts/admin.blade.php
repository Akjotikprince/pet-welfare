{{-- Dedicated Admin Panel layout template with dark admin navigation bar --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>PetWelfare - Admin Panel</title>
    <!-- Bootstrap 5.3.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <!-- Custom Style CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body class="bg-light">

{{-- Admin navigation links protected behind AdminMiddleware --}}
<!-- Admin Navigation -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
    <div class="container">
        <a class="navbar-brand text-primary fw-bold" href="{{ route('admin.dashboard') }}">
            <i class="fas fa-paw text-primary me-2"></i>PetWelfare Admin
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar" aria-controls="adminNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="adminNavbar">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active text-primary' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.users*') ? 'active text-primary' : '' }}" href="{{ route('admin.users') }}">Users</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.reports*') ? 'active text-primary' : '' }}" href="{{ route('admin.reports') }}">Pet Reports</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.adoptions*') ? 'active text-primary' : '' }}" href="{{ route('admin.adoptions') }}">Adoptions</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.forum*') ? 'active text-primary' : '' }}" href="{{ route('admin.forum') }}">Forum Moderation</a>
                </li>
            </ul>

            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('home') }}" class="btn btn-sm btn-outline-light"><i class="fas fa-external-link-alt me-1"></i>View Site</a>
                <span class="text-white-50 small">Admin Mode</span>
                <a href="{{ route('logout') }}" class="btn btn-sm btn-danger"><i class="fas fa-sign-out-alt"></i></a>
            </div>
        </div>
    </div>
</nav>

{{-- Admin flash notifications for moderation actions --}}
<div class="container my-4">
    <!-- Admin Flash Messages -->
    @if (session('success_message'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success_message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if (session('error_message'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error_message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
</div>

{{-- Child admin view content gets injected here --}}
@yield('content')

<div class="container pb-5">
</div> <!-- Close container -->

<footer class="footer mt-auto py-3 bg-dark text-white-50 text-center small border-top border-secondary">
    <div class="container">
        <span>&copy; {{ date('Y') }} PetWelfare Admin Console. Unauthorized access is strictly prohibited.</span>
    </div>
</footer>

<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
