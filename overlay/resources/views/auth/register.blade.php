@extends('layouts.auth')

@section('title', 'Create your workspace')
@section('headline', 'Set up a support agent in ten minutes.')

@section('content')
    <h1>Create your workspace</h1>
    <p class="sub">One account, one business, one agent that knows it.</p>

    <form method="POST" action="{{ route('register') }}" novalidate>
        @csrf
        <div class="field">
            <label for="name">Your name</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" autocomplete="name" required autofocus>
            @error('name')<span class="error">{{ $message }}</span>@enderror
        </div>
        <div class="field">
            <label for="business">Business name</label>
            <input id="business" type="text" name="business" value="{{ old('business') }}" autocomplete="organization" required>
            @error('business')<span class="error">{{ $message }}</span>@enderror
        </div>
        <div class="field">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
            @error('email')<span class="error">{{ $message }}</span>@enderror
        </div>
        <div class="field">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" autocomplete="new-password" required>
            <span class="hint">At least 8 characters.</span>
            @error('password')<span class="error">{{ $message }}</span>@enderror
        </div>
        <div class="field">
            <label for="password_confirmation">Confirm password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" required>
        </div>
        <button class="btn btn-primary btn-block" type="submit">Create workspace</button>
    </form>

    <p class="alt">Already have one? <a href="{{ route('login') }}">Sign in</a></p>
@endsection
