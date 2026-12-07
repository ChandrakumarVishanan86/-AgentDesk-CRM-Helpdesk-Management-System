<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ResolvesBusiness;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    use ResolvesBusiness;

    public function edit()
    {
        return view('settings.edit', [
            'business' => $this->business(),
            'aiConnected' => filled(config('agentdesk.api_key')),
            'model' => config('agentdesk.model'),
        ]);
    }

    public function update(Request $request)
    {
        $b = $this->business();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'agent_name' => ['required', 'string', 'max:40'],
            'tagline' => ['nullable', 'string', 'max:140'],
            'greeting' => ['nullable', 'string', 'max:300'],
            'tone' => ['required', 'string', 'max:120'],
            'languages' => ['required', 'string', 'max:120'],
            'brand_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'escalation_email' => ['nullable', 'email', 'max:160'],
            'starter_prompts' => ['nullable', 'string', 'max:600'],
        ]);

        $prompts = collect(preg_split('/\R/u', (string) ($data['starter_prompts'] ?? '')))
            ->map(fn ($p) => trim($p))
            ->filter()
            ->map(fn ($p) => mb_substr($p, 0, 80))
            ->take(4)
            ->values()
            ->all();

        $data['starter_prompts'] = $prompts;
        $data['public_enabled'] = $request->boolean('public_enabled');

        $b->update($data);

        return back()->with('status', 'Settings saved.');
    }
}
