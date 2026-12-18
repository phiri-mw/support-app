<?php

namespace App\Http\Controllers\Tickets;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use App\Models\Ticket;
use App\Models\Department;

class TicketController extends Controller
{
    /**
     * Ensure the logged-in user owns the requested ticket.
     */
    private function authorizeTicketOwner(Request $request, Ticket $ticket): void
    {
        if ($ticket->user_id !== $request->user()->id) {
            abort(403, 'You do not have permission to view this ticket.');
        }
    }

    public function index(Request $request)
    {
        $tickets = $request->user()
            ->tickets()
            ->with(['category.department'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search');
                $query->where(function ($q) use ($search) {
                    $q->where('ticket_number', 'ilike', "%{$search}%")
                      ->orWhere('subject', 'ilike', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('pages.tickets.index', compact('tickets'));
    }

    public function create()
    {
        // Load departments that have at least one active query category
        $departments = Department::whereHas('categories', fn ($q) => $q->where('is_active', true))
            ->with(['categories' => fn ($q) => $q->where('is_active', true)->orderBy('title')])
            ->orderBy('name')
            ->get();

        return view('pages.tickets.create', compact('departments'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => [
                'required',
                // Only allow selecting categories that are currently active
                Rule::exists('categories', 'id')->where('is_active', true),
            ],
            'email' => ['required', 'email', 'max:255'],
            'phone_number' => ['required', 'string', 'max:25'],
            'subject' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:5000'],
            'priority' => ['nullable', Rule::in(['low', 'medium', 'high'])],
            'attachment' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf,doc,docx', 'max:5120'],
        ]);

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('ticket-attachments', 'public');
        }

        $ticket = $request->user()->tickets()->create([
            'category_id' => $validated['category_id'],
            'email' => $validated['email'],
            'phone_number' => $validated['phone_number'],
            'subject' => $validated['subject'],
            'description' => $validated['description'],
            'priority' => $validated['priority'] ?? 'medium',
            'attachment' => $attachmentPath,
            'status' => 'open',
        ]);

        return redirect()
            ->route('pages.tickets.show', compact('ticket'))
            ->with('success', "Ticket {$ticket->ticket_number} submitted successfully.");
    }
    public function show(Request $request, Ticket $ticket)
    {
        $this->authorizeTicketOwner($request, $ticket);

        $ticket->load(['category.department', 'replies.user.role']);

        return view('pages.tickets.show', compact('ticket'));
    }
}
