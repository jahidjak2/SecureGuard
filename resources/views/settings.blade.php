@extends('layout')@section('content')
<h4>Settings</h4>
<form method="POST" action="/settings" style="max-width:640px">@csrf
<div class="card mb-3"><div class="card-header">Login protection</div><div class="card-body">
 <div class="row g-3">
 <div class="col-sm-6"><label class="form-label">Failed logins before lockout</label><input class="form-control" type="number" name="max_failed_logins" value="{{ old('max_failed_logins',$v['max_failed_logins']) }}"></div>
 <div class="col-sm-6"><label class="form-label">Counting window (minutes)</label><input class="form-control" type="number" name="failed_window_minutes" value="{{ old('failed_window_minutes',$v['failed_window_minutes']) }}"></div>
 <div class="col-sm-6"><label class="form-label">Lockout length (minutes)</label><input class="form-control" type="number" name="lock_minutes" value="{{ old('lock_minutes',$v['lock_minutes']) }}"></div>
 <div class="col-sm-6"><label class="form-label">Requests per minute before an IP alert</label><input class="form-control" type="number" name="requests_per_minute" value="{{ old('requests_per_minute',$v['requests_per_minute']) }}"></div></div></div></div>
<div class="card mb-3"><div class="card-header">Password policy</div><div class="card-body"><div class="row g-3">
 <div class="col-sm-6"><label class="form-label">Minimum strength</label><select class="form-select" name="password_policy"><option value="medium" @selected(old('password_policy',$v['password_policy'])==='medium')>Medium or better</option><option value="strong" @selected(old('password_policy',$v['password_policy'])==='strong')>Strong only</option></select></div>
 <div class="col-sm-6"><label class="form-label">Expire passwords after (days)</label><input class="form-control" type="number" name="password_max_age_days" value="{{ old('password_max_age_days',$v['password_max_age_days']) }}"><div class="form-text">0 means passwords never expire.</div></div></div></div></div>
<div class="card mb-3"><div class="card-header">Email alerts</div><div class="card-body">
 <label class="form-label">Send alerts to</label><input class="form-control" type="email" name="alert_email" value="{{ old('alert_email',$v['alert_email']) }}" placeholder="security@example.com">
 <div class="form-text mb-3">Leave empty to turn email off. Set MAIL_* in .env to deliver; the default mailer only writes to the log.</div>
 <div class="form-check"><input class="form-check-input" type="checkbox" id="all" name="email_all" value="1" @checked($v['email_all']==='1')><label class="form-check-label" for="all">Email every alert, not only critical ones</label></div></div></div>
<button class="btn btn-dark">Save settings</button></form>
@endsection
