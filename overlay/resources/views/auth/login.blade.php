@extends('layouts.auth')

@section('title', 'Sign in')
@section('headline', 'Your customers asked things while you were away.')

@section('content')
    <h1>Sign in</h1>
    <p class="sub">Pick up where you left off.</p>

    <form method="POST" action="{{ route('login') }}" novalidate>
        @csrf
        <div class="field">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required autofocus>
            @error('email')<span class="error">{{ $message }}</span>@enderror
        </div>
        <div class="field">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" autocomplete="current-password" required>
            @error('password')<span class="error">{{ $message }}</span>@enderror
        </div>
        <label class="check" style="margin-bottom:1.25rem"><input type="checkbox" name="remember" value="1"> Keep me signed in</label>
        <button class="btn btn-primary btn-block" type="submit">Sign in</button>
    </form>

    <p class="alt">New here? <a href="{{ route('register') }}">Create a workspace</a></p>
@endsection
