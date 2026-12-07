{{-- Report Found Pet Form: submits sighting details and photo to FoundPetController@store --}}
@extends('layouts.app')

@section('content')
<div class="row justify-content-center my-4 animate__animated animate__fadeIn">
    <div class="col-lg-8 col-md-10">
        <div class="card shadow-sm border-0 p-4">
            <div class="card-body">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="bg-success-subtle text-success rounded-3 p-3">
                        <i class="fas fa-eye fs-3"></i>
                    </div>
                    <div>
                        <h3 class="fw-bold text-dark mb-0">Report Found / Spotted Pet</h3>
                        <p class="text-secondary mb-0 small">Post details of a lost pet you spotted to alert their owners</p>
                    </div>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i>{{ $errors->first() }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                {{-- Multipart form for uploading optional spotted pet photo --}}
                <form method="POST" enctype="multipart/form-data" action="{{ route('found.store') }}">
@csrf
                    <div class="row g-3">
                        <!-- Species -->
                        <div class="col-md-6">
                            <label for="species" class="form-label fw-semibold">Species <span class="text-danger">*</span></label>
                            <select class="form-select" id="species" name="species" required>
                                <option value="" disabled selected>Select Species</option>
                                <option value="Dog" {{ old('species') == 'Dog' ? 'selected' : '' }}>Dog</option>
                                <option value="Cat" {{ old('species') == 'Cat' ? 'selected' : '' }}>Cat</option>
                                <option value="Bird" {{ old('species') == 'Bird' ? 'selected' : '' }}>Bird</option>
                                <option value="Rabbit" {{ old('species') == 'Rabbit' ? 'selected' : '' }}>Rabbit</option>
                                <option value="Other" {{ old('species') == 'Other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>

                        <!-- Breed -->
                        <div class="col-md-6">
                            <label for="breed" class="form-label fw-semibold">Breed / Lookalike</label>
                            <input type="text" class="form-control" id="breed" name="breed" placeholder="e.g. Husky mix, Tabby cat" value="{{ old('breed') }}">
                        </div>

                        <!-- Color -->
                        <div class="col-md-6">
                            <label for="color" class="form-label fw-semibold">Color(s)</label>
                            <input type="text" class="form-control" id="color" name="color" placeholder="e.g. Black with tan markings" value="{{ old('color') }}">
                        </div>

                        <!-- Spotted Location -->
                        <div class="col-md-6">
                            <label for="location" class="form-label fw-semibold">Spotted Location <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="fas fa-map-marker-alt text-success"></i></span>
                                <input type="text" class="form-control" id="location" name="location" placeholder="e.g. Near park benches on Elm street" required value="{{ old('location') }}">
                            </div>
                        </div>

                        <!-- Image File -->
                        <div class="col-12">
                            <label for="image" class="form-label fw-semibold">Pet Photo</label>
                            <input type="file" class="form-control" id="image" name="image" accept="image/*">
                            <p class="text-muted small mt-1">Upload a photo if you managed to take one. This greatly helps owners identify their pet!</p>
                        </div>

                        <!-- Description -->
                        <div class="col-12">
                            <label for="description" class="form-label fw-semibold">Additional Details & Behavior</label>
                            <textarea class="form-control" id="description" name="description" rows="4" placeholder="e.g. wearing a red collar but no tag, seems friendly but ran away when approached, safe in my backyard...">{{ old('description') }}</textarea>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-3 mt-4">
                        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">Cancel</a>
                        <button type="submit" name="submit" class="btn btn-success"><i class="fas fa-paper-plane me-2"></i>Post Report</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
