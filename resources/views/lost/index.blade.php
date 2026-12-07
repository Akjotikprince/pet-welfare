{{-- Lost Pets Directory: displays all active missing pet reports with search & filters --}}
@extends('layouts.app')

@section('content')
<div class="animate__animated animate__fadeIn">
    <!-- Header Summary -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-1"><i class="fas fa-bullhorn text-danger me-2"></i>Lost Pet Reports</h2>
            <p class="text-secondary mb-0 small">Help locate these missing pets and bring them home safely</p>
        </div>
        <div>
            <a href="{{ route('lost.create') }}" class="btn btn-danger"><i class="fas fa-plus me-2"></i>Report Lost Pet</a>
        </div>
    </div>

    {{-- GET search and filter bar (keyword, species, location) --}}
    <!-- Filter Bar -->
    <div class="card border-0 shadow-sm p-4 mb-4">
        <form method="GET" action="{{ route('lost.index') }}" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label for="search" class="form-label small fw-semibold text-muted">Keyword Search</label>
                <input type="text" class="form-control form-control-sm" id="search" name="search" placeholder="Search name, breed..." value="{{ $search_query }}">
            </div>
            
            <div class="col-md-3">
                <label for="species" class="form-label small fw-semibold text-muted">Species</label>
                <select class="form-select form-select-sm" id="species" name="species">
                    <option value="">All Species</option>
                    <option value="Dog" {{ ($filter_species == 'Dog') ? 'selected' : '' }}>Dog</option>
                    <option value="Cat" {{ ($filter_species == 'Cat') ? 'selected' : '' }}>Cat</option>
                    <option value="Bird" {{ ($filter_species == 'Bird') ? 'selected' : '' }}>Bird</option>
                    <option value="Rabbit" {{ ($filter_species == 'Rabbit') ? 'selected' : '' }}>Rabbit</option>
                    <option value="Other" {{ ($filter_species == 'Other') ? 'selected' : '' }}>Other</option>
                </select>
            </div>

            <div class="col-md-3">
                <label for="location" class="form-label small fw-semibold text-muted">Location</label>
                <input type="text" class="form-control form-control-sm" id="location" name="location" placeholder="e.g. Central Park" value="{{ $filter_location }}">
            </div>

            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm w-100 py-2"><i class="fas fa-filter me-1"></i>Filter</button>
                <a href="{{ route('lost.index') }}" class="btn btn-outline-secondary btn-sm w-100 py-2"><i class="fas fa-undo me-1"></i>Reset</a>
            </div>
        </form>
    </div>

    {{-- Card grid displaying each missing pet and a Bootstrap contact modal --}}
    <!-- Grid List -->
    <div class="row g-4 mb-5">
        @if ($lost_pets->count() > 0)
            @foreach ($lost_pets as $pet)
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
                                <span class="badge bg-light text-dark border me-1">{{ $pet->breed }}</span>
                                <span class="badge bg-light text-dark border">{{ $pet->color }}</span>
                            </div>

                            <p class="card-text text-secondary small mb-4 flex-grow-1">
                                {!! nl2br(e($pet->description ?: 'No further details provided.')) !!}
                            </p>

                            <hr class="border-light-subtle my-3">

                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="small text-muted"><i class="far fa-clock me-1"></i>{{ $pet->created_at->format('M d, Y - h:i A') }}</span>
                                <span class="small text-muted"><i class="far fa-user me-1"></i>{{ $pet->user->name }}</span>
                            </div>

                            <button type="button" class="btn btn-outline-danger btn-sm w-100" data-bs-toggle="modal" data-bs-target="#contactModal{{ $pet->id }}">
                                <i class="fas fa-envelope me-2"></i>Contact Owner
                            </button>
                            <a href="{{ route('lost.show', $pet->id) }}" class="btn btn-light btn-sm w-100 mt-2 border"><i class="fas fa-info-circle me-2"></i>View Details</a>
                        </div>
                    </div>
                </div>

                <!-- Contact Modal -->
                <div class="modal fade" id="contactModal{{ $pet->id }}" tabindex="-1" aria-labelledby="contactModalLabel{{ $pet->id }}" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content border-0 shadow-lg">
                            <div class="modal-header bg-danger text-white">
                                <h5 class="modal-title fw-bold" id="contactModalLabel{{ $pet->id }}"><i class="fas fa-info-circle me-2"></i>Owner Contact Info</h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body p-4 text-center">
                                <i class="fas fa-address-card text-danger fs-1 mb-3"></i>
                                <h4 class="fw-bold mb-2">{{ $pet->user->name }}</h4>
                                <p class="text-secondary small mb-4">You can contact the owner using the email below if you spot or secure this pet:</p>
                                
                                <div class="bg-light p-3 rounded border mb-3">
                                    <span class="d-block text-muted small fw-semibold mb-1">Email Address</span>
                                    <a href="mailto:{{ $pet->user->email }}" class="fw-bold text-dark fs-5 text-decoration-none"><i class="fas fa-envelope text-primary me-2"></i>{{ $pet->user->email }}</a>
                                </div>
                            </div>
                            <div class="modal-footer border-0">
                                <button type="button" class="btn btn-outline-secondary w-100" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>

            @endforeach
        @else
            <div class="col-12 text-center py-5 bg-white rounded-3 shadow-sm">
                <i class="fas fa-check-circle text-success fs-1 mb-3"></i>
                <h4 class="fw-bold text-dark">No Lost Pet Reports</h4>
                <p class="text-secondary mb-0">Either they've all been safely located, or no reports match your filters.</p>
            </div>
        @endif
    </div>
</div>
@endsection
