@extends('layouts.app')

@section('title', 'Overview')

@section('content')
    @php
        $hour = (int) now()->format('G');
        $greeting = $hour < 12 ? 'Good morning' : ($hour < 18 ? 'Good afternoon' : 'Good evening');
    @endphp

    <div class="page-head">
        <div>
            <h1>{{ $greeting }}, {{ \Illuminate\Support\Str::before(auth()->user()->name, ' ') }}</h1>
            <p>Here is how {{ $business->agent_name }} is doing for {{ $business->name }}.</p>
        </div>
        <div class="page-actions">
            <button class="btn" type="button" data-copy="{{ $business->chat_url }}">@include('partials.icon', ['name' => 'copy']) Copy chat link</button>
            <a class="btn btn-primary" href="{{ $business->chat_url }}" target="_blank" rel="noopener">Open customer chat</a>
        </div>
    </div>

    @if ($knowledgeCount === 0)
        <div class="panel" style="margin-bottom:2rem">
            <h2 style="margin-bottom:0.9rem">Start here</h2>
            <ol class="sequence" style="grid-template-columns:repeat(3,1fr)">
                <li><b>Teach the agent</b><span>Add prices, policies and hours as short notes, or paste a whole document.</span></li>
                <li><b>Try it yourself</b><span>Open the customer chat and ask something a customer would ask.</span></li>
                <li><b>Share the link</b><span>Send it to customers, or add the chat bubble to your website from Settings.</span></li>
            </ol>
            <div class="form-actions" style="margin-top:1.4rem">
                <a class="btn btn-primary" href="{{ route('knowledge.create') }}">Add the first note</a>
            </div>
        </div>
    @endif

    <div class="ledger">
        <div><span class="big num">{{ $total }}</span><span class="lbl">Conversations</span></div>
        <div><span class="big num">{{ $answerRate === null ? '-' : $answerRate . '%' }}</span><span class="lbl">Handled without a person</span></div>
        <div><span class="big num">{{ $openTickets }}</span><span class="lbl">Open tickets</span></div>
        <div><span class="big num">{{ $leadCount }}</span><span class="lbl">Leads captured</span></div>
    </div>

    <div class="cols">
        <div>
            <section class="panel">
                <div class="panel-head">
                    <h2>Conversations, last 14 days</h2>
                    <span class="muted small">Peak {{ $peak }} in a day</span>
                </div>
                <div class="bars" role="img" aria-label="Bar chart of conversations per day for the last 14 days">
                    @foreach ($series as $s)
                        <div class="bar {{ $loop->last ? 'today' : '' }} {{ $s['value'] === 0 ? 'zero' : '' }}"
                             style="--h: {{ $s['value'] === 0 ? 3 : max(8, round($s['value'] / $peak * 100)) }}%"
                             title="{{ $s['label'] }}: {{ $s['value'] }}"></div>
                    @endforeach
                </div>
                <div class="bar-labels" aria-hidden="true">
                    @foreach ($series as $s)<span>{{ $s['short'] }}</span>@endforeach
                </div>
            </section>

            <section class="panel">
                <div class="panel-head">
                    <h2>Recent conversations</h2>
                    <a href="{{ route('conversations.index') }}" class="small">See all</a>
                </div>
                @if ($recent->isEmpty())
                    <div class="empty">
                        <h3>No conversations yet</h3>
                        <p>When a customer messages your agent, the conversation shows up here with the full trace of how each answer was made.</p>
                        <a class="btn" href="{{ $business->chat_url }}" target="_blank" rel="noopener">Send the first message yourself</a>
                    </div>
                @else
                    <div class="rows">
                        @foreach ($recent as $c)
                            <div class="row">
                                <div class="grow">
                                    <a class="title clip" href="{{ route('conversations.show', $c->id) }}">{{ $c->label }}</a>
                                    <span class="meta clip" style="display:block">{{ \Illuminate\Support\Str::limit($c->firstVisitorMessage(), 90) }}</span>
                                </div>
                                @if ($c->unresolved)<span class="pill pill-warn">Needs a look</span>@endif
                                <span class="pill pill-{{ $c->status }}">{{ ['ai' => 'Agent', 'human' => 'You', 'closed' => 'Closed'][$c->status] ?? $c->status }}</span>
                                <span class="meta">{{ optional($c->last_message_at)->diffForHumans() }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>

        <section class="panel">
            <div class="panel-head">
                <h2>Teach the agent next</h2>
            </div>
            <p class="muted small" style="margin-bottom:0.9rem">Questions the agent could not match to your notes.</p>
            @if ($gaps->isEmpty())
                <div class="empty" style="padding:0.5rem 0 0.5rem">
                    <h3>No gaps so far</h3>
                    <p>When a customer asks something your notes do not cover, it appears here so you can write the answer once.</p>
                </div>
            @else
                <div class="rows">
                    @foreach ($gaps as $g)
                        <div class="row stack-row">
                            <div class="grow">
                                <span class="gap-q clamp">{{ $g['question'] }}</span>
                                <span class="meta">{{ $g['when']->diffForHumans() }}</span>
                            </div>
                            <a class="btn btn-sm" href="{{ route('knowledge.create', ['question' => $g['question']]) }}">Write answer</a>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
@endsection
