{{-- Admin Adoption Moderation View: toggle Available/Adopted status or delete listings --}}
@extends('layouts.admin')

@section('content')
<div class="card border-0 shadow-sm p-4 animate__animated animate__fadeIn">
    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-2">
        <div>
            <h3 class="fw-bold text-dark mb-1"><i class="fas fa-hand-holding-heart text-info me-2"></i>Adoption Listings Management</h3>
            <p class="text-secondary mb-0 small">Add, toggle status, or remove companion listings from the adoption center</p>
        </div>
        <div>
            <a href="{{ route('adoption.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>List Rescue Pet</a>
        </div>
    </div>

    {{-- Adoption listings table with inline status toggle button and delete form --}}
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Companion Pet</th>
                    <th>Breed</th>
                    <th>Age</th>
                    <th>Status</th>
                    <th>Description</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @if ($all_adoptions->count() > 0)
                    @foreach ($all_adoptions as $row)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    @php $img = !empty($row->image) ? asset('uploads/pets/' . $row->image) : 'https://images.unsplash.com/photo-1514888286974-6c03e2ca1dba?auto=format&fit=crop&q=80&w=100'; @endphp
                                    <img src="{{ $img }}" class="rounded" width="40" height="40" style="object-fit: cover;">
                                    <span class="fw-bold text-dark">{{ $row->pet_name }}</span>
                                </div>
                            </td>
                            <td>{{ $row->breed }}</td>
                            <td>{{ $row->age }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.adoptions.toggle', $row->id) }}" class="d-inline">
@csrf
                                    <input type="hidden" name="pet_id" value="{{ $row->id }}">
                                    <input type="hidden" name="current_status" value="{{ $row->status }}">
                                    @if ($row->status === 'available')
                                        <button type="submit" name="toggle_status" class="btn btn-xs badge badge-available rounded-pill px-3 py-1 border-0">Available</button>
                                    @else
                                        <button type="submit" name="toggle_status" class="btn btn-xs badge badge-adopted rounded-pill px-3 py-1 border-0">Adopted</button>
                                    @endif
                                </form>
                            </td>
                            <td class="small text-secondary text-truncate" style="max-width: 250px;">
                                {{ $row->description }}
                            </td>
                            <td class="text-end">
                                <form method="POST" action="{{ route('admin.adoptions.destroy', $row->id) }}" class="d-inline" onsubmit="return confirm('Delete this adoption listing?');">
@csrf
                                    <input type="hidden" name="pet_id" value="{{ $row->id }}">
                                    <button type="submit" name="delete_adoption" class="btn btn-sm btn-outline-danger">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">No adoption listings found.</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
@endsection
