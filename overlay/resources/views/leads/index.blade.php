@extends('layouts.app')

@section('title', 'Leads')

@section('content')
    <div class="page-head">
        <div>
            <h1>Leads</h1>
            <p>Customers who asked to be contacted. The agent only saves details a customer gives it.</p>
        </div>
        @if ($leads->total() > 0)
            <div class="page-actions">
                <a class="btn" href="{{ route('leads.export') }}">Download CSV</a>
            </div>
        @endif
    </div>

    @if ($leads->isEmpty())
        <section class="panel">
            <div class="empty">
                <h3>No leads yet</h3>
                <p>When a customer shares a name and a phone or email and asks for a callback, the agent saves it here.</p>
            </div>
        </section>
    @else
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Interested in</th><th>Captured</th></tr></thead>
                <tbody>
                @foreach ($leads as $lead)
                    <tr>
                        <td><strong>{{ $lead->name }}</strong>@if ($lead->conversation_id)<br><a class="small" href="{{ route('conversations.show', $lead->conversation_id) }}">Open conversation</a>@endif</td>
                        <td>@if ($lead->email)<a href="mailto:{{ $lead->email }}">{{ $lead->email }}</a>@else<span class="muted">-</span>@endif</td>
                        <td>{{ $lead->phone ?: '-' }}</td>
                        <td>{{ $lead->interest ?: '-' }}</td>
                        <td class="small muted" style="white-space:nowrap">{{ $lead->created_at->format('j M Y') }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif

    {{ $leads->links('vendor.pagination.agentdesk') }}
@endsection
