<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use App\Models\User;
use App\Models\Role;

class UserRoleController extends Controller
{
    public function index(Request $request)
    {
        $users = User::with(['role', 'department'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search');
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'ilike', "%{$search}%")
                      ->orWhere('email', 'ilike', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $roles = Role::orderBy('name')->get();

        return view('pages.admin.users.index', compact('users', 'roles'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'role_id' => ['required', 'exists:roles,id'],
        ]);

        // Prevent the logged-in admin from demoting themselves
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'You cannot change your own role.');
        }

        // Prevent demoting a user who actively owns a department without reassigning first
        if ($user->department()->exists()) {
            $ownerRole = Role::where('name', 'department_owner')->first();
            if ($ownerRole && (int) $validated['role_id'] !== $ownerRole->id) {
                return back()->with('error', 'Reassign this user\'s department before changing their role.');
            }
        }

        $user->update([
            'role_id' => $validated['role_id'],
        ]);

        return back()->with('success', "Updated role for {$user->name}.");
    }
}
