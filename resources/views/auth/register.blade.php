@extends('layouts.app')
@section('title', 'Create Account')
@section('content')
    <div class="auth-shell">
        <div class="form-heading"><p class="eyebrow">NEW TEAM MEMBER</p><h1>Create your <em>account.</em></h1><p class="lead">Register a secure staff account, then manage your POS directories.</p></div>
        <section class="form-panel auth-panel" aria-labelledby="register-heading">
            <div class="form-panel-top"><h2 id="register-heading">Create account</h2><span class="muted">Passwords are hashed before storage</span></div>
            @include('partials.form-errors')
            <form method="POST" action="{{ route('register') }}" novalidate>
                @csrf
                <div class="form-grid">
                    <div class="form-field form-field-wide"><label for="name">Full name <span aria-hidden="true">*</span></label><input id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" required autofocus @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>@error('name')<p id="name-error" class="field-error">{{ $message }}</p>@enderror</div>
                    <div class="form-field form-field-wide"><label for="email">Email address <span aria-hidden="true">*</span></label><input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>@error('email')<p id="email-error" class="field-error">{{ $message }}</p>@enderror</div>
                    <div class="form-field"><label for="password">Password <span aria-hidden="true">*</span></label><input id="password" name="password" type="password" minlength="8" autocomplete="new-password" required @error('password') aria-invalid="true" aria-describedby="password-error" @enderror><p class="field-hint">Use at least 8 characters.</p>@error('password')<p id="password-error" class="field-error">{{ $message }}</p>@enderror</div>
                    <div class="form-field"><label for="password_confirmation">Confirm password <span aria-hidden="true">*</span></label><input id="password_confirmation" name="password_confirmation" type="password" minlength="8" autocomplete="new-password" required @error('password_confirmation') aria-invalid="true" aria-describedby="password_confirmation-error" @enderror>@error('password_confirmation')<p id="password_confirmation-error" class="field-error">{{ $message }}</p>@enderror</div>
                </div>
                <div class="form-actions"><button class="button" type="submit">Create account</button><a class="button button-secondary" href="{{ route('login') }}">I already have an account</a></div>
            </form>
        </section>
    </div>
@endsection
