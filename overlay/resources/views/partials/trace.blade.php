{{-- Expects $trace (array of steps). The "receipt" that shows how an answer was made. --}}
@php
    $steps = $trace ?? [];
    $answerStep = collect($steps)->firstWhere('step', 'answer');
    $min = config('agentdesk.min_confidence');
@endphp
<div class="receipt">
    <div class="receipt-head">
        <span>How this answer was made</span>
        <span>{{ $answerStep ? number_format(($answerStep['ms'] ?? 0) / 1000, 1) . ' s' : '' }}</span>
    </div>
    <div class="receipt-body">
        <ol class="steps">
            @foreach ($steps as $t)
                @switch($t['step'] ?? '')
                    @case('search')
                        @php $conf = (float) ($t['confidence'] ?? 0); @endphp
                        <li class="step">
                            <span class="dot"></span>
                            <div>
                                <b>Searched your notes
                                    <span class="conf {{ $conf < $min ? 'low' : '' }}">{{ (int) round($conf * 100) }}% match</span>
                                </b>
                                <span class="detail">
                                    For &ldquo;{{ $t['query'] ?? '' }}&rdquo;.
                                    {{ !empty($t['hits']) ? 'Found: ' . implode(', ', $t['hits']) . '.' : 'Found nothing relevant.' }}
                                </span>
                            </div>
                        </li>
                        @break
                    @case('tool')
                        <li class="step">
                            <span class="dot dot-tool"></span>
                            <div>
                                <b>{{ ($t['name'] ?? '') === 'create_ticket' ? 'Opened a ticket for your team' : (($t['name'] ?? '') === 'capture_lead' ? 'Saved the customer as a lead' : 'Used a tool') }}</b>
                                <span class="detail">{{ $t['detail'] ?? '' }}</span>
                            </div>
                        </li>
                        @break
                    @case('note')
                        <li class="step">
                            <span class="dot dot-note"></span>
                            <div><b>Heads up</b><span class="detail">{{ $t['text'] ?? '' }}</span></div>
                        </li>
                        @break
                    @case('answer')
                        <li class="step">
                            <span class="dot dot-answer"></span>
                            <div>
                                <b>Wrote the reply</b>
                                <span class="detail">{{ ($t['mode'] ?? '') === 'claude' ? 'Claude wrote it using only the notes above.' : 'Taken directly from your notes (offline mode, no AI call).' }}</span>
                            </div>
                        </li>
                        @break
                @endswitch
            @endforeach
        </ol>
    </div>
</div>
