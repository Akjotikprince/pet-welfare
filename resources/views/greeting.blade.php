{{-- Assignment 3 MVC Demo View: displays the {name?} parameter passed via Route -> Controller -> View --}}
@extends('layouts.app')

@section('title', 'Data Received from Browser Link - PetWelfare')

@section('content')
<div class="container mb-5 animate__animated animate__fadeIn">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm p-4">
                <div class="card-body">
                    <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill fw-bold mb-3">Laravel Assignment Submission 3</span>
                    <h2 class="fw-bold text-dark mb-2">Data Received from Browser Link</h2>
                    <p class="text-secondary">
                        This page verifies that a parameter typed into the browser link (URL) is routed to
                        <code>HomeController@greeting</code> and returned directly into this Blade view.
                    </p>

                    {{-- Live route and controller output box --}}
                    <div class="bg-dark text-light rounded-3 p-4 font-monospace small mb-4">
                        <div><span class="text-info fw-bold">Full Browser Link:</span> <span class="text-warning fw-bold">{{ $fullUrl }}</span></div>
                        <div class="mt-2"><span class="text-info fw-bold">Passed Parameter ($name):</span> <span class="text-warning fw-bold">"{{ $name }}"</span></div>
                        <div class="mt-2"><span class="text-info fw-bold">Controller Action:</span> <span class="text-warning fw-bold">App\Http\Controllers\HomeController::greeting</span></div>
                        <div class="mt-2"><span class="text-info fw-bold">Returned Blade View:</span> <span class="text-warning fw-bold">resources/views/greeting.blade.php</span></div>
                    </div>

                    <h6 class="text-uppercase text-muted fw-bold small mb-3">Try other links</h6>
                    <div class="d-flex flex-wrap gap-2 mb-4">
                        <a href="{{ route('greeting') }}" class="btn btn-outline-secondary btn-sm">/greeting</a>
                        <a href="{{ route('greeting', 'Mehedi') }}" class="btn btn-outline-secondary btn-sm">/greeting/Mehedi</a>
                        <a href="{{ route('greeting', 'PetLover') }}" class="btn btn-outline-secondary btn-sm">/greeting/PetLover</a>
                    </div>

                    <a href="{{ route('home') }}" class="btn btn-primary"><i class="fas fa-home me-2"></i>Back to Home</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
