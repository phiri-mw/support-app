@extends('layouts.app')

@section('title', 'Ticket ' . $ticket->ticket_number)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h2 class="h4 mb-1">{{ $ticket->ticket_number }}: {{ $ticket->subject }}</h2>
        <span class="text-muted small">
            Department: <strong>{{ $ticket->category->department->name }}</strong> &bull;
            Category: <strong>{{ $ticket->category->title }}</strong>
        </span>
    </div>
    <a href="{{ route('tickets.index') }}" class="btn btn-outline-secondary btn-sm">Back to My Tickets</a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        {{-- Original Ticket Message --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-semibold">Initial Request</span>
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
        <h5 class="h6 text-uppercase text-muted mb-3">Replies ({{ $ticket->replies->count() }})</h5>

        @forelse($ticket->replies as $reply)
            @php
                $isStaff = $reply->user_id !== $ticket->user_id;
            @endphp
            <div class="card shadow-sm mb-3 {{ $isStaff ? 'border-primary' : '' }}">
                <div class="card-header {{ $isStaff ? 'bg-primary bg-opacity-10' : 'bg-white' }} d-flex justify-content-between align-items-center">
                    <div>
                        <strong>{{ $reply->user->name }}</strong>
                        @if($isStaff)
                            <span class="badge bg-primary ms-1">Support Staff</span>
                        @endif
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
            <p class="text-muted small mb-4">No replies yet. A department representative will respond shortly.</p>
        @endforelse

        {{-- Reply Form --}}
        @if($ticket->status !== 'closed')
            <div class="card shadow-sm mt-4">
                <div class="card-header bg-white fw-semibold">Post a Reply</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('tickets.replies.store', $ticket) }}" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <textarea name="message" rows="4" class="form-control @error('message') is-invalid @enderror"
                                      placeholder="Write your reply here..." required>{{ old('message') }}</textarea>
                            @error('message')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <input type="file" name="attachment" class="form-control form-control-sm @error('attachment') is-invalid @enderror">
                            @error('attachment')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary">Send Reply</button>
                    </form>
                </div>
            </div>
        @else
            <div class="alert alert-secondary">
                This ticket is <strong>closed</strong>. If you still need assistance, please open a new ticket.
            </div>
        @endif
    </div>

    {{-- Ticket Metadata Sidebar --}}
    <div class="col-lg-4">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-semibold">Ticket Details</div>
            <ul class="list-group list-group-flush">
                <li class="list-group-item d-flex justify-content-between">
                    <span class="text-muted">Status</span>
                    <span class="fw-semibold">{{ ucfirst(str_replace('_', ' ', $ticket->status)) }}</span>
                </li>
                <li class="list-group-item d-flex justify-content-between">
                    <span class="text-muted">Priority</span>
                    <span class="fw-semibold">{{ ucfirst($ticket->priority) }}</span>
                </li>
                <li class="list-group-item d-flex justify-content-between">
                    <span class="text-muted">Email</span>
                    <span>{{ $ticket->email }}</span>
                </li>
                <li class="list-group-item d-flex justify-content-between">
                    <span class="text-muted">Phone</span>
                    <span>{{ $ticket->phone_number }}</span>
                </li>
                <li class="list-group-item d-flex justify-content-between">
                    <span class="text-muted">Last Updated</span>
                    <span class="small">{{ $ticket->updated_at->diffForHumans() }}</span>
                </li>
            </ul>
        </div>
    </div>
</div>
@endsection
