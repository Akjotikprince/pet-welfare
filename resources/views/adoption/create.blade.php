{{-- List Pet for Adoption Form: submits rescue pet profile to AdoptionController@store --}}
@extends('layouts.app')

@section('content')
<div class="row justify-content-center my-4 animate__animated animate__fadeIn">
    <div class="col-lg-8 col-md-10">
        <div class="card shadow-sm border-0 p-4">
            <div class="card-body">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="bg-info-subtle text-info rounded-3 p-3">
                        <i class="fas fa-hand-holding-heart fs-3"></i>
                    </div>
                    <div>
                        <h3 class="fw-bold text-dark mb-0">List Pet for Adoption</h3>
                        <p class="text-secondary mb-0 small">List a shelter pet or a pet in need of a new loving family</p>
                    </div>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i>{{ $errors->first() }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                {{-- Multipart form to upload pet photo and adoption details --}}
                <form method="POST" enctype="multipart/form-data" action="{{ route('adoption.store') }}">
@csrf
                    <div class="row g-3">
                        <!-- Pet Name -->
                        <div class="col-md-6">
                            <label for="pet_name" class="form-label fw-semibold">Pet Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="pet_name" name="pet_name" placeholder="e.g. Buddy, Daisy" required value="{{ old('pet_name') }}">
                        </div>

                        <!-- Breed -->
                        <div class="col-md-6">
                            <label for="breed" class="form-label fw-semibold">Breed <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="breed" name="breed" placeholder="e.g. Persian Cat, Beagle" required value="{{ old('breed') }}">
                        </div>

                        <!-- Age -->
                        <div class="col-md-6">
                            <label for="age" class="form-label fw-semibold">Age <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="age" name="age" placeholder="e.g. 6 months, 2 years" required value="{{ old('age') }}">
                        </div>

                        <!-- Image File -->
                        <div class="col-md-6">
                            <label for="image" class="form-label fw-semibold">Pet Photo</label>
                            <input type="file" class="form-control" id="image" name="image" accept="image/*">
                        </div>

                        <!-- Description -->
                        <div class="col-12">
                            <label for="description" class="form-label fw-semibold">Pet Description, Personality & Care Needs</label>
                            <textarea class="form-control" id="description" name="description" rows="4" placeholder="Describe their temperament, if they are vaccinated, toilet trained, good with kids, etc...">{{ old('description') }}</textarea>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-3 mt-4">
                        <a href="{{ route('adoption.index') }}" class="btn btn-outline-secondary">Cancel</a>
                        <button type="submit" name="submit" class="btn btn-info text-white"><i class="fas fa-plus-circle me-2"></i>List Pet</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
