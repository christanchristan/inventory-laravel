@extends("layouts.layout")

@section("content")
<style>
    /* Full screen center container */
    body, html {
        height: 100%;
        margin: 0;
    }

    .login-container {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh; /* full viewport height */
        /* background-color: transparent; keep original background */
    }

    /* Login box */
    .login-box {
        width: 400px;
        transform: scale(1.3);
        transform-origin: center center;
    }

    /* Card styling */
    .card {
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        overflow: hidden;
    }

    /* Card body */
    .login-card-body {
        padding: 2rem;
        background-color: #ffffff; /* keep card background white */
    }

    /* Logo */
    .login-logo img {
        display: block;
        margin: 0 auto 20px;
    }

    /* Inputs */
    .login-box input.form-control {
        font-size: 1.2rem;
        height: 48px;
        border-radius: 8px;
    }

    .input-group-text {
        border-radius: 0 8px 8px 0;
        background-color: #f0f0f0;
    }

    /* Buttons */
    .login-box button.btn {
        font-size: 1.2rem;
        height: 48px;
        border-radius: 8px;
    }

    /* Remember me */
    .icheck-primary label {
        font-size: 1rem;
    }

    /* Error / status messages */
    .text-danger {
        font-size: 0.95rem;
        margin-bottom: 10px;
    }

    /* Links */
    .login-card-body a {
        color: #007bff;
        text-decoration: none;
    }
    .login-card-body a:hover {
        text-decoration: underline;
    }

    /* Responsive: smaller screens */
    @media (max-width: 768px) {
        .login-box {
            transform: scale(1);
            width: 90%;
        }
    }
</style>

<div class="login-container">
    <div class="login-box">
        <div class="login-logo">
            <img src="{{ asset('dist/img/inventoryUoG.png') }}" height="80" width="150" alt="Logo">
        </div>

        <div class="card">
            <div class="card-body login-card-body">
                <x-jet-validation-errors class="text text-danger" />

                <p class="login-box-msg">Sign in to start your session</p>

                @if (session('status'))
                    <div class="text text-danger">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="input-group mb-3">
                        <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required autofocus placeholder="Email">
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-envelope"></span>
                            </div>
                        </div>
                    </div>

                    <div class="input-group mb-3">
                        <input type="password" id="password" name="password" required autocomplete="current-password" class="form-control" placeholder="Password">
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-lock"></span>
                            </div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-8">
                            <div class="icheck-primary">
                                <input type="checkbox" name="remember" id="remember_me">
                                <label for="remember_me">Remember Me</label>
                            </div>
                        </div>
                        <div class="col-4">
                            <button type="submit" class="btn btn-primary btn-block">Sign In</button>
                        </div>
                    </div>
                </form>

                <p class="mb-0 text-center">
                    @if (Route::has('password.request'))
                        <a class="underline text-sm text-gray-600 hover:text-gray-900" href="{{ route('password.request') }}">
                            {{ __('Forgot your password?') }}
                        </a>
                    @endif
                </p>

            </div>
        </div>
    </div>
</div>
@endsection
