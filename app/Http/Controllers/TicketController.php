<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TicketController extends Controller
{
    // Ticket list eka penveema
    public function index()
    {
        $tickets = Ticket::with('user')
            ->when(auth()->user()->role !== 'admin', function ($query) {
                return $query->where('user_id', auth()->id());
            })
            ->latest()
            ->get();

        return Inertia::render('Tickets/Index', [
            'tickets' => $tickets
        ]);
    }

    // Aluth ticket ekak save kirima
    public function store(Request $request)
    {
        $validated = $request->validate([
            'subject' => 'required|string|max:255',
            'description' => 'required',
            'category' => 'required',
            'priority' => 'required|in:Low,Medium,High',
        ]);

        auth()->user()->tickets()->create($validated);

        return redirect()->route('tickets.index')->with('success', 'Ticket created successfully!');
    }

    
    public function show(Ticket $ticket)
    {
     
        return Inertia::render('Tickets/Show', [
            'ticket' => $ticket->load(['user', 'comments.user']),
        ]);
    }

    
    public function updateStatus(Request $request, Ticket $ticket)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        $request->validate(['status' => 'required|in:Open,In Progress,Resolved']);
        $ticket->update(['status' => $request->status]);

        return back();
    }
}
