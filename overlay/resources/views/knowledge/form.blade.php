@extends('layouts.app')

@section('title', $item ? 'Edit note' : 'New note')

@section('content')
    <div class="page-head">
        <div>
            <h1>{{ $item ? 'Edit note' : 'New note' }}</h1>
            <p>Write it the way you would say it to a customer. Include the numbers, times and conditions.</p>
        </div>
    </div>

    <form class="panel" style="max-width:44rem" method="POST" action="{{ $item ? route('knowledge.update', $item->id) : route('knowledge.store') }}">
        @csrf
        @if ($item) @method('PUT') @endif

        @if ($prefill !== '')
            <div class="flash" role="note">A customer asked: &ldquo;{{ $prefill }}&rdquo;. Write the answer below.</div>
        @endif

        <div class="field">
            <label for="title">Topic</label>
            <input id="title" type="text" name="title" maxlength="140" value="{{ old('title', $item->title ?? $prefill) }}" required autofocus>
            <span class="hint">A short heading, like &ldquo;Refund policy&rdquo; or &ldquo;Delivery to Colombo&rdquo;.</span>
            @error('title')<span class="error">{{ $message }}</span>@enderror
        </div>

        <div class="field">
            <label for="body">What the agent should know</label>
            <textarea id="body" name="body" maxlength="8000" style="min-height:11rem" required>{{ old('body', $item->body ?? '') }}</textarea>
            @error('body')<span class="error">{{ $message }}</span>@enderror
        </div>

        <div class="form-actions">
            <button class="btn btn-primary" type="submit">{{ $item ? 'Save changes' : 'Save note' }}</button>
            <a class="btn btn-quiet" href="{{ route('knowledge.index') }}">Cancel</a>
        </div>
    </form>
@endsection
