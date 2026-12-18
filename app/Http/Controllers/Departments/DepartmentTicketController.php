<?php

namespace App\Http\Controllers\Departments;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use App\Models\Ticket;
use App\Models\Department;
use Illuminate\Support\Facades\DB;

class DepartmentTicketController extends Controller
{
    private function getUserDepartment(Request $request): Department
    {
        $department = $request->user()->department;

        if (! $department) {
            abort(403, 'You are not assigned to any department.');
        }

        return $department;
    }

    /**
     * Ensure the ticket belongs to one of this department's categories.
     */
    private function authorizeTicketAccess(Department $department, Ticket $ticket): void
    {
        if ($ticket->category->department_id !== $department->id) {
            abort(403, 'This ticket does not belong to your department.');
        }
    }

    public function index(Request $request)
    {
        $department = $this->getUserDepartment($request);

        $tickets = $department->tickets()
            ->with(['category', 'user'])
            ->when($request->filled('status'), fn ($q) => $q->where('tickets.status', $request->string('status')))
            ->when($request->filled('priority'), fn ($q) => $q->where('tickets.priority', $request->string('priority')))
            ->when($request->filled('category_id'), fn ($q) => $q->where('tickets.category_id', $request->integer('category_id')))
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search');
                $query->where(function ($q) use ($search) {
                    $q->where('tickets.ticket_number', 'ilike', "%{$search}%")
                      ->orWhere('tickets.subject', 'ilike', "%{$search}%")
                      ->orWhere('tickets.email', 'ilike', "%{$search}%");
                });
            })
            ->latest('tickets.created_at')
            ->paginate(15)
            ->withQueryString();

        $categories = $department->categories()->orderBy('title')->get();

        return view('pages.departments.tickets.index', compact('department', 'tickets', 'categories'));
    }

    public function show(Request $request, Ticket $ticket)
    {
        $department = $this->getUserDepartment($request);
        $ticket->load(['category', 'user', 'replies.user.role']);
        $this->authorizeTicketAccess($department, $ticket);

        return view('pages.departments.tickets.show', compact('department', 'ticket'));
    }

    public function updateStatus(Request $request, Ticket $ticket): RedirectResponse
    {
        $department = $this->getUserDepartment($request);
        $ticket->load('category');
        $this->authorizeTicketAccess($department, $ticket);

        $validated = $request->validate([
            'status' => ['required', Rule::in(['open', 'in_progress', 'resolved', 'closed'])],
        ]);

        $ticket->update([
            'status' => $validated['status'],
        ]);

        return back()->with('success', "Ticket {$ticket->ticket_number} status updated to " . str_replace('_', ' ', $validated['status']) . '.');
    }

    public function reply(Request $request, Ticket $ticket): RedirectResponse
    {
        $department = $this->getUserDepartment($request);
        $ticket->load('category');
        $this->authorizeTicketAccess($department, $ticket);

        if ($ticket->status === 'closed') {
            return back()->with('error', 'Cannot reply to a closed ticket. Reopen it first.');
        }

        $validated = $request->validate([
            'message' => ['required', 'string', 'max:5000'],
            'attachment' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf,doc,docx', 'max:5120'],
            'status' => ['nullable', Rule::in(['open', 'in_progress', 'resolved', 'closed'])],
        ]);

        DB::transaction(function () use ($request, $ticket, $validated) {
            $attachmentPath = null;

            if ($request->hasFile('attachment')) {
                $attachmentPath = $request->file('attachment')->store('ticket-attachments', 'public');
            }

            $ticket->replies()->create([
                'user_id' => $request->user()->id,
                'message' => $validated['message'],
                'attachment' => $attachmentPath,
            ]);

            // Update status if provided, or automatically move 'open' tickets to 'in_progress'
            if (! empty($validated['status'])) {
                $ticket->update(['status' => $validated['status']]);
            } elseif ($ticket->status === 'open') {
                $ticket->update(['status' => 'in_progress']);
            }
        });

        return back()->with('success', 'Reply sent successfully.');
    }
}
