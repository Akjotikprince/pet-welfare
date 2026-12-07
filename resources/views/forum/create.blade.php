{{-- Create Forum Post Form: submits new discussion thread to ForumController@store --}}
@extends('layouts.app')

@section('content')
<div class="row justify-content-center my-4 animate__animated animate__fadeIn">
    <div class="col-lg-8 col-md-10">
        <div class="card shadow-sm border-0 p-4">
            <div class="card-body">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="bg-primary-subtle text-primary rounded-3 p-3">
                        <i class="fas fa-edit fs-3"></i>
                    </div>
                    <div>
                        <h3 class="fw-bold text-dark mb-0">Create Forum Post</h3>
                        <p class="text-secondary mb-0 small">Share stories, tips, questions, or updates with the community</p>
                    </div>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i>{{ $errors->first() }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                {{-- Forum topic form protected with @csrf --}}
                <form method="POST" action="{{ route('forum.store') }}">
@csrf
                    <div class="mb-3">
                        <label for="title" class="form-label fw-semibold">Discussion Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="title" name="title" placeholder="e.g. Tips for training a 3-month-old Golden Retriever puppy" required value="{{ old('title') }}">
                    </div>

                    <div class="mb-4">
                        <label for="content" class="form-label fw-semibold">Body Content <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="content" name="content" rows="6" placeholder="Write details here..." required>{{ old('content') }}</textarea>
                    </div>

                    <div class="d-flex justify-content-end gap-3">
                        <a href="{{ route('forum.index') }}" class="btn btn-outline-secondary">Cancel</a>
                        <button type="submit" name="submit" class="btn btn-primary"><i class="fas fa-paper-plane me-2"></i>Publish Post</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
