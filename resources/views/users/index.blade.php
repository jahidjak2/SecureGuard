@extends('layout')@section('content')<h4>Users</h4>
<div class="table-responsive"><table class="table"><tr><th>User</th><th>Role</th><th>Status</th><th>Last sign-in</th><th>Actions</th></tr>
@foreach($users as $u)@php $self = $u->id === auth()->id(); @endphp
<tr><td><b>{{ $u->name }}</b><div class="small text-muted">{{ $u->email }}</div></td>
<td>@if($self)<span class="badge text-bg-primary">{{ $u->role }}</span> <span class="small text-muted">(you)</span>
 @else<form method="POST" action="/users/{{ $u->id }}/role" class="inline-form">@csrf<select class="form-select form-select-sm" name="role" style="width:auto">@foreach(['user','moderator','admin'] as $r)<option @selected($u->role==$r)>{{ $r }}</option>@endforeach</select><button class="btn btn-xs btn-outline-dark">Save</button></form>@endif</td>
<td>@if($u->is_active)<span class="badge text-bg-success">Active</span>@else<span class="badge text-bg-danger">Disabled</span>@endif
 @if($u->locked_until?->isFuture())<span class="badge text-bg-warning">Locked</span>@endif
 @if($u->two_factor_enabled)<span class="badge text-bg-primary">2FA</span>@endif @if($u->must_change_password)<span class="badge text-bg-secondary">Must change password</span>@endif</td>
<td class="small">{{ isset($last[$u->id]) ? \Illuminate\Support\Carbon::parse($last[$u->id])->diffForHumans() : 'Never' }}</td>
<td><div class="inline-form">
 @if($u->locked_until?->isFuture())<form method="POST" action="/users/{{ $u->id }}/unlock">@csrf<button class="btn btn-xs btn-outline-dark">Unlock</button></form>@endif
 @unless($self)<form method="POST" action="/users/{{ $u->id }}/toggle">@csrf<button class="btn btn-xs btn-outline-{{ $u->is_active?'danger':'success' }}">{{ $u->is_active?'Disable':'Enable' }}</button></form>@endunless
 <form method="POST" action="/users/{{ $u->id }}/force-password">@csrf<button class="btn btn-xs btn-outline-dark">Require new password</button></form>
 @if($u->two_factor_enabled)<form method="POST" action="/users/{{ $u->id }}/reset-2fa" onsubmit="return confirm('Reset two-factor for this user?')">@csrf<button class="btn btn-xs btn-outline-dark">Reset 2FA</button></form>@endif
</div></td></tr>@endforeach</table></div>@endsection
