@extends("layouts.layout")
@section("content")
<body class="hold-transition login-page">
<div class="login-box">
  <div class="login-logo">
  <img src="{{asset('dist/img/inventoryUoG.png')}}" height="80" width="150" alt="">
  </div>
  <!-- /.login-logo -->
  <div class="card">
    <div class="card-body login-card-body">
    
    <div class="mb-4 text-sm text-gray-600">
            {{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}
        </div>

        @if (session('status') == 'verification-link-sent')
            <div class="mb-4 font-medium text-sm text-green-600">
                {{ __('A new verification link has been sent to the email address you provided during registration.') }}
            </div>
        @endif
        <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                
                <div>
                    <button type="submit" class="btn btn-secondary">
                        {{ __('Resend Verification Email') }}
                    </button>
                </div>
            </form>
            <br>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit" class="btn btn-default">
                    {{ __('Log Out') }}
                </button>
            </form>
         </div>
    </div>


@endsection
