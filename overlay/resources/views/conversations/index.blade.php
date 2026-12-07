@extends('layouts.app')

@section('title', 'Inbox')

@section('content')
    @php
        $tabs = ['all' => 'All', 'unresolved' => 'Needs a look', 'ai' => 'Agent in charge', 'human' => 'You in charge', 'closed' => 'Closed'];
        $statusLabel = ['ai' => 'Agent', 'human' => 'You', 'closed' => 'Closed'];
    @endphp

    <div class="page-head">
        <div>
            <h1>Inbox</h1>
            <p>Every customer conversation, with the agent's working shown for each answer.</p>
        </div>
    </div>

    <nav class="tabs" aria-label="Filter conversations">
        @foreach ($tabs as $key => $label)
            <a href="{{ route('conversations.index', ['filter' => $key]) }}" class="{{ $filter === $key ? 'on' : '' }}" @if ($filter === $key) aria-current="page" @endif>{{ $label }}</a>
        @endforeach
    </nav>

    <section class="panel">
        @if ($conversations->isEmpty())
            <div class="empty">
                <h3>Nothing here</h3>
                <p>{{ $filter === 'all' ? 'Conversations appear as soon as a customer sends the first message on your chat link.' : 'No conversations match this filter.' }}</p>
                @if ($filter === 'all')
                    <a class="btn" href="{{ $business->chat_url }}" target="_blank" rel="noopener">Open customer chat</a>
                @else
                    <a class="btn" href="{{ route('conversations.index') }}">Show all</a>
                @endif
            </div>
        @else
            <div class="rows">
                @foreach ($conversations as $c)
                    <div class="row">
                        <div class="grow">
                            <a class="title clip" href="{{ route('conversations.show', $c->id) }}">{{ $c->label }}</a>
                            <span class="meta clip" style="display:block">{{ \Illuminate\Support\Str::limit($c->firstVisitorMessage(), 110) }}</span>
                        </div>
                        @if ($c->unresolved)<span class="pill pill-warn">Needs a look</span>@endif
                        <span class="pill pill-{{ $c->status }}">{{ $statusLabel[$c->status] ?? $c->status }}</span>
                        <span class="meta num" style="min-width:5.5rem;text-align:right">{{ optional($c->last_message_at)->diffForHumans(null, true, true) }}</span>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    {{ $conversations->links('vendor.pagination.agentdesk') }}
@endsection
