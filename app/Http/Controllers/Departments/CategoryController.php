<?php

namespace App\Http\Controllers\Departments;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use App\Models\Category;
use App\Models\Department;
use Illuminate\Support\Facades\DB;

class CategoryController extends Controller
{
    /**
     * Resolve the authenticated user's department or abort if unassigned.
     */
    private function getUserDepartment(Request $request): Department
    {
        $department = $request->user()->department;

        if (! $department) {
            abort(403, 'You are not assigned to any department.');
        }

        return $department;
    }

    /**
     * Ensure the requested category belongs to the user's department.
     */
    private function authorizeCategoryOwnership(Department $department, Category $category): void
    {
        if ($category->department_id !== $department->id) {
            abort(403, 'You do not have permission to manage this category.');
        }
    }

    public function index(Request $request)
    {
        $department = $this->getUserDepartment($request);

        $categories = $department->categories()
            ->withCount('tickets')
            ->latest()
            ->get();

        return view('pages.department.categories.index', compact('department', 'categories'));
    }

    public function create(Request $request)
    {
        $department = $this->getUserDepartment($request);

        return view('pages.department.categories.create', compact('department'));
    }

    public function store(Request $request): RedirectResponse
    {
        $department = $this->getUserDepartment($request);

        $validated = $request->validate([
            'title' => [
                'required',
                'string',
                'max:100',
                // Enforce uniqueness only within this specific department
                Rule::unique('categories', 'title')->where('department_id', $department->id),
            ],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $department->categories()->create([
            'title' => $validated['title'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()
            ->route('pages.department.categories.index')
            ->with('success', 'Category created successfully.');
    }

    public function edit(Request $request, Category $category)
    {
        $department = $this->getUserDepartment($request);
        $this->authorizeCategoryOwnership($department, $category);

        return view('pages.department.categories.edit', compact('department', 'category'));
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $department = $this->getUserDepartment($request);
        $this->authorizeCategoryOwnership($department, $category);

        $validated = $request->validate([
            'title' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categories', 'title')
                    ->where('department_id', $department->id)
                    ->ignore($category->id),
            ],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $category->update([
            'title' => $validated['title'],
            'is_active' => $request->boolean('is_active', $category->is_active),
        ]);

        return redirect()
            ->route('pages.department.categories.index')
            ->with('success', 'Category updated successfully.');
    }

    public function toggleStatus(Request $request, Category $category): RedirectResponse
    {
        $department = $this->getUserDepartment($request);
        $this->authorizeCategoryOwnership($department, $category);

        $category->update([
            'is_active' => ! $category->is_active,
        ]);

        $state = $category->is_active ? 'activated' : 'deactivated';

        return back()->with('success', "Category '{$category->title}' {$state}.");
    }

    public function destroy(Request $request, Category $category): RedirectResponse
    {
        $department = $this->getUserDepartment($request);
        $this->authorizeCategoryOwnership($department, $category);

        // Preserve historical ticket integrity if tickets already use this category
        if ($category->tickets()->exists()) {
            return back()->with('error', 'Cannot delete a category with existing tickets. Deactivate it instead.');
        }

        $category->delete();

        return redirect()
            ->route('pages.department.categories.index')
            ->with('success', 'Category deleted successfully.');
    }
}
