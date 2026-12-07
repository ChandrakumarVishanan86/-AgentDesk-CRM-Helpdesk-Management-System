<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class ClaudeClient
{
    public function enabled(): bool
    {
        return filled(config('agentdesk.api_key'));
    }

    /**
     * One call to the Anthropic Messages API.
     * If you see "cURL error 60" on Windows, see README (curl.cainfo in php.ini).
     */
    public function message(string $system, array $messages, array $tools = []): array
    {
        $payload = [
            'model' => config('agentdesk.model'),
            'max_tokens' => config('agentdesk.max_tokens'),
            'system' => $system,
            'messages' => $messages,
        ];
        if ($tools) {
            $payload['tools'] = $tools;
        }

        $response = Http::withHeaders([
            'x-api-key' => config('agentdesk.api_key'),
            'anthropic-version' => '2023-06-01',
        ])->acceptJson()->timeout(45)->post('https://api.anthropic.com/v1/messages', $payload);

        if ($response->failed()) {
            throw new \RuntimeException('Claude API error ' . $response->status() . ': ' . mb_substr($response->body(), 0, 300));
        }

        return $response->json();
    }
}
