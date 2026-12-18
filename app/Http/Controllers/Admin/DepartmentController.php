<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use App\Models\Department;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\DB;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::with('owner')
            ->withCount(['categories', 'tickets'])
            ->latest()
            ->get();

        return view('pages.admin.departments.index', compact('departments'));
    }

    public function create()
    {
        // Fetch users who do not already own a department and are not admins
        $eligibleOwners = User::whereDoesntHave('department')
            ->whereHas('role', fn ($q) => $q->where('name', '!=', 'admin'))
            ->orderBy('name')
            ->get();

        return view('pages.admin.departments.create', compact('eligibleOwners'));
    }
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:departments,name'],
            'description' => ['nullable', 'string', 'max:500'],
            'user_id' => [
                'required',
                'exists:users,id',
                Rule::unique('departments', 'user_id'),
            ],
        ], [
            'user_id.unique' => 'This user is already assigned as the owner of another department.',
        ]);

        DB::transaction(function () use ($validated) {
            Department::create($validated);

            // Promote assigned user to department_owner role
            $ownerRole = Role::where('name', 'department_owner')->firstOrFail();
            User::whereKey($validated['user_id'])->update([
                'role_id' => $ownerRole->id,
            ]);
        });
        return redirect()
            ->route('pages.admin.departments.index')
            ->with('success', 'Department created and owner assigned.');
    }

    public function edit(Department $department)
    {
        // Include current owner plus any other users without a department
        $eligibleOwners = User::where(function ($query) use ($department) {
            $query->whereDoesntHave('department')
                  ->orWhere('id', $department->user_id);
        })
            ->whereHas('role', fn ($q) => $q->where('name', '!=', 'admin'))
            ->orderBy('name')
            ->get();

        return view('pages.admin.departments.edit', compact('department', 'eligibleOwners'));
    }

    public function update(Request $request, Department $department): RedirectResponse
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('departments', 'name')->ignore($department->id),
            ],
            'description' => ['nullable', 'string', 'max:500'],
            'user_id' => [
                'required',
                'exists:users,id',
                Rule::unique('departments', 'user_id')->ignore($department->id),
            ],
        ], [
            'user_id.unique' => 'This user is already assigned as the owner of another department.',
        ]);

        DB::transaction(function () use ($validated, $department) {
            $previousOwnerId = $department->user_id;
            $newOwnerId = (int) $validated['user_id'];

            $department->update($validated);

            // Swap roles if the department owner changed
            if ($previousOwnerId !== $newOwnerId) {
                $defaultUserRole = Role::where('name', 'user')->firstOrFail();
                $ownerRole = Role::where('name', 'department_owner')->firstOrFail();

                // Revert previous owner back to standard 'user' role
                User::whereKey($previousOwnerId)->update([
                    'role_id' => $defaultUserRole->id,
                ]);
                // Promote new owner to 'department_owner' role
                User::whereKey($newOwnerId)->update([
                    'role_id' => $ownerRole->id,
                ]);
            }
        });

        return redirect()
            ->route('pages.admin.departments.index')
            ->with('success', 'Department updated successfully.');
    }

    public function destroy(Department $department): RedirectResponse
    {
        // Prevent deletion if tickets already exist under this department's categories
        if ($department->tickets()->exists()) {
            return back()->with('error', 'Cannot delete a department that has existing support tickets.');
        }

        DB::transaction(function () use ($department) {
            $ownerId = $department->user_id;
            $department->delete();

            // Revert owner back to standard 'user' role
            $defaultUserRole = Role::where('name', 'user')->firstOrFail();
            User::whereKey($ownerId)->update([
                'role_id' => $defaultUserRole->id,
            ]);
        });
        return redirect()
            ->route('pages.admin.departments.index')
            ->with('success', 'Department deleted and owner reverted to user role.');
    }
}
