<?php

return [
    // Put your key in .env as ANTHROPIC_API_KEY. Without it the agent still works
    // in offline mode (answers straight from the knowledge base).
    'api_key' => env('ANTHROPIC_API_KEY'),
    'model' => env('ANTHROPIC_MODEL', 'claude-sonnet-5-5'),
    'max_tokens' => (int) env('AGENTDESK_MAX_TOKENS', 700),

    // How many recent messages are sent to the model for context.
    'history_limit' => 12,

    // Below this knowledge-match score the question counts as a "knowledge gap".
    'min_confidence' => 0.5,

    'max_message_length' => 1000,
];
