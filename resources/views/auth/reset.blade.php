@extends('layout')@section('content')
<div class="auth"><div class="auth-side"><div><div class="brand p-0"><i class="bi bi-shield-lock-fill"></i> SecureGuard</div><h1 class="mt-5">Choose a new password.</h1></div></div>
 <div class="auth-form"><div class="box"><h2>New password</h2><p class="text-muted mb-4">It must meet the password policy.</p>
  @include('partials.flash')
  <form method="POST" action="/reset-password">@csrf<input type="hidden" name="token" value="{{ $token }}">
   <label class="form-label" for="email">Email</label><input class="form-control mb-3" id="email" type="email" name="email" value="{{ old('email',$email) }}" required>
   <label class="form-label" for="pw">New password</label><input class="form-control" id="pw" type="password" name="password" autocomplete="new-password" required>
   @include('partials.pwmeter')
   <label class="form-label" for="pc">Confirm password</label><input class="form-control mb-4" id="pc" type="password" name="password_confirmation" required>
   <button class="btn btn-dark w-100">Update password</button></form></div></div></div>
@endsection
