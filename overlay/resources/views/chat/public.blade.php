@php
    $hex = ltrim($business->brand_color, '#');
    [$r, $g, $b] = sscanf($hex, '%02x%02x%02x');
    $onBrand = (0.299 * $r + 0.587 * $g + 0.114 * $b) > 165 ? '#0e2a26' : '#ffffff';
    $initial = mb_strtoupper(mb_substr($business->agent_name, 0, 1));
    $prompts = $business->starter_prompts ?? [];
@endphp
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Chat with {{ $business->name }}</title>
    <meta name="robots" content="noindex">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,400..800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/agentdesk.css') }}">
</head>
<body class="chat-body {{ $embed ? 'embed' : '' }}">
<main class="chat"
      style="--brand: {{ $business->brand_color }}; --on-brand: {{ $onBrand }}"
      data-send="{{ route('chat.send', $business->slug) }}"
      data-poll="{{ route('chat.poll', $business->slug) }}"
      data-agent="{{ $business->agent_name }}">
    <header class="chat-top">
        <span class="avatar" aria-hidden="true">{{ $initial }}</span>
        <div>
            <b>{{ $business->agent_name }}</b>
            <span>{{ $business->tagline ?: $business->name }}</span>
        </div>
    </header>

    <div class="chat-feed" role="log" aria-live="polite" aria-label="Conversation">
        <div class="msg msg-agent">
            <div class="bubble">{{ $business->greeting ?: 'Hi, I am ' . $business->agent_name . '. How can I help?' }}</div>
        </div>
        @if (count($prompts))
            <div class="chips">
                @foreach ($prompts as $p)
                    <button type="button" class="chip" data-q="{{ $p }}">{{ $p }}</button>
                @endforeach
            </div>
        @endif
    </div>

    <form class="chat-form" autocomplete="off">
        <label class="sr-only" for="chat-input">Your message</label>
        <textarea id="chat-input" rows="1" maxlength="{{ config('agentdesk.max_message_length') }}" placeholder="Type your question"></textarea>
        <button type="submit" aria-label="Send message">@include('partials.icon', ['name' => 'send'])</button>
    </form>
    <p class="chat-note">{{ $business->agent_name }} answers from {{ $business->name }}'s own notes, and a person can step in. Please do not share passwords or card numbers.</p>
</main>
<script src="{{ asset('js/chat.js') }}" defer></script>
</body>
</html>
