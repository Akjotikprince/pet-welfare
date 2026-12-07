{{-- Veterinarian Directory: searchable clinic list + registration panel for Vets & Admins --}}
@extends('layouts.app')

@section('content')
<div class="row g-4 mb-5 animate__animated animate__fadeIn">
    {{-- Left Column: Search bar and veterinarian clinic cards --}}
    <!-- List of Veterinarians -->
    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
            <div>
                <h2 class="fw-bold text-dark mb-1"><i class="fas fa-user-md text-info me-2"></i>Veterinarian Directory</h2>
                <p class="text-secondary mb-0 small">Find and consult trusted clinics and vet doctors in your region</p>
            </div>
        </div>

        <!-- Search Bar -->
        <div class="card border-0 shadow-sm p-3 mb-4">
            <form method="GET" action="{{ route('vets.index') }}" class="d-flex gap-2">
                <input type="text" class="form-control" name="search" placeholder="Search by doctor name, clinic, or address..." value="{{ $search_query }}">
                <button type="submit" class="btn btn-secondary px-4"><i class="fas fa-search"></i></button>
            </form>
        </div>

        <!-- List Cards -->
        <div class="row g-3">
            @if ($vets->count() > 0)
                @foreach ($vets as $vet)
                    <div class="col-md-6">
                        <div class="card h-100 p-3 border-0 shadow-sm">
                            <div class="card-body d-flex gap-3">
                                <div class="bg-info-subtle text-info rounded-3 p-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; flex-shrink: 0;">
                                    <i class="fas fa-clinic-medical fs-3"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h5 class="fw-bold text-dark mb-1"><a href="{{ route('vets.show', $vet->id) }}" class="text-decoration-none text-dark">{{ $vet->clinic_name }}</a></h5>
                                    <p class="text-primary fw-semibold small mb-2"><i class="fas fa-user-md me-2"></i>Dr. {{ $vet->doctor_name }}</p>
                                    <p class="text-secondary small mb-3"><i class="fas fa-map-marker-alt me-2 text-danger"></i>{{ $vet->address }}</p>
                                    <a href="tel:{{ $vet->phone }}" class="btn btn-sm btn-outline-info w-100 fw-bold">
                                        <i class="fas fa-phone-alt me-2"></i>Call: {{ $vet->phone }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="col-12 text-center py-5 bg-white rounded-3 shadow-sm">
                    <i class="fas fa-user-md text-muted fs-1 mb-3"></i>
                    <h4 class="fw-bold text-dark">No Veterinarians Found</h4>
                    <p class="text-secondary mb-0">Try search queries or register new clinics on the panel.</p>
                </div>
            @endif
        </div>
    </div>

    {{-- Right Column: Clinic registration form shown only to 'vet' and 'admin' roles --}}
    <!-- Registration Panel for Vets -->
    <div class="col-lg-4">
        @if (auth()->check() && in_array(auth()->user()->role, ['vet', 'admin']))
            <div class="card border-0 shadow-sm p-4 sticky-top" style="top: 100px;">
                <h4 class="fw-bold text-dark mb-3"><i class="fas fa-plus-circle text-info me-2"></i>Register Clinic</h4>
                <p class="text-secondary small mb-4">List your clinic in our directory to help local pet owners reach you.</p>
                
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-1 small"></i>{{ $errors->first() }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form method="POST" action="{{ route('vets.store') }}">
@csrf
                    <div class="mb-3">
                        <label for="clinic_name" class="form-label small fw-semibold">Clinic Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-sm" id="clinic_name" name="clinic_name" placeholder="e.g. Pet Care Hospital" required value="{{ old('clinic_name') }}">
                    </div>

                    <div class="mb-3">
                        <label for="doctor_name" class="form-label small fw-semibold">Doctor's Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-sm" id="doctor_name" name="doctor_name" placeholder="e.g. Robert Smith" required value="{{ old('doctor_name') }}">
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label small fw-semibold">Contact Phone <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-sm" id="phone" name="phone" placeholder="e.g. +1 555-0199" required value="{{ old('phone') }}">
                    </div>

                    <div class="mb-4">
                        <label for="address" class="form-label small fw-semibold">Clinic Address <span class="text-danger">*</span></label>
                        <textarea class="form-control form-control-sm" id="address" name="address" rows="3" placeholder="Street, block, city details" required>{{ old('address') }}</textarea>
                    </div>

                    <button type="submit" name="submit" class="btn btn-info text-white w-100 fw-bold py-2">
                        <i class="fas fa-paper-plane me-2"></i>Submit Listing
                    </button>
                </form>
            </div>
        @else
            <div class="card border-0 shadow-sm p-4 text-center">
                <i class="fas fa-info-circle text-info fs-1 mb-3"></i>
                <h4 class="fw-bold text-dark">Are You a Vet?</h4>
                <p class="text-secondary small mb-3">
                    If you are a certified veterinarian, register an account under the **Veterinarian** role to list your clinic details here.
                </p>
                @if (!auth()->check())
                    <a href="{{ route('register') }}" class="btn btn-outline-info btn-sm">Register as Vet</a>
                @endif
            </div>
        @endif
    </div>
</div>
@endsection
