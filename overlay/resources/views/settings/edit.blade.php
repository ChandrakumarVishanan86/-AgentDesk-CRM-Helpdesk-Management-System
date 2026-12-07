@extends('layouts.app')

@section('title', 'Settings')

@section('content')
    <div class="page-head">
        <div>
            <h1>Settings</h1>
            <p>How your agent introduces itself, and where customers find it.</p>
        </div>
    </div>

    <div class="cols cols-even">
        <form class="panel" method="POST" action="{{ route('settings.update') }}">
            @csrf @method('PUT')
            <h2 style="margin-bottom:1rem">Business and agent</h2>

            <div class="form-grid">
                <div class="field">
                    <label for="name">Business name</label>
                    <input id="name" type="text" name="name" value="{{ old('name', $business->name) }}" required>
                    @error('name')<span class="error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="agent_name">Agent name</label>
                    <input id="agent_name" type="text" name="agent_name" value="{{ old('agent_name', $business->agent_name) }}" required>
                    @error('agent_name')<span class="error">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="field">
                <label for="tagline">One line about the business</label>
                <input id="tagline" type="text" name="tagline" value="{{ old('tagline', $business->tagline) }}" maxlength="140">
                <span class="hint">Shown under the agent's name and given to the agent as background.</span>
                @error('tagline')<span class="error">{{ $message }}</span>@enderror
            </div>

            <div class="field">
                <label for="greeting">First message customers see</label>
                <textarea id="greeting" name="greeting" maxlength="300" style="min-height:5rem">{{ old('greeting', $business->greeting) }}</textarea>
                @error('greeting')<span class="error">{{ $message }}</span>@enderror
            </div>

            <div class="field">
                <label for="starter_prompts">Suggested questions</label>
                <textarea id="starter_prompts" name="starter_prompts" style="min-height:6rem">{{ old('starter_prompts', implode("\n", $business->starter_prompts ?? [])) }}</textarea>
                <span class="hint">One per line, up to four. Customers can tap them to start.</span>
                @error('starter_prompts')<span class="error">{{ $message }}</span>@enderror
            </div>

            <div class="form-grid">
                <div class="field">
                    <label for="tone">Tone of voice</label>
                    <input id="tone" type="text" name="tone" value="{{ old('tone', $business->tone) }}" required>
                    @error('tone')<span class="error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="languages">Languages you support</label>
                    <input id="languages" type="text" name="languages" value="{{ old('languages', $business->languages) }}" required>
                    @error('languages')<span class="error">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="form-grid">
                <div class="field">
                    <label for="brand_color">Chat colour</label>
                    <input id="brand_color" type="color" name="brand_color" value="{{ old('brand_color', $business->brand_color) }}">
                    @error('brand_color')<span class="error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="escalation_email">Team email</label>
                    <input id="escalation_email" type="email" name="escalation_email" value="{{ old('escalation_email', $business->escalation_email) }}">
                    <span class="hint">Where handover details are meant to go.</span>
                    @error('escalation_email')<span class="error">{{ $message }}</span>@enderror
                </div>
            </div>

            <label class="check" style="margin:0.4rem 0 1.25rem">
                <input type="checkbox" name="public_enabled" value="1" {{ old('public_enabled', $business->public_enabled) ? 'checked' : '' }}>
                Customer chat is switched on
            </label>

            <button class="btn btn-primary" type="submit">Save settings</button>
        </form>

        <div>
            <section class="panel">
                <h2 style="margin-bottom:0.4rem">Share the chat</h2>
                <p class="muted small" style="margin-bottom:0.9rem">Send this link to customers or put it in your social bio.</p>
                <div class="copy-row">
                    <code class="code">{{ $business->chat_url }}</code>
                    <button class="btn" type="button" data-copy="{{ $business->chat_url }}">Copy</button>
                </div>

                <h3 style="margin:1.5rem 0 0.3rem">Add a chat bubble to your website</h3>
                <p class="muted small" style="margin-bottom:0.9rem">Paste this just before the closing &lt;/body&gt; tag.</p>
                @php $snippet = '<script src="' . url('/embed.js') . '" data-agent="' . $business->slug . '" data-color="' . $business->brand_color . '" async></script>'; @endphp
                <div class="copy-row">
                    <code class="code" style="white-space:pre-wrap;overflow-wrap:anywhere">{{ $snippet }}</code>
                    <button class="btn" type="button" data-copy="{{ $snippet }}">Copy</button>
                </div>
            </section>

            <section class="panel">
                <h2 style="margin-bottom:0.5rem">AI connection</h2>
                @if ($aiConnected)
                    <p><span class="pill pill-resolved">Connected</span></p>
                    <p class="muted small" style="margin-top:0.6rem">Replies are written by Claude ({{ $model }}) using only your notes.</p>
                @else
                    <p><span class="pill pill-working">Offline mode</span></p>
                    <p class="muted small" style="margin-top:0.6rem">No API key found, so the agent answers by quoting your notes directly. To switch Claude on, add <strong>ANTHROPIC_API_KEY</strong> to your <strong>.env</strong> file and run <strong>php artisan config:clear</strong>.</p>
                @endif
            </section>
        </div>
    </div>
@endsection
