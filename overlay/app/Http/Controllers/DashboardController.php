<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ResolvesBusiness;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\Ticket;

class DashboardController extends Controller
{
    use ResolvesBusiness;

    public function index()
    {
        $b = $this->business();

        $since = now()->subDays(13)->startOfDay();
        $byDay = Conversation::where('business_id', $b->id)
            ->where('created_at', '>=', $since)
            ->get()
            ->groupBy(fn ($c) => $c->created_at->format('Y-m-d'));

        $series = [];
        for ($i = 13; $i >= 0; $i--) {
            $day = now()->subDays($i);
            $series[] = [
                'label' => $day->format('D j M'),
                'short' => $day->format('j'),
                'value' => count($byDay[$day->format('Y-m-d')] ?? []),
            ];
        }

        $total = Conversation::where('business_id', $b->id)->count();
        $unresolved = Conversation::where('business_id', $b->id)->where('unresolved', true)->count();
        $answered = $total - $unresolved;

        // Knowledge gaps: questions the agent could not match to anything it knows.
        $gaps = Message::where('role', 'agent')
            ->where('confidence', '<', config('agentdesk.min_confidence'))
            ->whereHas('conversation', fn ($q) => $q->where('business_id', $b->id))
            ->orderByDesc('id')
            ->limit(6)
            ->get()
            ->map(function ($m) {
                $question = Message::where('conversation_id', $m->conversation_id)
                    ->where('id', '<', $m->id)->where('role', 'visitor')
                    ->orderByDesc('id')->value('body');
                return ['question' => $question, 'conversation_id' => $m->conversation_id, 'when' => $m->created_at];
            })
            ->filter(fn ($g) => filled($g['question']));

        return view('dashboard', [
            'business' => $b,
            'series' => $series,
            'peak' => max(1, max(array_column($series, 'value'))),
            'total' => $total,
            'answerRate' => $total ? (int) round($answered / $total * 100) : null,
            'openTickets' => Ticket::where('business_id', $b->id)->where('status', '!=', 'resolved')->count(),
            'leadCount' => $b->leads()->count(),
            'knowledgeCount' => $b->knowledgeItems()->count(),
            'gaps' => $gaps,
            'recent' => Conversation::where('business_id', $b->id)->orderByDesc('last_message_at')->limit(5)->get(),
        ]);
    }
}
