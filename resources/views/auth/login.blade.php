@extends('layout')@section('content')
<div class="auth">
 <div class="auth-side"><div><div class="brand p-0"><i class="bi bi-shield-lock-fill"></i> SecureGuard</div>
  <h1 class="mt-5">Watch logins, files and data from one place.</h1></div>
  <ul><li><i class="bi bi-person-lock"></i>Failed logins are counted, and accounts lock at your limit</li>
  <li><i class="bi bi-file-earmark-lock"></i>Changed files are flagged by hash comparison</li>
  <li><i class="bi bi-check2-square"></i>Mismatched and orphaned records show up before they cause trouble</li></ul></div>
 <div class="auth-form"><div class="box">
  <h2>Sign in</h2><p class="text-muted mb-4">Use your SecureGuard account.</p>
  @include('partials.flash')
  <form method="POST" action="/login">@csrf
   <label class="form-label" for="email">Email</label>
   <input class="form-control mb-3" id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
   <label class="form-label" for="password">Password</label>
   <input class="form-control mb-4" id="password" type="password" name="password" autocomplete="current-password" required>
   <button class="btn btn-dark w-100">Sign in</button></form>
  <p class="mt-3 mb-0"><a href="/forgot-password">Forgot your password?</a></p>
  <p class="mt-2 mb-0 text-muted">No account? <a href="/register">Create one</a></p>
 </div></div></div>
@endsection
