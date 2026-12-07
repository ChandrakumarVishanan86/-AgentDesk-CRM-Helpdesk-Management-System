@extends('layouts.app')

@section('title', 'Tickets')

@section('content')
    @php $tabs = ['active' => 'Active', 'open' => 'Open', 'working' => 'In progress', 'resolved' => 'Resolved', 'all' => 'All']; @endphp

    <div class="page-head">
        <div>
            <h1>Tickets</h1>
            <p>Questions the agent handed to you. Most urgent first.</p>
        </div>
    </div>

    <nav class="tabs" aria-label="Filter tickets">
        @foreach ($tabs as $key => $label)
            <a href="{{ route('tickets.index', ['status' => $key]) }}" class="{{ $status === $key ? 'on' : '' }}" @if ($status === $key) aria-current="page" @endif>{{ $label }}</a>
        @endforeach
    </nav>

    @if ($tickets->isEmpty())
        <section class="panel">
            <div class="empty">
                <h3>No tickets here</h3>
                <p>When the agent cannot answer, it opens a ticket with the customer's question and contact details.</p>
            </div>
        </section>
    @else
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr><th>Ticket</th><th>Customer</th><th>Update</th><th>Opened</th></tr>
                </thead>
                <tbody>
                @foreach ($tickets as $t)
                    <tr>
                        <td style="min-width:16rem">
                            <strong>#{{ $t->id }} {{ $t->subject }}</strong>
                            @if ($t->summary)<div class="muted small clamp">{{ $t->summary }}</div>@endif
                            @if ($t->conversation_id)<a class="small" href="{{ route('conversations.show', $t->conversation_id) }}">Open conversation</a>@endif
                        </td>
                        <td class="small">
                            {{ $t->customer_name ?: 'Unknown' }}<br>
                            @if ($t->customer_email)<a href="mailto:{{ $t->customer_email }}">{{ $t->customer_email }}</a>@else<span class="muted">No email yet</span>@endif
                        </td>
                        <td>
                            <form method="POST" action="{{ route('tickets.update', $t->id) }}">
                                @csrf @method('PUT')
                                <label class="sr-only" for="st{{ $t->id }}">Status</label>
                                <select id="st{{ $t->id }}" name="status">
                                    @foreach (['open' => 'Open', 'working' => 'In progress', 'resolved' => 'Resolved'] as $v => $l)
                                        <option value="{{ $v }}" @selected($t->status === $v)>{{ $l }}</option>
                                    @endforeach
                                </select>
                                <label class="sr-only" for="pr{{ $t->id }}">Priority</label>
                                <select id="pr{{ $t->id }}" name="priority">
                                    @foreach (['high' => 'High', 'normal' => 'Normal', 'low' => 'Low'] as $v => $l)
                                        <option value="{{ $v }}" @selected($t->priority === $v)>{{ $l }}</option>
                                    @endforeach
                                </select>
                                <button class="btn btn-sm" type="submit">Save</button>
                            </form>
                        </td>
                        <td class="small muted num" style="white-space:nowrap">{{ $t->created_at->diffForHumans() }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif

    {{ $tickets->links('vendor.pagination.agentdesk') }}
@endsection
