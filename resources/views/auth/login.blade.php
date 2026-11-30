@extends('layouts.app')
@section('title', 'Sign In')
@section('content')
    <div class="auth-shell">
        <div class="form-heading"><p class="eyebrow">SECURE ACCESS</p><h1>Welcome <em>back.</em></h1><p class="lead">Sign in to manage customer and user accounts in Counter POS.</p></div>
        <section class="form-panel auth-panel" aria-labelledby="login-heading">
            <div class="form-panel-top"><h2 id="login-heading">Sign in</h2><span class="muted">Your session is protected</span></div>
            @include('partials.form-errors')
            <form method="POST" action="{{ route('login') }}" novalidate>
                @csrf
                <div class="form-grid">
                    <div class="form-field form-field-wide"><label for="email">Email address <span aria-hidden="true">*</span></label><input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>@error('email')<p id="email-error" class="field-error">{{ $message }}</p>@enderror</div>
                    <div class="form-field form-field-wide"><label for="password">Password <span aria-hidden="true">*</span></label><input id="password" name="password" type="password" autocomplete="current-password" required @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>@error('password')<p id="password-error" class="field-error">{{ $message }}</p>@enderror</div>
                    <label class="checkbox-field"><input type="checkbox" name="remember"> <span>Remember me on this device</span></label>
                </div>
                <div class="form-actions"><button class="button" type="submit">Sign in</button><a class="button button-secondary" href="{{ route('register') }}">Create an account</a></div>
            </form>
            <p class="auth-demo-note"><strong>Demo access</strong> admin@counterpos.test / password</p>
        </section>
    </div>
@endsection
