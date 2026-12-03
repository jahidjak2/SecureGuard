@extends('layout')@section('content')
<h4>Change password</h4>
@if($forced)<div class="alert alert-danger">{{ $expired ? 'Your password has expired.' : 'An administrator requires you to choose a new password.' }} You must update it to continue.</div>@endif
<div class="card" style="max-width:520px"><div class="card-body">
<form method="POST" action="/account/password">@csrf
 <label class="form-label" for="cp">Current password</label><input class="form-control mb-3" id="cp" type="password" name="current_password" autocomplete="current-password" required>
 <label class="form-label" for="pw">New password</label><input class="form-control" id="pw" type="password" name="password" autocomplete="new-password" required>
 @include('partials.pwmeter')
 <label class="form-label" for="pc">Confirm new password</label><input class="form-control mb-4" id="pc" type="password" name="password_confirmation" required>
 <button class="btn btn-dark">Update password</button></form></div></div>
@endsection
