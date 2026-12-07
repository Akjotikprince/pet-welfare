{{-- Admin Pet Reports Moderation View: tabbed tables for Lost & Found pet reports --}}
@extends('layouts.admin')

@section('content')
<div class="card border-0 shadow-sm p-4 animate__animated animate__fadeIn">
    <div class="mb-4 pb-2 border-bottom">
        <h3 class="fw-bold text-dark mb-1"><i class="fas fa-folder-open text-warning me-2"></i>Pet Reports Moderation</h3>
        <p class="text-secondary mb-0 small">Review, toggle statuses, and moderate community lost & found submissions</p>
    </div>

    {{-- Bootstrap tabs switching between Lost Pet Reports and Spotted Reports --}}
    <!-- Tab selection -->
    <ul class="nav nav-tabs border-bottom mb-4" id="adminReportsTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="lost-tab" data-bs-toggle="tab" data-bs-target="#lost-pane" type="button" role="tab" aria-controls="lost-pane" aria-selected="true">
                <i class="fas fa-bullhorn text-danger me-1"></i> Lost Pet Reports
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="found-tab" data-bs-toggle="tab" data-bs-target="#found-pane" type="button" role="tab" aria-controls="found-pane" aria-selected="false">
                <i class="fas fa-eye text-success me-1"></i> Spotted Reports
            </button>
        </li>
    </ul>

    <div class="tab-content" id="adminReportsTabsContent">
        {{-- Tab 1: Lost reports with one-click Lost/Found status toggle and delete action --}}
        <!-- Lost Pet Reports Pane -->
        <div class="tab-pane fade show active" id="lost-pane" role="tabpanel" aria-labelledby="lost-tab" tabindex="0">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Pet Name</th>
                            <th>Reporter</th>
                            <th>Species / Breed</th>
                            <th>Location</th>
                            <th>Status</th>
                            <th>Reported On</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if ($all_lost->count() > 0)
                            @foreach ($all_lost as $row)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            @php $img = !empty($row->image) ? asset('uploads/pets/' . $row->image) : 'https://images.unsplash.com/photo-1543466835-00a7907e9de1?auto=format&fit=crop&q=80&w=100'; @endphp
                                            <img src="{{ $img }}" class="rounded" width="40" height="40" style="object-fit: cover;">
                                            <span class="fw-bold">{{ $row->pet_name }}</span>
                                        </div>
                                    </td>
                                    <td>{{ $row->user->name }}</td>
                                    <td>{{ $row->species }} / <span class="text-secondary">{{ $row->breed }}</span></td>
                                    <td>{{ $row->location }}</td>
                                    <td>
                                        <form method="POST" action="{{ route('admin.reports.lost.toggle', $row->id) }}" class="d-inline">
@csrf
                                            <input type="hidden" name="report_id" value="{{ $row->id }}">
                                            <input type="hidden" name="current_status" value="{{ $row->status }}">
                                            @if ($row->status === 'lost')
                                                <button type="submit" name="toggle_lost_status" class="btn btn-xs badge badge-lost rounded-pill px-3 py-1 border-0">Lost</button>
                                            @else
                                                <button type="submit" name="toggle_lost_status" class="btn btn-xs badge badge-found rounded-pill px-3 py-1 border-0">Found</button>
                                            @endif
                                        </form>
                                    </td>
                                    <td class="small text-muted">{{ $row->created_at->format('M d, Y - h:i A') }}</td>
                                    <td class="text-end">
                                        <form method="POST" action="{{ route('admin.reports.lost.destroy', $row->id) }}" class="d-inline" onsubmit="return confirm('Delete this lost report flyer?');">
@csrf
                                            <input type="hidden" name="report_id" value="{{ $row->id }}">
                                            <button type="submit" name="delete_lost" class="btn btn-sm btn-outline-danger">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">No lost pet reports listed.</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Tab 2: Spotted/Found reports table with delete action --}}
        <!-- Spotted Pet Reports Pane -->
        <div class="tab-pane fade" id="found-pane" role="tabpanel" aria-labelledby="found-tab" tabindex="0">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Pet Lookout</th>
                            <th>Spotted By</th>
                            <th>Colors</th>
                            <th>Spotted Location</th>
                            <th>Reported On</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if ($all_found->count() > 0)
                            @foreach ($all_found as $row)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            @php $img = !empty($row->image) ? asset('uploads/pets/' . $row->image) : 'https://images.unsplash.com/photo-1444212477490-ca407925329e?auto=format&fit=crop&q=80&w=100'; @endphp
                                            <img src="{{ $img }}" class="rounded" width="40" height="40" style="object-fit: cover;">
                                            <span class="fw-bold">{{ $row->species }} / <span class="text-secondary">{{ $row->breed ?: 'Unknown' }}</span></span>
                                        </div>
                                    </td>
                                    <td>{{ $row->user->name }}</td>
                                    <td>{{ $row->color }}</td>
                                    <td>{{ $row->location }}</td>
                                    <td class="small text-muted">{{ $row->created_at->format('M d, Y - h:i A') }}</td>
                                    <td class="text-end">
                                        <form method="POST" action="{{ route('admin.reports.found.destroy', $row->id) }}" class="d-inline" onsubmit="return confirm('Delete this spotted pet report?');">
@csrf
                                            <input type="hidden" name="report_id" value="{{ $row->id }}">
                                            <button type="submit" name="delete_found" class="btn btn-sm btn-outline-danger">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">No spotted pet reports listed.</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
