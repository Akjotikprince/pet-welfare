{{-- Adoption Detail View: rendered by AdoptionController@show($id) --}}
@extends('layouts.app')

@section('title', $pet->pet_name . ' - Adoption Details')

@section('content')
@php $img_src = !empty($pet->image) ? asset('uploads/pets/' . $pet->image) : 'https://images.unsplash.com/photo-1514888286974-6c03e2ca1dba?auto=format&fit=crop&q=80&w=800'; @endphp
<div class="container mb-5 animate__animated animate__fadeIn">
    <div class="alert alert-info small">
        <i class="fas fa-route me-2"></i><strong>Flow:</strong> Route parameter <code>/adoption/{{ $pet->id }}</code> &rarr;
        <code>AdoptionController@show($id)</code> &rarr; Blade View (<code>adoption/show.blade.php</code>).
    </div>

    {{-- Detailed companion card with photo, description, and Adopt action button --}}
    <div class="card border-0 shadow-sm overflow-hidden">
        <div class="row g-0">
            <div class="col-md-5">
                <img src="{{ $img_src }}" class="img-fluid w-100 h-100" style="object-fit: cover; min-height: 320px;" alt="{{ $pet->pet_name }}">
            </div>
            <div class="col-md-7">
                <div class="card-body p-4">
                    @if ($pet->status === 'available')
                        <span class="badge badge-available rounded-pill px-3 py-2 mb-3"><i class="fas fa-heart me-1"></i> AVAILABLE</span>
                    @else
                        <span class="badge badge-adopted rounded-pill px-3 py-2 mb-3"><i class="fas fa-check-circle me-1"></i> ADOPTED</span>
                    @endif
                    <h2 class="fw-bold text-dark mb-1">{{ $pet->pet_name }}</h2>
                    <p class="text-secondary"><i class="fas fa-birthday-cake text-info me-1"></i>{{ $pet->age }} old</p>

                    <div class="mb-3">
                        <span class="badge bg-light text-dark border">{{ $pet->breed }}</span>
                    </div>

                    <p class="text-secondary">{!! nl2br(e($pet->description ?: 'No further descriptions.')) !!}</p>

                    <hr>
                    @if ($pet->status === 'available')
                        @auth
                            <form method="POST" action="{{ route('adoption.adopt', $pet->id) }}" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-primary"><i class="fas fa-hand-holding-heart me-2"></i>Adopt {{ $pet->pet_name }}</button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-outline-primary"><i class="fas fa-sign-in-alt me-2"></i>Login to Adopt</a>
                        @endauth
                    @else
                        <button class="btn btn-secondary" disabled><i class="fas fa-check me-2"></i>Happily Adopted</button>
                    @endif
                    <a href="{{ route('adoption.index') }}" class="btn btn-outline-secondary ms-2"><i class="fas fa-arrow-left me-2"></i>Back to Adoption Center</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
