@extends('layout')@section('content')
<div class="auth"><div class="auth-side"><div><div class="brand p-0"><i class="bi bi-shield-lock-fill"></i> SecureGuard</div><h1 class="mt-5">Reset your password by email.</h1></div></div>
 <div class="auth-form"><div class="box"><h2>Forgot password</h2><p class="text-muted mb-4">Enter your email and we will send a reset link.</p>
  @include('partials.flash')
  <form method="POST" action="/forgot-password">@csrf
   <label class="form-label" for="email">Email</label><input class="form-control mb-4" id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
   <button class="btn btn-dark w-100">Send reset link</button></form>
  <p class="mt-4 mb-0"><a href="/login">Back to sign in</a></p></div></div></div>
@endsection
