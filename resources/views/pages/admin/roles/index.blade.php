@extends('layouts.bootstrap')

@section('title', 'Manage Roles')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="h4 mb-1">System Roles</h2>
        <p class="text-muted small mb-0">Create and adjust user roles across the support system.</p>
    </div>
    <a href="{{ route('admin.roles.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> New Role
    </a>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Role Name</th>
                    <th>Description</th>
                    <th>Assigned Users</th>
                    <th>Type</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $protectedRoles = ['user', 'department_owner', 'admin'];
                @endphp
                @forelse($roles as $role)
                    @php
                        $isCore = in_array($role->name, $protectedRoles, true);
                    @endphp
                    <tr>
                        <td class="fw-semibold">{{ $role->name }}</td>
                        <td class="text-muted small">{{ $role->description ?? '—' }}</td>
                        <td>
                            <span class="badge bg-light text-dark border">{{ $role->users_count }}</span>
                        </td>
                        <td>
                            @if($isCore)
                                <span class="badge bg-dark">Core Role</span>
                            @else
                                <span class="badge bg-info text-dark">Custom</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('admin.roles.edit', $role) }}" class="btn btn-sm btn-outline-primary">
                                    Edit
                                </a>

                                @if(! $isCore && $role->users_count === 0)
                                    <form method="POST" action="{{ route('admin.roles.destroy', $role) }}"
                                          onsubmit="return confirm('Delete this role permanently?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">No roles found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
