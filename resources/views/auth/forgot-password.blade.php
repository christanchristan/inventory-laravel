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
      <p class="login-box-msg">You forgot your password? Here you can easily retrieve a new password.</p>
      <x-jet-validation-errors class="text text-danger" />
      @if (session('status'))
            <div class="mb-4 font-medium text-sm text-green-600">
                {{ session('status') }}
            </div>
        @endif
     
        <form method="POST" action="{{ route('password.email') }}">
            @csrf
        <div class="input-group mb-3">
          <input type="email" class="form-control" id="email" name="email" :value="old('email')" required autofocus placeholder="Email">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-envelope"></span>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-12">
            <button type="submit" class="btn btn-primary btn-block">Request new password</button>
          </div>
          <!-- /.col -->
        </div>
      </form>

      <p class="mt-3 mb-1">
        <a href="{{route('login')}}">Login</a>
      </p>
    </div>
  </div>
</div>
@endsection
