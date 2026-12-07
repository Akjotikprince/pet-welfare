{{-- Community Forum Feed: displays discussion threads with author role badges and guidelines --}}
@extends('layouts.app')

@section('content')
<div class="animate__animated animate__fadeIn">
    <!-- Header Summary -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4 pb-2 border-bottom">
        <div>
            <h2 class="fw-bold text-dark mb-1"><i class="fas fa-comments text-primary me-2"></i>Community Forum</h2>
            <p class="text-secondary mb-0 small">Ask questions, share advice, discuss pet care, and connect with other pet owners</p>
        </div>
        <div>
            @if (auth()->check())
                <a href="{{ route('forum.create') }}" class="btn btn-primary"><i class="fas fa-plus me-2"></i>Create New Post</a>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline-primary"><i class="fas fa-sign-in-alt me-2"></i>Login to Post</a>
            @endif
        </div>
    </div>

    {{-- Left Column: Chronological list of community posts; Right Column: Forum rules --}}
    <!-- Forum Feed Grid -->
    <div class="row g-4 mb-5">
        <div class="col-lg-8">
            <div class="d-flex flex-column gap-3">
                @if ($posts->count() > 0)
                    @foreach ($posts as $post)
                        <div class="card border-0 shadow-sm p-4 forum-card">
                            <div class="card-body p-0">
                                <h4 class="fw-bold text-dark mb-2">{{ $post->title }}</h4>
                                <p class="text-secondary small mb-3">
                                    <span class="me-2"><i class="far fa-user me-1"></i>Posted by <strong>{{ $post->user->name }}</strong></span>
                                    
                                    @if ($post->user->role === 'admin')
                                        <span class="badge bg-danger-subtle text-danger me-2">Admin</span>
                                    @elseif ($post->user->role === 'volunteer')
                                        <span class="badge bg-success-subtle text-success me-2">Volunteer</span>
                                    @elseif ($post->user->role === 'vet')
                                        <span class="badge bg-info-subtle text-info me-2">Veterinarian</span>
                                    @endif
                                    
                                    <span><i class="far fa-clock me-1"></i>{{ $post->created_at->format('M d, Y - h:i A') }}</span>
                                </p>
                                <p class="card-text text-secondary mb-3">
                                    {!! nl2br(e($post->content)) !!}
                                </p>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="text-center py-5 bg-white rounded-3 shadow-sm">
                        <i class="fas fa-comments text-muted fs-1 mb-3"></i>
                        <h4 class="fw-bold text-dark">No Forum Posts Yet</h4>
                        <p class="text-secondary mb-0">Start the conversation! Be the first to publish a forum post.</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Sidebar Guidlines -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm p-4">
                <h4 class="fw-bold text-dark mb-3"><i class="fas fa-shield-alt text-primary me-2"></i>Forum Guidelines</h4>
                <ul class="list-unstyled small text-secondary">
                    <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i><strong>Be Respectful:</strong> Keep discussions friendly and supportive.</li>
                    <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i><strong>No Medical Diagnosis:</strong> While vets are present, always consult a clinic for emergencies.</li>
                    <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i><strong>Stay Relevant:</strong> Post only pet-related topics (care, health, rescue, lost/found updates).</li>
                    <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i><strong>No Spam:</strong> Promotional links or advertisements will be moderated.</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
