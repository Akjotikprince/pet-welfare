{{-- Public landing page: Hero banner, live DB counters, latest spotlights, and CTA --}}
@extends('layouts.app')

@section('content')
{{-- Hero banner with call-to-action buttons --}}
<!-- Hero Section -->
<section class="hero-section text-center text-lg-start">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 animate__animated animate__fadeInLeft">
                <span class="badge bg-danger-subtle text-danger px-3 py-2 rounded-pill fw-bold mb-3">
                    <i class="fas fa-heart me-1"></i> Saving Pet Lives Together
                </span>
                <h1 class="hero-title text-dark">
                    A Safer, Kinder World for <span class="text-primary">Our Furry Friends</span>
                </h1>
                <p class="hero-subtitle">
                    Report lost or found pets, apply to adopt lovable animals, consult with local veterinarians, and join discussions in our active community forum.
                </p>
                <div class="d-flex flex-wrap gap-3 justify-content-center justify-content-lg-start">
                    @if (auth()->check())
                        <a href="{{ route('dashboard') }}" class="btn btn-primary btn-lg px-4"><i class="fas fa-columns me-2"></i>Go to Dashboard</a>
                    @else
                        <a href="{{ route('register') }}" class="btn btn-primary btn-lg px-4"><i class="fas fa-user-plus me-2"></i>Join the Platform</a>
                    @endif
                    <a href="{{ route('lost.index') }}" class="btn btn-outline-dark btn-lg px-4"><i class="fas fa-search me-2"></i>Browse Lost Pets</a>
                </div>
            </div>
            <div class="col-lg-6 text-center animate__animated animate__fadeInRight">
                <!-- Illustrated style circle placeholder or pet group -->
                <div class="position-relative d-inline-block">
                    <div class="bg-primary rounded-circle position-absolute opacity-10" style="width: 400px; height: 400px; top: 50%; left: 50%; transform: translate(-50%, -50%); z-index: 1;"></div>
                    <img src="https://images.unsplash.com/photo-1543466835-00a7907e9de1?auto=format&fit=crop&q=80&w=600" alt="Happy Dog" class="img-fluid rounded-4 shadow-lg position-relative" style="z-index: 2; max-height: 400px; width: 100%; object-fit: cover;">
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Live database count cards ($lost_count, $found_count, $adoption_count) --}}
<!-- Stats Counters -->
<section class="container mb-5">
    <div class="row g-4 justify-content-center">
        <div class="col-md-4 col-sm-6">
            <div class="stat-card">
                <div class="stat-number mb-1 text-danger">{{ $lost_count }}</div>
                <div class="stat-label">Pets Missing</div>
            </div>
        </div>
        <div class="col-md-4 col-sm-6">
            <div class="stat-card" style="border-top-color: var(--secondary-color);">
                <div class="stat-number mb-1 text-success">{{ $found_count }}</div>
                <div class="stat-label">Pets Spotted / Found</div>
            </div>
        </div>
        <div class="col-md-4 col-sm-6">
            <div class="stat-card" style="border-top-color: #0284c7;">
                <div class="stat-number mb-1 text-info">{{ $adoption_count }}</div>
                <div class="stat-label">Awaiting Adoption</div>
            </div>
        </div>
    </div>
</section>

{{-- Recent 3 items each from Lost Pets, Found Pets, and Adoption Center --}}
<!-- Spotlight Sections -->
<section class="container py-4">
    <!-- Active Missing Reports -->
    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-2">
        <h2 class="fw-bold mb-0 text-dark"><i class="fas fa-exclamation-triangle text-danger me-2"></i>Active Missing Reports</h2>
        <a href="{{ route('lost.index') }}" class="btn btn-sm btn-outline-primary rounded-pill">View All <i class="fas fa-arrow-right ms-1"></i></a>
    </div>

    <div class="row g-4 mb-5">
        @if ($recent_lost->count() > 0)
            @foreach ($recent_lost as $pet)
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100">
                        <span class="position-absolute top-0 end-0 badge badge-lost m-3 px-3 py-2 rounded-pill shadow-sm">
                            <i class="fas fa-search me-1"></i> MISSING
                        </span>
                        @php $img_src = !empty($pet->image) ? asset('uploads/pets/' . $pet->image) : 'https://images.unsplash.com/photo-1543466835-00a7907e9de1?auto=format&fit=crop&q=80&w=400'; @endphp
                        <img src="{{ $img_src }}" class="card-img-top" alt="{{ $pet->pet_name }}">
                        <div class="card-body d-flex flex-column">
                            <h4 class="card-title fw-bold text-dark mb-1">{{ $pet->pet_name }}</h4>
                            <p class="text-secondary small mb-3"><i class="fas fa-map-marker-alt text-danger me-1"></i>{{ $pet->location }}</p>
                            <div class="mb-3">
                                <span class="badge bg-light text-dark border me-1">{{ $pet->species }}</span>
                                <span class="badge bg-light text-dark border">{{ $pet->breed }}</span>
                            </div>
                            <p class="card-text text-secondary text-truncate-2 small mb-4">
                                {{ $pet->description ?: 'No description provided.' }}
                            </p>
                            <a href="{{ route('lost.index') }}" class="btn btn-outline-danger btn-sm mt-auto w-100">Help Find Me</a>
                        </div>
                    </div>
                </div>
            @endforeach
        @else
            <div class="col-12 text-center py-4 bg-white rounded-3 shadow-sm">
                <i class="fas fa-check-circle text-success fs-1 mb-2"></i>
                <p class="text-secondary mb-0">No active missing reports at this moment.</p>
            </div>
        @endif
    </div>

    <!-- Spotted/Found Reports Spotlights -->
    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-2">
        <h2 class="fw-bold mb-0 text-dark"><i class="fas fa-eye text-success me-2"></i>Recently Spotted Pets</h2>
        <a href="{{ route('found.index') }}" class="btn btn-sm btn-outline-primary rounded-pill">View All <i class="fas fa-arrow-right ms-1"></i></a>
    </div>

    <div class="row g-4 mb-5">
        @if ($recent_found->count() > 0)
            @foreach ($recent_found as $pet)
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100">
                        <span class="position-absolute top-0 end-0 badge badge-found m-3 px-3 py-2 rounded-pill shadow-sm">
                            <i class="fas fa-check me-1"></i> SPOTTED
                        </span>
                        @php $img_src = !empty($pet->image) ? asset('uploads/pets/' . $pet->image) : 'https://images.unsplash.com/photo-1444212477490-ca407925329e?auto=format&fit=crop&q=80&w=400'; @endphp
                        <img src="{{ $img_src }}" class="card-img-top" alt="Spotted Pet">
                        <div class="card-body d-flex flex-column">
                            <h4 class="card-title fw-bold text-dark mb-1">Spotted in {{ $pet->location }}</h4>
                            <p class="text-secondary small mb-3"><i class="far fa-clock me-1"></i>Reported on {{ $pet->created_at->format('M d, Y - h:i A') }}</p>
                            <div class="mb-3">
                                <span class="badge bg-light text-dark border me-1">{{ $pet->species }}</span>
                                <span class="badge bg-light text-dark border">{{ $pet->breed }}</span>
                            </div>
                            <p class="card-text text-secondary text-truncate-2 small mb-4">
                                {{ $pet->description ?: 'No description provided.' }}
                            </p>
                            <a href="{{ route('found.index') }}" class="btn btn-outline-success btn-sm mt-auto w-100">View Spotted Details</a>
                        </div>
                    </div>
                </div>
            @endforeach
        @else
            <div class="col-12 text-center py-4 bg-white rounded-3 shadow-sm">
                <i class="fas fa-info-circle text-muted fs-1 mb-2"></i>
                <p class="text-secondary mb-0">No spotted pet reports listed yet.</p>
            </div>
        @endif
    </div>

    <!-- Adoption Spotlight -->
    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-2">
        <h2 class="fw-bold mb-0 text-dark"><i class="fas fa-hand-holding-heart text-info me-2"></i>Find Your Perfect Companion</h2>
        <a href="{{ route('adoption.index') }}" class="btn btn-sm btn-outline-primary rounded-pill">Visit Adoption Center <i class="fas fa-arrow-right ms-1"></i></a>
    </div>

    <div class="row g-4 mb-5">
        @if ($recent_adopt->count() > 0)
            @foreach ($recent_adopt as $pet)
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100">
                        <span class="position-absolute top-0 end-0 badge badge-available m-3 px-3 py-2 rounded-pill shadow-sm">
                            <i class="fas fa-home me-1"></i> ADOPT ME
                        </span>
                        @php $img_src = !empty($pet->image) ? asset('uploads/pets/' . $pet->image) : 'https://images.unsplash.com/photo-1514888286974-6c03e2ca1dba?auto=format&fit=crop&q=80&w=400'; @endphp
                        <img src="{{ $img_src }}" class="card-img-top" alt="{{ $pet->pet_name }}">
                        <div class="card-body d-flex flex-column">
                            <h4 class="card-title fw-bold text-dark mb-1">{{ $pet->pet_name }}</h4>
                            <p class="text-secondary small mb-3"><i class="fas fa-birthday-cake me-1 text-info"></i>{{ $pet->age }} old</p>
                            <div class="mb-3">
                                <span class="badge bg-light text-dark border">{{ $pet->breed }}</span>
                            </div>
                            <p class="card-text text-secondary text-truncate-2 small mb-4">
                                {{ $pet->description ?: 'No description provided.' }}
                            </p>
                            <a href="{{ route('adoption.index') }}" class="btn btn-outline-info btn-sm mt-auto w-100">Adopt Me</a>
                        </div>
                    </div>
                </div>
            @endforeach
        @else
            <div class="col-12 text-center py-4 bg-white rounded-3 shadow-sm">
                <i class="fas fa-paw text-muted fs-1 mb-2"></i>
                <p class="text-secondary mb-0">No pets listed for adoption at the moment.</p>
            </div>
        @endif
    </div>
</section>

{{-- Bottom Call-to-Action section linking to report forms --}}
<!-- Call to Action Section -->
<section class="bg-primary text-white text-center py-5 rounded-4 shadow-sm my-5 animate__animated animate__fadeInUp">
    <div class="container">
        <h2 class="fw-bold mb-3">Ready to Make a Difference?</h2>
        <p class="lead mb-4 mx-auto" style="max-width: 600px;">
            Whether you report a lost pet, help search for one, volunteer, or adopt a pet in need, your small act makes a massive impact.
        </p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="{{ route('lost.create') }}" class="btn btn-light btn-lg text-primary fw-bold px-4"><i class="fas fa-bullhorn me-2"></i>Report Lost Pet</a>
            <a href="{{ route('found.create') }}" class="btn btn-outline-light btn-lg px-4"><i class="fas fa-eye me-2"></i>Report Found Pet</a>
        </div>
    </div>
</section>
@endsection
