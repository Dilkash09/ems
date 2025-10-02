@extends('layouts.app')

@section('content')
<style>
    /*
    * This CSS is for demonstration purposes.
    * For a real application, place this in a separate CSS file.
    */
    body {
        background-color: #f8f9fa;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        font-family: 'Inter', sans-serif;
    }

    .register-container {
        width: 100%;
        max-width: 450px; /* Slightly wider for the extra fields */
        padding: 20px;
    }

    .register-card {
        background-color: #ffffff;
        padding: 3rem 2rem;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    }

    .register-header {
        text-align: center;
        font-size: 1.75rem;
        font-weight: 600;
        color: #333;
        margin-bottom: 2rem;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-label {
        font-weight: 500;
        color: #555;
        margin-bottom: 0.5rem;
        display: block;
    }

    .form-control {
        width: 100%;
        padding: 0.75rem 1rem;
        border-radius: 8px;
        border: 1px solid #e0e0e0;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        outline: none;
        border-color: #007bff;
        box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.15);
    }

    .form-check-group {
        display: flex;
        align-items: flex-start; /* Align checkbox and text at the top */
        margin-bottom: 1.5rem;
    }

    .form-check-input {
        margin-right: 0.5rem;
        margin-top: 0.25rem; /* Align checkbox visually */
    }

    .form-check-label {
        font-size: 0.9rem;
        color: #666;
    }

    .btn-full-width {
        width: 100%;
        padding: 0.75rem;
        font-size: 1rem;
        font-weight: 600;
        border-radius: 8px;
        margin-bottom: 1rem;
    }

    .form-links {
        text-align: center;
        font-size: 0.9rem;
        color: #666;
    }

    .form-links a {
        color: #007bff;
        text-decoration: none;
        font-weight: 500;
    }

    .form-links a:hover {
        text-decoration: underline;
    }
</style>

<div class="register-container">
    <div class="register-card">
        <h2 class="register-header">{{ __('Create a New Account') }}</h2>

        <form method="POST" action="{{ route('register') }}" class="register-form">
            @csrf

            <div class="form-group">
                <label for="name" class="form-label">{{ __('Name') }}</label>
                <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>
                @error('name')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="form-group">
                <label for="email" class="form-label">{{ __('Email Address') }}</label>
                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email">
                @error('email')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="form-group">
                <label for="password" class="form-label">{{ __('Password') }}</label>
                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">
                @error('password')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="form-group">
                <label for="password-confirm" class="form-label">{{ __('Confirm Password') }}</label>
                <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
            </div>

            <div class="form-check-group">
                <input class="form-check-input @error('agree_to_terms') is-invalid @enderror" type="checkbox" name="agree_to_terms" id="agree_to_terms" {{ old('agree_to_terms') ? 'checked' : '' }}>
                <label class="form-check-label" for="agree_to_terms">
                    {{ __('I agree to the') }} <a href="{{ route('privacy') }}" target="_blank">{{ __('Privacy Policy') }}</a> {{ __('and') }} <a href="{{ route('terms') }}" target="_blank">{{ __('Terms of Use') }}</a>
                </label>
                @error('agree_to_terms')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary btn-full-width">
                    {{ __('Register') }}
                </button>
            </div>
            
            <div class="form-links">
                {{ __('Already have an account?') }} <a href="{{ route('login') }}">{{ __('Login here') }}</a>
            </div>
        </form>
    </div>
</div>
@endsection