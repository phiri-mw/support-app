@extends('layouts.bootstrap')

@section('title', 'Manage Departments')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="h4 mb-1">Departments</h2>
        <p class="text-muted small mb-0">Create departments and assign department owners to manage query categories.</p>
    </div>
    <a href="{{ route('admin.departments.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> New Department
    </a>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Department Name</th>
                    <th>Department Owner</th>
                    <th>Categories</th>
                    <th>Total Tickets</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($departments as $department)
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $department->name }}</div>
                            @if($department->description)
                                <div class="text-muted small">{{ Str::limit($department->description, 60) }}</div>
                            @endif
                        </td>
                        <td>
                            <div class="fw-semibold small">{{ $department->owner->name ?? 'Unassigned' }}</div>
                            <div class="text-muted small">{{ $department->owner->email ?? '' }}</div>
                        </td>
                        <td><span class="badge bg-light text-dark border">{{ $department->categories_count }}</span></td>
                        <td><span class="badge bg-light text-dark border">{{ $department->tickets_count }}</span></td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('admin.departments.edit', $department) }}" class="btn btn-sm btn-outline-primary">
                                    Edit
                                </a>

                                @if($department->tickets_count === 0)
                                    <form method="POST" action="{{ route('admin.departments.destroy', $department) }}"
                                          onsubmit="return confirm('Delete this department? Its owner will revert to the standard user role.');">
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
                        <td colspan="5" class="text-center py-4 text-muted">
                            No departments created yet. <a href="{{ route('admin.departments.create') }}">Create your first department</a>.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
