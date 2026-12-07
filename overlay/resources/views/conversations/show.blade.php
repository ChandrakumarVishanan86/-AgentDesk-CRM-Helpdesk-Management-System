@extends('layouts.app')

@section('title', $conversation->label)

@section('content')
    @php
        $lastAgentId = optional($messages->where('role', 'agent')->last())->id;
        $statusLabel = ['ai' => 'Agent in charge', 'human' => 'You are in charge', 'closed' => 'Closed'];
    @endphp

    <div class="page-head">
        <div>
            <p style="margin:0 0 0.4rem"><a href="{{ route('conversations.index') }}">Back to inbox</a></p>
            <h1>{{ $conversation->label }}</h1>
            <p>Started {{ $conversation->created_at->format('j M Y, g:i a') }}</p>
        </div>
        <div class="page-actions">
            <span class="pill pill-{{ $conversation->status }}">{{ $statusLabel[$conversation->status] ?? $conversation->status }}</span>
            @if ($conversation->unresolved)<span class="pill pill-warn">Needs a look</span>@endif
        </div>
    </div>

    <div class="cols">
        <div>
            <div class="transcript">
                @foreach ($messages as $m)
                    <div class="msg msg-{{ $m->role }}">
                        <div class="who">
                            {{ $m->role === 'visitor' ? $conversation->label : ($m->role === 'agent' ? $business->agent_name . ' (agent)' : 'You (team)') }}
                            <span class="muted" style="font-weight:500">&nbsp;{{ $m->created_at->format('g:i a') }}</span>
                        </div>
                        <div class="bubble">{{ $m->body }}</div>

                        @if ($m->role === 'agent' && !empty($m->trace))
                            <details class="trace" {{ $m->id === $lastAgentId ? 'open' : '' }}>
                                <summary>{{ $m->id === $lastAgentId ? 'Hide working' : 'Show working' }}</summary>
                                @include('partials.trace', ['trace' => $m->trace])
                            </details>
                        @endif
                    </div>
                @endforeach
            </div>

            <div class="reply-box">
                <form method="POST" action="{{ route('conversations.reply', $conversation->id) }}">
                    @csrf
                    <div class="field">
                        <label for="body">Reply as your team</label>
                        <textarea id="body" name="body" maxlength="1500" required placeholder="The customer sees this in their chat. Sending pauses the agent for this conversation."></textarea>
                        @error('body')<span class="error">{{ $message }}</span>@enderror
                    </div>
                    <button class="btn btn-primary" type="submit">Send reply</button>
                </form>
            </div>
        </div>

        <aside>
            <section class="panel side-block">
                <h2 style="margin-bottom:0.8rem">Who is replying</h2>
                <div class="form-actions" style="margin:0">
                    @if ($conversation->status !== 'human')
                        <form method="POST" action="{{ route('conversations.status', $conversation->id) }}">
                            @csrf <input type="hidden" name="status" value="human">
                            <button class="btn btn-marigold" type="submit">Take over</button>
                        </form>
                    @endif
                    @if ($conversation->status !== 'ai')
                        <form method="POST" action="{{ route('conversations.status', $conversation->id) }}">
                            @csrf <input type="hidden" name="status" value="ai">
                            <button class="btn" type="submit">Hand back to {{ $business->agent_name }}</button>
                        </form>
                    @endif
                    @if ($conversation->status !== 'closed')
                        <form method="POST" action="{{ route('conversations.status', $conversation->id) }}" data-confirm="Close this conversation?">
                            @csrf <input type="hidden" name="status" value="closed">
                            <button class="btn btn-quiet" type="submit">Close</button>
                        </form>
                    @endif
                    @if ($conversation->unresolved)
                        <form method="POST" action="{{ route('conversations.resolve', $conversation->id) }}">
                            @csrf
                            <button class="btn btn-quiet" type="submit">Mark as handled</button>
                        </form>
                    @endif
                </div>
            </section>

            <section class="panel side-block">
                <h2 style="margin-bottom:0.8rem">Customer</h2>
                <dl class="kv">
                    <dt>Name</dt><dd>{{ $conversation->visitor_name ?: 'Not given' }}</dd>
                    <dt>Email</dt><dd>{{ $conversation->visitor_email ?: 'Not given' }}</dd>
                    <dt>Messages</dt><dd>{{ $messages->count() }}</dd>
                </dl>
            </section>

            <section class="panel side-block">
                <h2 style="margin-bottom:0.8rem">Tickets</h2>
                @forelse ($tickets as $t)
                    <div class="row" style="padding:0.4rem 0">
                        <div class="grow"><a class="title" href="{{ route('tickets.index', ['status' => 'all']) }}">#{{ $t->id }} {{ $t->subject }}</a></div>
                        <span class="pill pill-{{ $t->status }}">{{ ucfirst($t->status) }}</span>
                    </div>
                @empty
                    <p class="muted small">No ticket was opened for this conversation.</p>
                @endforelse
            </section>
        </aside>
    </div>
@endsection
