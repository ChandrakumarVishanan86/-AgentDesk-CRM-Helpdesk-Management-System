<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - AgentDesk</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,400..800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/agentdesk.css') }}">
</head>
<body>
<div class="auth">
    <section class="auth-side">
        <a href="{{ route('landing') }}" class="brand">@include('partials.brandmark') AgentDesk</a>
        <div>
            <h2>@yield('headline')</h2>
        </div>
        <div class="receipt" aria-hidden="true">
            <div class="receipt-head"><span>How this answer was made</span><span>1.8 s</span></div>
            <div class="receipt-body">
                <ol class="steps">
                    <li class="step"><span class="dot"></span><div><b>Searched your notes <span class="conf">100% match</span></b><span class="detail">Found: Repair warranty.</span></div></li>
                    <li class="step"><span class="dot dot-answer"></span><div><b>Wrote the reply</b><span class="detail">Claude wrote it using only the notes above.</span></div></li>
                </ol>
            </div>
        </div>
    </section>
    <section class="auth-form">
        <div class="box">
            @yield('content')
        </div>
    </section>
</div>
</body>
</html>
