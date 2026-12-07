<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Models\Conversation;
use App\Models\Message;
use App\Services\AgentService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * Public side: the customer-facing chat page and its JSON endpoints.
 * Customers are anonymous; a conversation is identified by an unguessable token.
 */
class ChatController extends Controller
{
    public function show(Request $request, string $slug)
    {
        $business = Business::where('slug', $slug)->where('public_enabled', true)->firstOrFail();

        return view('chat.public', [
            'business' => $business,
            'embed' => $request->boolean('embed'),
        ]);
    }

    public function send(Request $request, string $slug, AgentService $agent)
    {
        $business = Business::where('slug', $slug)->where('public_enabled', true)->firstOrFail();

        $data = $request->validate([
            'message' => ['required', 'string', 'max:' . config('agentdesk.max_message_length')],
            'cid' => ['nullable', 'string', 'max:40'],
        ]);

        $conversation = null;
        if (!empty($data['cid'])) {
            $conversation = Conversation::where('public_id', $data['cid'])->where('business_id', $business->id)->first();
        }
        if (!$conversation) {
            $conversation = Conversation::create([
                'business_id' => $business->id,
                'public_id' => Str::random(32),
                'last_message_at' => now(),
            ]);
        }
        if ($conversation->status === 'closed') {
            $conversation->update(['status' => 'ai']);
        }

        $result = $agent->handle($conversation, trim($data['message']));

        return response()->json([
            'cid' => $conversation->public_id,
            'status' => $conversation->fresh()->status,
            'visitor_id' => $result['visitor']->id,
            'reply' => $result['reply'] ? $this->payload($result['reply']) : null,
        ]);
    }

    /** Lets the customer see replies typed by a human after taking over. */
    public function poll(Request $request, string $slug)
    {
        $business = Business::where('slug', $slug)->where('public_enabled', true)->firstOrFail();

        $conversation = Conversation::where('public_id', (string) $request->query('cid'))
            ->where('business_id', $business->id)->first();
        if (!$conversation) {
            return response()->json(['messages' => [], 'status' => 'ai']);
        }

        $messages = $conversation->messages()
            ->where('id', '>', (int) $request->query('after', 0))
            ->whereIn('role', ['human', 'agent'])
            ->orderBy('id')->get()
            ->map(fn ($m) => $this->payload($m))->values();

        return response()->json(['messages' => $messages, 'status' => $conversation->status]);
    }

    private function payload(Message $m): array
    {
        return [
            'id' => $m->id,
            'role' => $m->role,
            'body' => $m->body,
            'sources' => $m->role === 'agent' ? ($m->sources ?? []) : [],
        ];
    }
}
