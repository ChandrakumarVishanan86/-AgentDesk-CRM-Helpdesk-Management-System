@extends('layouts.app')

@section('title', 'Knowledge')

@section('content')
    <div class="page-head">
        <div>
            <h1>Knowledge</h1>
            <p>Everything {{ $business->agent_name }} is allowed to say. Short, factual notes work best: one topic per note.</p>
        </div>
        <div class="page-actions">
            <a class="btn btn-primary" href="{{ route('knowledge.create') }}">@include('partials.icon', ['name' => 'plus']) Add a note</a>
        </div>
    </div>

    <details class="panel" style="margin-bottom:1.5rem" {{ $errors->has('text') || $errors->has('file') ? 'open' : '' }}>
        <summary style="cursor:pointer;font-weight:650">Import a document</summary>
        <form method="POST" action="{{ route('knowledge.import') }}" enctype="multipart/form-data" style="margin-top:1rem">
            @csrf
            <div class="field">
                <label for="text">Paste text</label>
                <textarea id="text" name="text" placeholder="Paste a price list, policy or FAQ. It is split into notes at blank lines.">{{ old('text') }}</textarea>
                @error('text')<span class="error">{{ $message }}</span>@enderror
            </div>
            <div class="field">
                <label for="file">Or upload a file</label>
                <input id="file" type="file" name="file" accept=".txt,.md,.csv,text/plain,text/markdown,text/csv">
                <span class="hint">.txt, .md or .csv, up to 1 MB.</span>
                @error('file')<span class="error">{{ $message }}</span>@enderror
            </div>
            <button class="btn" type="submit">Split into notes</button>
        </form>
    </details>

    <form class="search" method="GET" action="{{ route('knowledge.index') }}" role="search">
        <input type="search" name="q" value="{{ $q }}" placeholder="Search your notes" aria-label="Search your notes">
        <button class="btn" type="submit">Search</button>
    </form>

    <section class="panel">
        @if ($items->isEmpty())
            <div class="empty">
                <h3>{{ $q !== '' ? 'No notes match that search' : 'No notes yet' }}</h3>
                <p>{{ $q !== '' ? 'Try a different word, or add a note about it.' : 'Start with the questions customers ask most: opening hours, prices, delivery, refunds.' }}</p>
                <a class="btn btn-primary" href="{{ route('knowledge.create') }}">Add a note</a>
            </div>
        @else
            <div class="rows">
                @foreach ($items as $item)
                    <div class="row">
                        <div class="grow">
                            <a class="title" href="{{ route('knowledge.edit', $item->id) }}">{{ $item->title }}</a>
                            <span class="meta clamp">{{ \Illuminate\Support\Str::limit($item->body, 180) }}</span>
                            <span class="meta">Updated {{ $item->updated_at->diffForHumans() }}</span>
                        </div>
                        <a class="btn btn-sm" href="{{ route('knowledge.edit', $item->id) }}">Edit</a>
                        <form method="POST" action="{{ route('knowledge.destroy', $item->id) }}" data-confirm="Delete &quot;{{ $item->title }}&quot;? The agent will stop using it.">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger" type="submit">Delete</button>
                        </form>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    {{ $items->links('vendor.pagination.agentdesk') }}
@endsection
