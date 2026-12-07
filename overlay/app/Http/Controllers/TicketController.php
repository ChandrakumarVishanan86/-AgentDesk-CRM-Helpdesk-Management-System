<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ResolvesBusiness;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    use ResolvesBusiness;

    public function index(Request $request)
    {
        $b = $this->business();
        $status = $request->query('status', 'active');

        $tickets = $b->tickets()
            ->with('conversation')
            ->when($status === 'active', fn ($q) => $q->where('status', '!=', 'resolved'))
            ->when(in_array($status, ['open', 'working', 'resolved'], true), fn ($q) => $q->where('status', $status))
            ->orderByRaw("CASE priority WHEN 'high' THEN 0 WHEN 'normal' THEN 1 ELSE 2 END")
            ->orderByDesc('created_at')
            ->paginate(20)
            ->withQueryString();

        return view('tickets.index', ['business' => $b, 'tickets' => $tickets, 'status' => $status]);
    }

    public function update(Request $request, int $id)
    {
        $ticket = $this->business()->tickets()->findOrFail($id);
        $data = $request->validate([
            'status' => ['required', 'in:open,working,resolved'],
            'priority' => ['required', 'in:low,normal,high'],
        ]);
        $ticket->update($data);

        return back()->with('status', 'Ticket #' . $ticket->id . ' updated.');
    }
}
