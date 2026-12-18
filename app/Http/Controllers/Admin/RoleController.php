<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use App\Models\Role;

class RoleController extends Controller
{
     /**
     * Core roles required for application middleware and default registration.
     */
    private const PROTECTED_ROLES = ['user', 'department_owner', 'admin'];

    public function index()
    {
        $roles = Role::withCount('users')->latest()->get();

        return view('pages.admin.roles.index', compact('roles'));
    }

    public function create()
    {
        return view('pages.admin.roles.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:50', 'alpha_dash', 'unique:roles,name'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);
        Role::create([
            'name' => strtolower($validated['name']),
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()
            ->route('pages.admin.roles.index')
            ->with('success', 'Role created successfully.');
    }

    public function edit(Role $role)
    {
        return view('pages.admin.roles.edit', compact('role'));
    }

    public function update(Request $request, Role $role): RedirectResponse
    {
        $isProtected = in_array($role->name, self::PROTECTED_ROLES, true);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:50',
                'alpha_dash',
                Rule::unique('roles', 'name')->ignore($role->id),],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        // Prevent renaming core system roles so middleware checks never break
        if ($isProtected && strtolower($validated['name']) !== $role->name) {
            return back()->withErrors([
                'name' => "The core '{$role->name}' role name cannot be changed.",
            ]);
        }

        $role->update([
            'name' => $isProtected ? $role->name : strtolower($validated['name']),
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()
            ->route('pages.admin.roles.index')
            ->with('success', 'Role updated successfully.');
    }

    public function destroy(Role $role): RedirectResponse
    {
        if (in_array($role->name, self::PROTECTED_ROLES, true)) {
            return back()->with('error', "Core role '{$role->name}' cannot be deleted.");
        }

        if ($role->users()->exists()) {
            return back()->with('error', 'Cannot delete a role that is currently assigned to users.');
        }

        $role->delete();

        return redirect()
            ->route('pages.admin.roles.index')
            ->with('success', 'Role deleted successfully.');
    }

}
