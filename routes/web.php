<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Tickets\TicketController;
use App\Http\Controllers\Tickets\TicketReplyController;
use App\Http\Controllers\Admin\RoleController as AdminRoleController;
use App\Http\Controllers\Admin\DepartmentController as AdminDepartmentController;
use App\Http\Controllers\Admin\UserRoleController as AdminUserRoleController;
use App\Http\Controllers\Departments\CategoryController as DepartmentCategoryController;
use App\Http\Controllers\Departments\DepartmentTicketController;
use Illuminate\Http\Request;

// Root landing page
Route::get('/', function (Request $request) {
    if ($request->user()) {
        return match ($request->user()->role?->name) {
            'admin' => redirect()->route('admin.departments.index'),
            'department_owner' => redirect()->route('department.tickets.index'),
            default => redirect()->route('tickets.index'),
        };
    }

    return view('welcome');
})->name('home');

Route::get('/dashboard', function () {
    return redirect()->route('home');
})->middleware(['auth'])->name('dashboard');

// -----------------------------------------------------------------------------
// 1. TICKETS (Authenticated Users)
// -----------------------------------------------------------------------------
Route::middleware(['auth'])->group(function () {
    // User ticket CRUD (index, create, store, show)
    Route::resource('tickets', TicketController::class)
        ->only(['index', 'create', 'store', 'show']);

    // User replies to their own tickets
    Route::post('tickets/{ticket}/replies', [TicketReplyController::class, 'store'])
        ->name('tickets.replies.store');
});

// -----------------------------------------------------------------------------
// 2. DEPARTMENTS (Department Owners)
// -----------------------------------------------------------------------------
Route::middleware(['auth', 'role:department_owner'])
    ->prefix('department')
    ->name('department.')
    ->group(function () {
        // Adjustable categories owned by the department
        Route::resource('categories', DepartmentCategoryController::class)
            ->except(['show']);

        // Quick toggle to activate/deactivate a category
        Route::patch('categories/{category}/toggle', [DepartmentCategoryController::class, 'toggleStatus'])
            ->name('categories.toggle');

        // Incoming tickets routed to this department's categories
        Route::get('tickets', [DepartmentTicketController::class, 'index'])
            ->name('tickets.index');
        Route::get('tickets/{ticket}', [DepartmentTicketController::class, 'show'])
            ->name('tickets.show');
        Route::patch('tickets/{ticket}/status', [DepartmentTicketController::class, 'updateStatus'])
            ->name('tickets.status.update');
        Route::post('tickets/{ticket}/replies', [DepartmentTicketController::class, 'reply'])
            ->name('tickets.replies.store');
    });

// -----------------------------------------------------------------------------
// 3. ADMIN (System Administrators)
// -----------------------------------------------------------------------------
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        // Adjustable system roles
        Route::resource('roles', AdminRoleController::class)
            ->except(['show']);

        // Departments & assigning department owners
        Route::resource('departments', AdminDepartmentController::class)
            ->except(['show']);

        // Manage users and update their assigned roles
        Route::get('users', [AdminUserRoleController::class, 'index'])
            ->name('users.index');
        Route::patch('users/{user}/role', [AdminUserRoleController::class, 'update'])
            ->name('users.role.update');
    });

require __DIR__.'/settings.php';
