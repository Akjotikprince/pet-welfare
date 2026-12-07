{{-- Spotted Pet Detail View: rendered by FoundPetController@show($id) --}}
@extends('layouts.app')

@section('title', 'Spotted Pet Details')

@section('content')
@php $img_src = !empty($pet->image) ? asset('uploads/pets/' . $pet->image) : 'https://images.unsplash.com/photo-1444212477490-ca407925329e?auto=format&fit=crop&q=80&w=800'; @endphp
<div class="container mb-5 animate__animated animate__fadeIn">
    <div class="alert alert-info small">
        <i class="fas fa-route me-2"></i><strong>Flow:</strong> Route parameter <code>/found-pets/{{ $pet->id }}</code> &rarr;
        <code>FoundPetController@show($id)</code> &rarr; Blade View (<code>found/show.blade.php</code>).
    </div>

    {{-- Full sighting profile card with photo, traits, and reporter email --}}
    <div class="card border-0 shadow-sm overflow-hidden">
        <div class="row g-0">
            <div class="col-md-5">
                <img src="{{ $img_src }}" class="img-fluid w-100 h-100" style="object-fit: cover; min-height: 320px;" alt="Spotted Pet">
            </div>
            <div class="col-md-7">
                <div class="card-body p-4">
                    <span class="badge badge-found rounded-pill px-3 py-2 mb-3"><i class="fas fa-eye me-1"></i> SPOTTED</span>
                    <h2 class="fw-bold text-dark mb-1">Spotted in {{ $pet->location }}</h2>
                    <p class="text-secondary"><i class="far fa-clock me-1"></i>Spotted on {{ $pet->created_at->format('M d, Y - h:i A') }}</p>

                    <div class="mb-3">
                        <span class="badge bg-light text-dark border me-1">{{ $pet->species }}</span>
                        <span class="badge bg-light text-dark border me-1">{{ $pet->breed ?: 'Unknown breed' }}</span>
                        <span class="badge bg-light text-dark border">{{ $pet->color ?: 'Color not given' }}</span>
                    </div>

                    <p class="text-secondary">{!! nl2br(e($pet->description ?: 'No further behavior details.')) !!}</p>

                    <hr>
                    <p class="small text-muted"><i class="far fa-user me-1"></i>Spotted by {{ $pet->user->name }} (<a href="mailto:{{ $pet->user->email }}">{{ $pet->user->email }}</a>)</p>

                    <a href="{{ route('found.index') }}" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-2"></i>Back to Spotted Pets</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
