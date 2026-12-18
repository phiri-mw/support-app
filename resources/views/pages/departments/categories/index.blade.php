@extends('layouts.bootstrap')

@section('title', $department->name . ' - Query Categories')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="h4 mb-1">{{ $department->name }} — Query Categories</h2>
        <p class="text-muted small mb-0">Manage the support categories users can select for your department.</p>
    </div>
    <a href="{{ route('department.categories.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> New Category
    </a>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Category Title</th>
                    <th>Tickets</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $category)
                    <tr>
                        <td class="fw-semibold">{{ $category->title }}</td>
                        <td>
                            <span class="badge bg-light text-dark border">{{ $category->tickets_count }}</span>
                        </td>
                        <td>
                            @if($category->is_active)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-secondary">Inactive</span>
                            @endif
                        </td>
                        <td class="small text-muted">{{ $category->created_at->format('d M Y') }}</td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                {{-- Toggle Active/Inactive Status --}}
                                <form method="POST" action="{{ route('department.categories.toggle', $category) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-outline-secondary">
                                        {{ $category->is_active ? 'Deactivate' : 'Activate' }}
                                    </button>
                                </form>

                                <a href="{{ route('department.categories.edit', $category) }}" class="btn btn-sm btn-outline-primary">
                                    Edit
                                </a>

                                @if($category->tickets_count === 0)
                                    <form method="POST" action="{{ route('department.categories.destroy', $category) }}"
                                          onsubmit="return confirm('Delete this category permanently?');">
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
                            No categories created yet. <a href="{{ route('department.categories.create') }}">Create your first category</a> so users can submit tickets to your department.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
