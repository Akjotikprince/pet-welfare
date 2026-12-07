{{-- Lost Pet Detail View: rendered by LostPetController@show($id) --}}
@extends('layouts.app')

@section('title', $pet->pet_name . ' - Lost Pet Details')

@section('content')
@php $img_src = !empty($pet->image) ? asset('uploads/pets/' . $pet->image) : 'https://images.unsplash.com/photo-1543466835-00a7907e9de1?auto=format&fit=crop&q=80&w=800'; @endphp
<div class="container mb-5 animate__animated animate__fadeIn">
    <div class="alert alert-info small">
        <i class="fas fa-route me-2"></i><strong>Flow:</strong> Route parameter <code>/lost-pets/{{ $pet->id }}</code> &rarr;
        <code>LostPetController@show($id)</code> &rarr; Blade View (<code>lost/show.blade.php</code>).
    </div>

    {{-- Two-column detail card showing pet photo, traits, and owner contact info --}}
    <div class="card border-0 shadow-sm overflow-hidden">
        <div class="row g-0">
            <div class="col-md-5">
                <img src="{{ $img_src }}" class="img-fluid w-100 h-100" style="object-fit: cover; min-height: 320px;" alt="{{ $pet->pet_name }}">
            </div>
            <div class="col-md-7">
                <div class="card-body p-4">
                    @if ($pet->status === 'lost')
                        <span class="badge badge-lost rounded-pill px-3 py-2 mb-3"><i class="fas fa-search me-1"></i> MISSING</span>
                    @else
                        <span class="badge badge-found rounded-pill px-3 py-2 mb-3"><i class="fas fa-check me-1"></i> FOUND</span>
                    @endif
                    <h2 class="fw-bold text-dark mb-1">{{ $pet->pet_name }}</h2>
                    <p class="text-secondary"><i class="fas fa-map-marker-alt text-danger me-1"></i>Last seen: {{ $pet->location }}</p>

                    <div class="mb-3">
                        <span class="badge bg-light text-dark border me-1">{{ $pet->species }}</span>
                        <span class="badge bg-light text-dark border me-1">{{ $pet->breed ?: 'Unknown breed' }}</span>
                        <span class="badge bg-light text-dark border me-1">{{ $pet->color ?: 'Color not given' }}</span>
                        <span class="badge bg-light text-dark border">{{ $pet->age ?: 'Age not given' }}</span>
                    </div>

                    <p class="text-secondary">{!! nl2br(e($pet->description ?: 'No further details provided.')) !!}</p>

                    <hr>
                    <p class="small text-muted mb-1"><i class="far fa-clock me-1"></i>Reported on {{ $pet->created_at->format('M d, Y - h:i A') }}</p>
                    <p class="small text-muted"><i class="far fa-user me-1"></i>Reported by {{ $pet->user->name }} (<a href="mailto:{{ $pet->user->email }}">{{ $pet->user->email }}</a>)</p>

                    <a href="{{ route('lost.index') }}" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-2"></i>Back to Lost Pets</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
