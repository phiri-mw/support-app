<?php

namespace App\Http\Controllers\Tickets;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use App\Models\Ticket;
use Illuminate\Support\Facades\DB;

class TicketReplyController extends Controller
{
    public function store(Request $request, Ticket $ticket): RedirectResponse
    {
        if ($ticket->user_id !== $request->user()->id) {
            abort(403, 'You do not have permission to reply to this ticket.');
        }

        if ($ticket->status === 'closed') {
            return back()->with('error', 'This ticket is closed and can no longer receive replies.');
        }

        $validated = $request->validate([
            'message' => ['required', 'string', 'max:5000'],
            'attachment' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf,doc,docx', 'max:5120'],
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

            // Re-open ticket if the department marked it resolved but the user still needs help
            if ($ticket->status === 'resolved') {
                $ticket->update(['status' => 'open']);
            }
        });

        return back()->with('success', 'Reply added to your ticket.');
    }
}
