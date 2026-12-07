<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ResolvesBusiness;
use Illuminate\Http\Request;

class ConversationController extends Controller
{
    use ResolvesBusiness;

    public function index(Request $request)
    {
        $b = $this->business();
        $filter = $request->query('filter', 'all');

        $conversations = $b->conversations()
            ->withCount('messages')
            ->when($filter === 'unresolved', fn ($q) => $q->where('unresolved', true))
            ->when(in_array($filter, ['ai', 'human', 'closed'], true), fn ($q) => $q->where('status', $filter))
            ->orderByDesc('last_message_at')
            ->paginate(20)
            ->withQueryString();

        return view('conversations.index', [
            'business' => $b,
            'conversations' => $conversations,
            'filter' => $filter,
        ]);
    }

    public function show(int $id)
    {
        $b = $this->business();
        $conversation = $b->conversations()->findOrFail($id);

        return view('conversations.show', [
            'business' => $b,
            'conversation' => $conversation,
            'messages' => $conversation->messages()->orderBy('id')->get(),
            'tickets' => $conversation->tickets()->get(),
        ]);
    }

    public function reply(Request $request, int $id)
    {
        $conversation = $this->business()->conversations()->findOrFail($id);
        $data = $request->validate(['body' => ['required', 'string', 'max:1500']]);

        $conversation->messages()->create(['role' => 'human', 'body' => $data['body']]);
        $conversation->update(['status' => 'human', 'last_message_at' => now()]);

        return back()->with('status', 'Reply sent. The agent is paused for this conversation.');
    }

    public function status(Request $request, int $id)
    {
        $conversation = $this->business()->conversations()->findOrFail($id);
        $data = $request->validate(['status' => ['required', 'in:ai,human,closed']]);

        $conversation->update([
            'status' => $data['status'],
            'unresolved' => $data['status'] === 'closed' ? false : $conversation->unresolved,
        ]);

        $labels = ['ai' => 'The agent is back in charge.', 'human' => 'You have taken over. The agent will stay quiet.', 'closed' => 'Conversation closed.'];
        return back()->with('status', $labels[$data['status']]);
    }

    public function resolve(int $id)
    {
        $this->business()->conversations()->findOrFail($id)->update(['unresolved' => false]);
        return back()->with('status', 'Marked as handled.');
    }
}
