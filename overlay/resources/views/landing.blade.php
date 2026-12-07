@php
    try {
        $demoExists = \App\Models\Business::where('slug', 'lanka-phone-fix')->exists();
    } catch (\Throwable $e) {
        $demoExists = false;
    }
@endphp
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AgentDesk - a support agent that shows its working</title>
    <meta name="description" content="AgentDesk answers customer questions from your own notes in English, Tamil or Sinhala, and shows exactly how it reached every answer.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,400..800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/agentdesk.css') }}">
</head>
<body>
<div class="site">
    <header class="site-nav">
        <a href="{{ route('landing') }}" class="brand">@include('partials.brandmark') AgentDesk</a>
        <nav class="links" aria-label="Account">
            @auth
                <a class="btn btn-primary btn-sm" href="{{ route('dashboard') }}">Open dashboard</a>
            @else
                <a class="btn btn-quiet btn-sm" href="{{ route('login') }}">Sign in</a>
                <a class="btn btn-primary btn-sm" href="{{ route('register') }}">Create workspace</a>
            @endauth
        </nav>
    </header>

    <section class="hero">
        <div>
            <h1>Answer customers at 2&nbsp;am, from your own notes.</h1>
            <p class="lede">AgentDesk is a support agent for small shops, clinics and classes. It replies in English, Tamil or Sinhala, hands tricky questions to you as a ticket, and shows exactly how it reached every answer.</p>
            <div class="cta">
                <a class="btn btn-primary" href="{{ route('register') }}">Create your workspace</a>
                @if ($demoExists)
                    <a class="btn" href="{{ route('chat.show', 'lanka-phone-fix') }}">Chat with the demo shop</a>
                @endif
            </div>
        </div>

        <div class="demo" aria-label="Example conversation with the working shown beside it">
            <div class="phone">
                <div class="phone-top">
                    <span class="avatar">A</span>
                    <div><b>Asha</b><br><span class="small">Lanka Phone Fix</span></div>
                </div>
                <div class="phone-body">
                    <div class="msg msg-visitor"><div class="bubble">ஸ்கிரீன் மாத்த எவ்வளவு ஆகும்? Samsung A34</div></div>
                    <div class="msg msg-agent"><div class="bubble">பெரும்பாலான ஆண்ட்ராய்டு போன்களுக்கு ரூ. 8,500 முதல். சரியான மாடலைச் சொன்னால் வேலை தொடங்கும் முன் விலையை உறுதிப்படுத்துவேன்.</div></div>
                </div>
            </div>
            <div class="receipt">
                <div class="receipt-head"><span>How this answer was made</span><span>1.8 s</span></div>
                <div class="receipt-body">
                    <ol class="steps">
                        <li class="step"><span class="dot"></span><div><b>Read the question</b><span class="detail">Tamil. Looking for: screen replacement price.</span></div></li>
                        <li class="step"><span class="dot"></span><div><b>Searched your notes <span class="conf">67% match</span></b><span class="detail">Found: Screen replacement prices.</span></div></li>
                        <li class="step"><span class="dot dot-answer"></span><div><b>Wrote the reply in Tamil</b><span class="detail">Price range only, exact price after the model is known.</span></div></li>
                        <li class="step"><span class="dot dot-tool"></span><div><b>Nothing to hand over</b><span class="detail">No ticket opened.</span></div></li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="band">
        <h2>What you get</h2>
        <dl class="facts">
            <div>
                <dt>It only says what you told it</dt>
                <dd>Add prices, policies and opening hours as short notes. When a question matches nothing, the agent says so instead of guessing.</dd>
            </div>
            <div>
                <dt>It hands over instead of stalling</dt>
                <dd>Anything it cannot answer becomes a ticket with the customer's question and contact details. Step into the chat yourself and the agent goes quiet.</dd>
            </div>
            <div>
                <dt>It shows its working</dt>
                <dd>Every reply comes with a record of what was searched, what was found and which actions were taken. Check any answer in a few seconds.</dd>
            </div>
            <div>
                <dt>It tells you what to write next</dt>
                <dd>Questions with no match collect on your overview. One click turns a question into a new note.</dd>
            </div>
            <div>
                <dt>It lives where customers already are</dt>
                <dd>Share one link, or paste one line of code to add a chat bubble to your website.</dd>
            </div>
        </dl>
    </section>

    <section class="band">
        <h2>How an answer is made</h2>
        <ol class="sequence">
            <li><b>A customer asks</b><span>In any of your languages, on your link or website.</span></li>
            <li><b>Your notes are searched</b><span>The best matches are pulled out, with a confidence score.</span></li>
            <li><b>Claude writes the reply</b><span>Using only those notes, in the customer's language. Without an API key it quotes your notes directly.</span></li>
            <li><b>You see the trace</b><span>Open any conversation to see each step, ticket and lead.</span></li>
        </ol>
    </section>

    <footer class="site-foot">
        <span>AgentDesk</span>
        <span>Built with Laravel, MySQL and the Claude API.</span>
    </footer>
</div>
</body>
</html>
