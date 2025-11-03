@extends('layouts.auth')

@section('title', 'AdminLTE 4 | Login Page')

@section('content')
    <div class="login-box">
      <div class="login-logo">
        <a href="{{ url('/') }}"><b>Admin</b>LTE</a>
      </div>
      <div class="card">
        <div class="card-body login-card-body">
          <p class="login-box-msg">Sign in to start your session</p>
          @if(session('error')) 
            <div class="alert alert-danger">
              {{ session('error') }}
            </div>
          @endif

          <form action="{{ route('admin.login.store') }}" method="post">
            @csrf
            <div class="input-group mb-3">
              <input name="email" type="email" class="form-control" placeholder="Email" value="{{ old('email') }}" required autofocus />
              <div class="input-group-text"><span class="bi bi-envelope"></span></div>
            </div>
            @error('email')
              <div class="text-danger small mb-2">{{ $message }}</div>
            @enderror

            <div class="input-group mb-3">
              <input name="password" type="password" class="form-control" placeholder="Password" required />
              <div class="input-group-text"><span class="bi bi-lock-fill"></span></div>
            </div>
            @error('password')
              <div class="text-danger small mb-2">{{ $message }}</div>
            @enderror

            <div class="row">
              <div class="col-8">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" name="remember" id="remember" />
                  <label class="form-check-label" for="remember"> Remember Me </label>
                </div>
              </div>
              <div class="col-4">
                <div class="d-grid gap-2">
                  <button type="submit" class="btn btn-primary">Sign In</button>
                </div>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
@endsection