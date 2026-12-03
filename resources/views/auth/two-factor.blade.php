@extends('layout')@section('content')
<div class="auth">
 <div class="auth-side"><div><div class="brand p-0"><i class="bi bi-shield-lock-fill"></i> SecureGuard</div>
  <h1 class="mt-5">One more step to sign in.</h1></div><ul><li><i class="bi bi-phone"></i>Codes refresh every 30 seconds</li></ul></div>
 <div class="auth-form"><div class="box">
  <h2>Enter your code</h2><p class="text-muted mb-4">Open your authenticator app and type the 6-digit code for SecureGuard.</p>
  @include('partials.flash')
  <form method="POST" action="/two-factor">@csrf
   <input class="form-control form-control-lg mb-4 text-center mono" name="code" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" autocomplete="one-time-code" autofocus required>
   <button class="btn btn-dark w-100">Verify and sign in</button></form>
  <p class="mt-4 mb-0"><a href="/login">Start over</a></p>
 </div></div></div>
@endsection
