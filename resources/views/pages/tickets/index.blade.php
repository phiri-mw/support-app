@extends('layouts.bootstrap')

@section('title', 'My Support Tickets')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="h4 mb-0">My Support Tickets</h2>
    <a href="{{ route('tickets.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> New Ticket
    </a>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('tickets.index') }}" class="row g-2">
            <div class="col-md-6">
                <input type="text" name="search" class="form-control" placeholder="Search ticket # or subject..." value="{{ request('search') }}">
            </div>
            <div class="col-md-4">
                <select name="status" class="form-select">
                    <option value="">All Statuses</option>
                    @foreach(['open', 'in_progress', 'resolved', 'closed'] as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>
                            {{ ucfirst(str_replace('_', ' ', $status)) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-secondary">Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Ticket #</th>
                    <th>Subject</th>
                    <th>Department / Category</th>
                    <th>Priority</th>
                    <th>Status</th>
                    <th>Created</th>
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
                        <td>
                            <div class="small fw-semibold">{{ $ticket->category->department->name ?? 'N/A' }}</div>
                            <div class="text-muted small">{{ $ticket->category->title ?? 'N/A' }}</div>
                        </td>
                        <td><span class="badge {{ $priorityBadge }}">{{ ucfirst($ticket->priority) }}</span></td>
                        <td><span class="badge {{ $statusBadge }}">{{ ucfirst(str_replace('_', ' ', $ticket->status)) }}</span></td>
                        <td class="small text-muted">{{ $ticket->created_at->format('d M Y, H:i') }}</td>
                        <td class="text-end">
                            <a href="{{ route('tickets.show', $ticket) }}" class="btn btn-sm btn-outline-primary">View</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">
                            No tickets found. <a href="{{ route('tickets.create') }}">Submit your first ticket</a>.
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
