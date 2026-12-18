@extends('layouts.bootstrap')

@section('title', 'Manage Ticket ' . $ticket->ticket_number)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h2 class="h4 mb-1">{{ $ticket->ticket_number }}: {{ $ticket->subject }}</h2>
        <span class="text-muted small">
            Category: <strong>{{ $ticket->category->title }}</strong> &bull;
            Submitted by <strong>{{ $ticket->user->name ?? 'User' }}</strong>
        </span>
    </div>
    <a href="{{ route('department.tickets.index') }}" class="btn btn-outline-secondary btn-sm">Back to Department Tickets</a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        {{-- Initial Ticket Request --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-semibold">Requester Message</span>
                <span class="text-muted small">{{ $ticket->created_at->format('d M Y, H:i') }}</span>
            </div>
            <div class="card-body">
                <p class="mb-3" style="white-space: pre-line;">{{ $ticket->description }}</p>

                @if($ticket->attachment)
                    <a href="{{ asset('storage/' . $ticket->attachment) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-paperclip me-1"></i> View Attachment
                    </a>
                @endif
            </div>
        </div>

        {{-- Conversation Thread --}}
        <h5 class="h6 text-uppercase text-muted mb-3">Conversation History ({{ $ticket->replies->count() }})</h5>

        @forelse($ticket->replies as $reply)
            @php
                $isStaff = $reply->user_id !== $ticket->user_id;
            @endphp
            <div class="card shadow-sm mb-3 {{ $isStaff ? 'border-primary' : '' }}">
                <div class="card-header {{ $isStaff ? 'bg-primary bg-opacity-10' : 'bg-white' }} d-flex justify-content-between align-items-center">
                    <div>
                        <strong>{{ $reply->user->name }}</strong>
                        <span class="badge {{ $isStaff ? 'bg-primary' : 'bg-secondary' }} ms-1">
                            {{ $isStaff ? 'Department Staff' : 'Requester' }}
                        </span>
                    </div>
                    <span class="text-muted small">{{ $reply->created_at->format('d M Y, H:i') }}</span>
                </div>
                <div class="card-body">
                    <p class="mb-2" style="white-space: pre-line;">{{ $reply->message }}</p>
                    @if($reply->attachment)
                        <a href="{{ asset('storage/' . $reply->attachment) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-paperclip me-1"></i> View Attachment
                        </a>
                    @endif
                </div>
            </div>
        @empty
            <p class="text-muted small mb-4">No replies posted on this ticket yet.</p>
        @endforelse

        {{-- Department Reply Form --}}
        @if($ticket->status !== 'closed')
            <div class="card shadow-sm mt-4">
                <div class="card-header bg-white fw-semibold">Send Response</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('department.tickets.replies.store', $ticket) }}" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <textarea name="message" rows="4" class="form-control @error('message') is-invalid @enderror"
                                      placeholder="Write your response to the user..." required>{{ old('message') }}</textarea>
                            @error('message')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label small text-muted">Attachment (Optional)</label>
                                <input type="file" name="attachment" class="form-control form-control-sm @error('attachment') is-invalid @enderror">
                                @error('attachment')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small text-muted">Update Status on Send (Optional)</label>
                                <select name="status" class="form-select form-select-sm">
                                    <option value="">Auto (Open &rarr; In Progress)</option>
                                    <option value="in_progress">In Progress</option>
                                    <option value="resolved">Resolved</option>
                                    <option value="closed">Closed</option>
                                </select>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">Send Reply</button>
                    </form>
                </div>
            </div>
        @else
            <div class="alert alert-secondary">
                This ticket is <strong>closed</strong>. Change the status in the right panel to reopen it if needed.
            </div>
        @endif
    </div>

    {{-- Sidebar: Status Control & Requester Contact Info --}}
    <div class="col-lg-4">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white fw-semibold">Update Ticket Status</div>
            <div class="card-body">
                <form method="POST" action="{{ route('department.tickets.status.update', $ticket) }}" class="d-flex gap-2">
                    @csrf
                    @method('PATCH')
                    <select name="status" class="form-select form-select-sm">
                        @foreach(['open', 'in_progress', 'resolved', 'closed'] as $status)
                            <option value="{{ $status }}" @selected($ticket->status === $status)>
                                {{ ucfirst(str_replace('_', ' ', $status)) }}
                            </option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-sm btn-dark">Update</button>
                </form>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-white fw-semibold">Requester Details</div>
            <ul class="list-group list-group-flush">
                <li class="list-group-item d-flex justify-content-between">
                    <span class="text-muted">Priority</span>
                    <span class="fw-semibold">{{ ucfirst($ticket->priority) }}</span>
                </li>
                <li class="list-group-item d-flex justify-content-between">
                    <span class="text-muted">Email</span>
                    <a href="mailto:{{ $ticket->email }}">{{ $ticket->email }}</a>
                </li>
                <li class="list-group-item d-flex justify-content-between">
                    <span class="text-muted">Phone</span>
                    <a href="tel:{{ $ticket->phone_number }}">{{ $ticket->phone_number }}</a>
                </li>
                <li class="list-group-item d-flex justify-content-between">
                    <span class="text-muted">Last Activity</span>
                    <span class="small">{{ $ticket->updated_at->diffForHumans() }}</span>
                </li>
            </ul>
        </div>
    </div>
</div>
@endsection
