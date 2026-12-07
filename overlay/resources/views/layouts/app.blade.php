@php
    $biz = \App\Models\Business::where('user_id', auth()->id())->first();
    $needsAttention = $biz ? $biz->conversations()->where('unresolved', true)->count() : 0;
    $activeTickets = $biz ? $biz->tickets()->where('status', '!=', 'resolved')->count() : 0;
    $nav = [
        ['dashboard', 'Overview', 'overview', 'dashboard', null],
        ['knowledge.index', 'Knowledge', 'knowledge', 'knowledge*', null],
        ['conversations.index', 'Inbox', 'inbox', 'conversations*', $needsAttention],
        ['tickets.index', 'Tickets', 'tickets', 'tickets*', $activeTickets],
        ['leads.index', 'Leads', 'leads', 'leads*', null],
        ['settings.edit', 'Settings', 'settings', 'settings*', null],
    ];
@endphp
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Overview') - AgentDesk</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,400..800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/agentdesk.css') }}">
</head>
<body>
<div class="shell">
    <aside class="rail">
        <a href="{{ route('dashboard') }}" class="brand">@include('partials.brandmark') AgentDesk</a>

        <nav aria-label="Main">
            @foreach ($nav as [$route, $label, $icon, $pattern, $badge])
                <a href="{{ route($route) }}" class="{{ request()->routeIs($pattern) ? 'active' : '' }}" @if (request()->routeIs($pattern)) aria-current="page" @endif>
                    @include('partials.icon', ['name' => $icon])
                    {{ $label }}
                    @if ($badge)<span class="count">{{ $badge }}</span>@endif
                </a>
            @endforeach
        </nav>

        <div class="rail-foot">
            @if ($biz)<strong>{{ $biz->name }}</strong>@endif
            <span class="small">{{ auth()->user()->email }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-sm btn-block" type="submit">Sign out</button>
            </form>
        </div>
    </aside>

    <main class="main">
        @if (session('status'))
            <div class="flash" role="status">{{ session('status') }}</div>
        @endif
        @yield('content')
    </main>
</div>
<script src="{{ asset('js/app.js') }}" defer></script>
</body>
</html>
