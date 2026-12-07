{{-- Veterinarian Clinic Detail View: rendered by VetController@show($id) --}}
@extends('layouts.app')

@section('title', $vet->clinic_name . ' - Veterinarian Details')

@section('content')
<div class="container mb-5 animate__animated animate__fadeIn">
    <div class="alert alert-info small">
        <i class="fas fa-route me-2"></i><strong>Flow:</strong> Route parameter <code>/veterinarians/{{ $vet->id }}</code> &rarr;
        <code>VetController@show($id)</code> &rarr; Blade View (<code>vets/show.blade.php</code>).
    </div>

    {{-- Clinic summary card with doctor name, address, and click-to-call phone link --}}
    <div class="card border-0 shadow-sm p-4">
        <div class="card-body d-flex gap-4 flex-column flex-md-row">
            <div class="bg-info-subtle text-info rounded-3 p-3 d-flex align-items-center justify-content-center" style="width: 90px; height: 90px; flex-shrink: 0;">
                <i class="fas fa-clinic-medical fs-1"></i>
            </div>
            <div class="flex-grow-1">
                <h2 class="fw-bold text-dark mb-1">{{ $vet->clinic_name }}</h2>
                <p class="text-primary fw-semibold"><i class="fas fa-user-md me-2"></i>Dr. {{ $vet->doctor_name }}</p>
                <p class="text-secondary"><i class="fas fa-map-marker-alt me-2 text-danger"></i>{!! nl2br(e($vet->address)) !!}</p>
                <a href="tel:{{ $vet->phone }}" class="btn btn-outline-info fw-bold"><i class="fas fa-phone-alt me-2"></i>Call: {{ $vet->phone }}</a>
                <a href="{{ route('vets.index') }}" class="btn btn-outline-secondary ms-2"><i class="fas fa-arrow-left me-2"></i>Back to Directory</a>
            </div>
        </div>
    </div>
</div>
@endsection
