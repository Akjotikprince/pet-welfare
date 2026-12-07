{{-- Adoption Center Directory: displays pets available or already adopted with filter controls --}}
@extends('layouts.app')

@section('content')
<div class="animate__animated animate__fadeIn">
    <!-- Header Summary -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-1"><i class="fas fa-hand-holding-heart text-primary me-2"></i>Adoption Center</h2>
            <p class="text-secondary mb-0 small">Find a loving, forever home for rescued animals</p>
        </div>
        <div>
            <a href="{{ route('adoption.create') }}" class="btn btn-primary"><i class="fas fa-plus me-2"></i>List Pet for Adoption</a>
        </div>
    </div>

    {{-- Search and availability status filter form --}}
    <!-- Filter Bar -->
    <div class="card border-0 shadow-sm p-4 mb-4">
        <form method="GET" action="{{ route('adoption.index') }}" class="row g-3 align-items-end">
            <div class="col-md-5">
                <label for="search" class="form-label small fw-semibold text-muted">Search by Name or Breed</label>
                <input type="text" class="form-control form-control-sm" id="search" name="search" placeholder="Search..." value="{{ $search_query }}">
            </div>
            
            <div class="col-md-4">
                <label for="status" class="form-label small fw-semibold text-muted">Availability Status</label>
                <select class="form-select form-select-sm" id="status" name="status">
                    <option value="">All Pets</option>
                    <option value="available" {{ ($filter_status == 'available') ? 'selected' : '' }}>Available</option>
                    <option value="adopted" {{ ($filter_status == 'adopted') ? 'selected' : '' }}>Adopted</option>
                </select>
            </div>

            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm w-100 py-2"><i class="fas fa-filter me-1"></i>Filter</button>
                <a href="{{ route('adoption.index') }}" class="btn btn-outline-secondary btn-sm w-100 py-2"><i class="fas fa-undo me-1"></i>Reset</a>
            </div>
        </form>
    </div>

    {{-- Adoption cards with one-click Adopt button for logged-in users --}}
    <!-- Grid List -->
    <div class="row g-4 mb-5">
        @if ($adoptions->count() > 0)
            @foreach ($adoptions as $pet)
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100">
                        @if ($pet->status === 'available')
                            <span class="position-absolute top-0 end-0 badge badge-available m-3 px-3 py-2 rounded-pill shadow-sm">
                                <i class="fas fa-heart me-1"></i> AVAILABLE
                            </span>
                        @else
                            <span class="position-absolute top-0 end-0 badge badge-adopted m-3 px-3 py-2 rounded-pill shadow-sm">
                                <i class="fas fa-check-circle me-1"></i> ADOPTED
                            </span>
                        @endif
                        
                        @php $img_src = !empty($pet->image) ? asset('uploads/pets/' . $pet->image) : 'https://images.unsplash.com/photo-1514888286974-6c03e2ca1dba?auto=format&fit=crop&q=80&w=400'; @endphp
                        <img src="{{ $img_src }}" class="card-img-top" alt="{{ $pet->pet_name }}">
                        
                        <div class="card-body d-flex flex-column">
                            <h4 class="card-title fw-bold text-dark mb-1">{{ $pet->pet_name }}</h4>
                            <p class="text-secondary small mb-3"><i class="fas fa-birthday-cake text-info me-1"></i>{{ $pet->age }} old</p>
                            
                            <div class="mb-3">
                                <span class="badge bg-light text-dark border me-1">{{ $pet->breed }}</span>
                            </div>

                            <p class="card-text text-secondary small mb-4 flex-grow-1">
                                {!! nl2br(e($pet->description ?: 'No further descriptions.')) !!}
                            </p>

                            <hr class="border-light-subtle my-3">

                            @if ($pet->status === 'available')
                                @if (auth()->check())
                                    <form method="POST" action="{{ route('adoption.adopt', $pet->id) }}" onsubmit="return confirm('Are you sure you want to request adoption for {{ $pet->pet_name }}? This will mark the pet as adopted.');">
                                        @csrf
                                        <input type="hidden" name="adopt_pet_id" value="{{ $pet->id }}">
                                        <button type="submit" class="btn btn-primary btn-sm w-100">
                                            <i class="fas fa-hand-holding-heart me-2"></i>Adopt {{ $pet->pet_name }}
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm w-100">
                                        <i class="fas fa-sign-in-alt me-2"></i>Login to Adopt
                                    </a>
                                @endif
                            @else
                                <button class="btn btn-secondary btn-sm w-100" disabled>
                                    <i class="fas fa-check me-2"></i>Happily Adopted
                                </button>
                            @endif
                            <a href="{{ route('adoption.show', $pet->id) }}" class="btn btn-light btn-sm w-100 mt-2 border"><i class="fas fa-info-circle me-2"></i>View Details</a>
                        </div>
                    </div>
                </div>
            @endforeach
        @else
            <div class="col-12 text-center py-5 bg-white rounded-3 shadow-sm">
                <i class="fas fa-hand-holding-heart text-muted fs-1 mb-3"></i>
                <h4 class="fw-bold text-dark">No Pets Available</h4>
                <p class="text-secondary mb-0">No pets match your criteria or all have found loving families.</p>
            </div>
        @endif
    </div>
</div>
@endsection
