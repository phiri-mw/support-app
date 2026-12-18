@extends('layouts.bootstrap')

@section('title', 'Manage User Roles')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="h4 mb-1">User Role Management</h2>
        <p class="text-muted small mb-0">Search registered users and adjust their assigned system roles.</p>
    </div>
</div>

{{-- Search Bar --}}
<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.users.index') }}" class="row g-2">
            <div class="col-md-9">
                <input type="text" name="search" class="form-control" placeholder="Search by name or email..."
                       value="{{ request('search') }}">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-secondary w-100">Search</button>
                @if(request()->filled('search'))
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Reset</a>
                @endif
            </div>
        </form>
    </div>
</div>

{{-- Users Table --}}
<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>User</th>
                    <th>Current Role</th>
                    <th>Managed Department</th>
                    <th>Joined</th>
                    <th class="text-end">Change Role</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $user->name }}</div>
                            <div class="text-muted small">{{ $user->email }}</div>
                        </td>
                        <td>
                            <span class="badge bg-secondary">{{ $user->role->name ?? 'user' }}</span>
                        </td>
                        <td class="small">
                            {{ $user->department->name ?? '—' }}
                        </td>
                        <td class="small text-muted">{{ $user->created_at->format('d M Y') }}</td>
                        <td class="text-end">
                            @if($user->id === auth()->id())
                                <span class="text-muted small fst-italic">Current Account</span>
                            @elseif($user->department)
                                <span class="text-muted small">Reassign department first</span>
                            @else
                                <form method="POST" action="{{ route('admin.users.role.update', $user) }}"
                                      class="d-inline-flex align-items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <select name="role_id" class="form-select form-select-sm" style="width: auto;">
                                        @foreach($roles as $role)
                                            <option value="{{ $role->id }}" @selected($user->role_id === $role->id)>
                                                {{ $role->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-outline-primary">Save</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">No users found matching your search.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $users->links() }}
</div>
@endsection
