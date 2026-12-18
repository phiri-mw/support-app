@extends('layouts.bootstrap')

@section('title', $department->name . ' - Incoming Tickets')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="h4 mb-1">{{ $department->name }} — Incoming Tickets</h2>
        <p class="text-muted small mb-0">Track and respond to support queries routed to your department.</p>
    </div>
    <a href="{{ route('department.categories.index') }}" class="btn btn-outline-primary btn-sm">
        Manage Categories
    </a>
</div>

{{-- Filter Bar --}}
<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('department.tickets.index') }}" class="row g-2">
            <div class="col-md-3">
                <input type="text" name="search" class="form-control" placeholder="Ticket #, subject, email..."
                       value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="category_id" class="form-select">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" @selected((string) request('category_id') === (string) $cat->id)>
                            {{ $cat->title }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select">
                    <option value="">All Statuses</option>
                    @foreach(['open', 'in_progress', 'resolved', 'closed'] as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>
                            {{ ucfirst(str_replace('_', ' ', $status)) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="priority" class="form-select">
                    <option value="">All Priorities</option>
                    @foreach(['low', 'medium', 'high'] as $priority)
                        <option value="{{ $priority }}" @selected(request('priority') === $priority)>
                            {{ ucfirst($priority) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-secondary w-100">Filter</button>
                @if(request()->hasAny(['search', 'category_id', 'status', 'priority']))
                    <a href="{{ route('department.tickets.index') }}" class="btn btn-outline-secondary">Reset</a>
                @endif
            </div>
        </form>
    </div>
</div>

{{-- Tickets Table --}}
<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Ticket #</th>
                    <th>Subject</th>
                    <th>Category</th>
                    <th>Requester</th>
                    <th>Priority</th>
                    <th>Status</th>
                    <th>Submitted</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tickets as $ticket)
                    @php
                        $statusBadge = match($ticket->status) {
                            'open' => 'bg-primary',
                            'in_progress' => 'bg-warning text-dark',
                            'resolved' => 'bg-success',
                            'closed' => 'bg-secondary',
                            default => 'bg-secondary',
                        };
                        $priorityBadge = match($ticket->priority) {
                            'high' => 'bg-danger',
                            'medium' => 'bg-info text-dark',
                            'low' => 'bg-light text-dark border',
                            default => 'bg-light text-dark',
                        };
                    @endphp
                    <tr>
                        <td class="fw-semibold">{{ $ticket->ticket_number }}</td>
                        <td>{{ $ticket->subject }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $ticket->category->title }}</span></td>
                        <td>
                            <div class="small fw-semibold">{{ $ticket->user->name ?? 'User' }}</div>
                            <div class="text-muted small">{{ $ticket->email }}</div>
                        </td>
                        <td><span class="badge {{ $priorityBadge }}">{{ ucfirst($ticket->priority) }}</span></td>
                        <td><span class="badge {{ $statusBadge }}">{{ ucfirst(str_replace('_', ' ', $ticket->status)) }}</span></td>
                        <td class="small text-muted">{{ $ticket->created_at->format('d M Y, H:i') }}</td>
                        <td class="text-end">
                            <a href="{{ route('department.tickets.show', $ticket) }}" class="btn btn-sm btn-primary">Manage</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">
                            No incoming tickets match your current filters.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $tickets->links() }}
</div>
@endsection
