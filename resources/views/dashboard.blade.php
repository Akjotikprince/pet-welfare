{{-- Authenticated User Dashboard: profile sidebar, quick actions, and user's own submissions --}}
@extends('layouts.app')

@section('content')
<div class="row g-4 mb-5 animate__animated animate__fadeIn">
    {{-- Left Sidebar: User profile summary, role badge, and submission counters --}}
    <!-- Sidebar / User Info -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm p-4 text-center">
            <div class="my-3">
                <div class="bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width: 80px; height: 80px;">
                    <i class="fas fa-user-circle fs-1"></i>
                </div>
            </div>
            <h4 class="fw-bold text-dark mb-1">{{ $user->name }}</h4>
            <p class="text-secondary small mb-2">{{ $user->email }}</p>
            
            <div class="d-flex justify-content-center gap-2 mb-3">
                @if ($user->role === 'admin')
                    <span class="badge bg-danger px-3 py-2 rounded-pill"><i class="fas fa-shield-alt me-1"></i>Administrator</span>
                @elseif ($user->role === 'volunteer')
                    <span class="badge bg-success px-3 py-2 rounded-pill"><i class="fas fa-hand-holding-heart me-1"></i>Volunteer</span>
                @elseif ($user->role === 'vet')
                    <span class="badge bg-info px-3 py-2 rounded-pill"><i class="fas fa-user-md me-1"></i>Veterinarian</span>
                @else
                    <span class="badge bg-secondary px-3 py-2 rounded-pill"><i class="fas fa-user me-1"></i>Pet Owner</span>
                @endif
            </div>
            
            <hr class="my-3">
            
            <div class="row text-center text-secondary small">
                <div class="col-4">
                    <span class="d-block fw-bold text-dark fs-5">{{ $lost_count }}</span>
                    Lost Reports
                </div>
                <div class="col-4">
                    <span class="d-block fw-bold text-dark fs-5">{{ $found_count }}</span>
                    Spotted
                </div>
                <div class="col-4">
                    <span class="d-block fw-bold text-dark fs-5">{{ $post_count }}</span>
                    Forum Posts
                </div>
            </div>

            <div class="mt-4 d-grid gap-2">
                <a href="{{ route('profile') }}" class="btn btn-outline-primary btn-sm"><i class="fas fa-user-edit me-2"></i>Edit Profile</a>
                @if ($user->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-danger btn-sm"><i class="fas fa-cog me-2"></i>Go to Admin Panel</a>
                @endif
            </div>
        </div>
    </div>

    {{-- Right Column: Quick action shortcuts and tabbed tables of user records --}}
    <!-- Main Content Area -->
    <div class="col-lg-8">
        <!-- Quick Actions Grid -->
        <h3 class="fw-bold text-dark mb-4"><i class="fas fa-bolt text-primary me-2"></i>Quick Actions</h3>
        <div class="row g-3 mb-5">
            <div class="col-md-6 col-xl-4">
                <a href="{{ route('lost.create') }}" class="card text-decoration-none h-100 p-3 border-start border-danger border-4 hover-shadow">
                    <div class="card-body p-0">
                        <h5 class="card-title fw-bold text-danger"><i class="fas fa-bullhorn me-2"></i>Report Lost Pet</h5>
                        <p class="card-text text-secondary small">Create a public flyer for a missing pet in your area.</p>
                    </div>
                </a>
            </div>
            <div class="col-md-6 col-xl-4">
                <a href="{{ route('found.create') }}" class="card text-decoration-none h-100 p-3 border-start border-success border-4 hover-shadow">
                    <div class="card-body p-0">
                        <h5 class="card-title fw-bold text-success"><i class="fas fa-eye me-2"></i>Report Found Pet</h5>
                        <p class="card-text text-secondary small">Post details of a stray or spotted pet to alert owners.</p>
                    </div>
                </a>
            </div>
            <div class="col-md-6 col-xl-4">
                <a href="{{ route('adoption.create') }}" class="card text-decoration-none h-100 p-3 border-start border-info border-4 hover-shadow">
                    <div class="card-body p-0">
                        <h5 class="card-title fw-bold text-info"><i class="fas fa-hand-holding-heart me-2"></i>Put for Adoption</h5>
                        <p class="card-text text-secondary small">List a rescue pet looking for a loving home.</p>
                    </div>
                </a>
            </div>
        </div>

        {{-- Tab navigation switching between Lost Reports, Found Reports, and Forum Posts --}}
        <!-- Dynamic User Tables -->
        <ul class="nav nav-tabs border-bottom mb-4" id="dashboardTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="lost-tab" data-bs-toggle="tab" data-bs-target="#lost-pane" type="button" role="tab" aria-controls="lost-pane" aria-selected="true">
                    <i class="fas fa-bullhorn text-danger me-1"></i> My Lost Reports
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="found-tab" data-bs-toggle="tab" data-bs-target="#found-pane" type="button" role="tab" aria-controls="found-pane" aria-selected="false">
                    <i class="fas fa-eye text-success me-1"></i> My Found Reports
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="forum-tab" data-bs-toggle="tab" data-bs-target="#forum-pane" type="button" role="tab" aria-controls="forum-pane" aria-selected="false">
                    <i class="fas fa-comments text-primary me-1"></i> My Forum Posts
                </button>
            </li>
        </ul>

        <div class="tab-content" id="dashboardTabsContent">
            <!-- Lost Reports Pane -->
            <div class="tab-pane fade show active" id="lost-pane" role="tabpanel" aria-labelledby="lost-tab" tabindex="0">
                <div class="card border-0 shadow-sm p-4">
                    @if ($my_lost_pets->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>Pet Name</th>
                                        <th>Breed</th>
                                        <th>Location</th>
                                        <th>Status</th>
                                        <th>Reported On</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($my_lost_pets as $pet)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center gap-3">
                                                    @php $img = !empty($pet->image) ? asset('uploads/pets/' . $pet->image) : 'https://images.unsplash.com/photo-1543466835-00a7907e9de1?auto=format&fit=crop&q=80&w=100'; @endphp
                                                    <img src="{{ $img }}" class="rounded" width="40" height="40" style="object-fit: cover;">
                                                    <span class="fw-bold">{{ $pet->pet_name }}</span>
                                                </div>
                                            </td>
                                            <td>{{ $pet->breed }}</td>
                                            <td>{{ $pet->location }}</td>
                                            <td>
                                                @if ($pet->status === 'lost')
                                                    <span class="badge badge-lost rounded-pill px-3 py-1">Lost</span>
                                                @else
                                                    <span class="badge badge-found rounded-pill px-3 py-1">Found</span>
                                                @endif
                                            </td>
                                            <td class="small text-secondary">{{ $pet->created_at->format('M d, Y - h:i A') }}</td>
                                            <td>
                                                <a href="{{ route('lost.show', $pet->id) }}" class="btn btn-sm btn-outline-dark">View</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-bullhorn text-muted fs-2 mb-2"></i>
                            <p class="text-secondary mb-0">You have not reported any lost pets yet.</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Found Reports Pane -->
            <div class="tab-pane fade" id="found-pane" role="tabpanel" aria-labelledby="found-tab" tabindex="0">
                <div class="card border-0 shadow-sm p-4">
                    @if ($my_found_pets->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>Pet Details</th>
                                        <th>Color</th>
                                        <th>Spotted Location</th>
                                        <th>Reported On</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($my_found_pets as $pet)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center gap-3">
                                                    @php $img = !empty($pet->image) ? asset('uploads/pets/' . $pet->image) : 'https://images.unsplash.com/photo-1444212477490-ca407925329e?auto=format&fit=crop&q=80&w=100'; @endphp
                                                    <img src="{{ $img }}" class="rounded" width="40" height="40" style="object-fit: cover;">
                                                    <span class="fw-bold">{{ $pet->species . ' (' . $pet->breed . ')' }}</span>
                                                </div>
                                            </td>
                                            <td>{{ $pet->color }}</td>
                                            <td>{{ $pet->location }}</td>
                                            <td class="small text-secondary">{{ $pet->created_at->format('M d, Y - h:i A') }}</td>
                                            <td>
                                                <a href="{{ route('found.show', $pet->id) }}" class="btn btn-sm btn-outline-dark">View</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-eye text-muted fs-2 mb-2"></i>
                            <p class="text-secondary mb-0">You have not reported any spotted pets yet.</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Forum Posts Pane -->
            <div class="tab-pane fade" id="forum-pane" role="tabpanel" aria-labelledby="forum-tab" tabindex="0">
                <div class="card border-0 shadow-sm p-4">
                    @if ($my_posts->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>Post Title</th>
                                        <th>Created On</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($my_posts as $post)
                                        <tr>
                                            <td class="fw-bold">{{ $post->title }}</td>
                                            <td class="small text-secondary">{{ $post->created_at->format('M d, Y - h:i A') }}</td>
                                            <td>
                                                <a href="{{ route('forum.index') }}" class="btn btn-sm btn-outline-dark">View Forum</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-comments text-muted fs-2 mb-2"></i>
                            <p class="text-secondary mb-0">You have not created any forum posts yet.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
