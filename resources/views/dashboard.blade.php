@extends('layout')@section('content')
<h4>Dashboard</h4>
@if(!$staff)
<div class="facts" style="grid-template-columns:repeat(2,1fr)"><div><b>{{ auth()->user()->two_factor_enabled ? 'On' : 'Off' }}</b><span>Two-factor sign-in</span></div><div><b style="font-size:1.1rem">{{ $pwAge }}</b><span>Password last changed</span></div></div>
<div class="card"><div class="card-header">Your recent sign-ins</div>
<table class="table"><tr><th>Time</th><th>IP address</th><th>Result</th></tr>
@forelse($mine as $m)<tr><td>{{ $m->created_at }}</td><td>{{ $m->ip }}</td><td>@if($m->success)<span class="badge text-bg-success">Success</span>@else<span class="badge text-bg-danger">Failed</span>@endif</td></tr>
@empty<tr><td colspan="3" class="text-muted">No sign-ins recorded yet.</td></tr>@endforelse</table></div>
@else
@php $attn = $alerts + $dataErrors + $failed24; $maxc = max(1, collect($checks)->max('n')); @endphp
<section class="posture {{ $attn ? 'attn' : '' }}">
 <div class="big">{{ $attn ? $attn.' '.\Illuminate\Support\Str::plural('item',$attn).' need attention' : 'Everything looks normal' }}</div>
 <div class="text-muted mt-1">Counts unread alerts, data errors and failed logins from the last 24 hours..</div>
 @if($attn)<div class="seg" role="img" aria-label="Breakdown of items needing attention">
  <span style="width:{{ $alerts/$attn*100 }}%;background:var(--signal)"></span><span style="width:{{ $dataErrors/$attn*100 }}%;background:var(--info)"></span><span style="width:{{ $failed24/$attn*100 }}%;background:var(--bad)"></span></div>
 <div class="legend"><span><i style="background:var(--signal)"></i>{{ $alerts }} unread alerts</span><span><i style="background:var(--info)"></i>{{ $dataErrors }} data errors</span><span><i style="background:var(--bad)"></i>{{ $failed24 }} failed logins</span></div>@endif
</section>
@if(auth()->user()->role==='admin' && !auth()->user()->two_factor_enabled)
<div class="alert alert-danger d-flex justify-content-between align-items-center"><span>Your admin account has no two-factor authentication.</span><a class="btn btn-sm btn-dark" href="/account/security">Turn it on</a></div>@endif
<div class="facts"><div><b>{{ $users }}</b><span>Total users</span></div><div><b>{{ $events }}</b><span>Security events, 7 days</span></div>
<div><b>{{ $failed24 }}</b><span>Failed logins, 24h</span></div><div><b>{{ $dataErrors }}</b><span>Data errors</span></div></div>
<div class="row g-3 mb-3">
 <div class="col-lg-5"><div class="card h-100"><div class="card-header">Failed logins, last 7 days</div><div class="card-body">
  <div class="bars">@foreach($days as $d)<div><span class="mb-1">{{ $d['failed'] }}</span><i style="height:{{ $d['failed']/$max*100 }}%"></i><span class="mt-1">{{ $d['day'] }}</span></div>@endforeach</div></div></div></div>
 <div class="col-lg-7"><div class="card h-100"><div class="card-header d-flex justify-content-between">Data validation results <a class="small fw-normal" href="/integrity">Open checks</a></div><div class="card-body py-2">
  @foreach($checks as $c)<div class="chk"><span>{{ $c['label'] }}</span><div class="track"><i style="width:{{ $c['n']/$maxc*100 }}%;background:{{ $c['n'] ? ($c['sev']=='danger'?'var(--bad)':'var(--signal)') : 'var(--ok)' }}"></i></div><b>{{ $c['n'] }}</b></div>@endforeach</div></div></div>
</div>
<div class="row g-3">
 <div class="col-lg-6"><div class="card h-100"><div class="card-header d-flex justify-content-between">Pending issues <a class="small fw-normal" href="/alerts">View all</a></div>
  <ul class="feed">@forelse($recentAlerts as $a)<li class="{{ $a->severity }}">{{ $a->message }}<small>{{ $a->created_at->diffForHumans() }} · {{ $a->type }}@if($a->occurrences>1) · seen {{ $a->occurrences }} times @endif</small></li>
  @empty<li class="text-muted">No unread alerts.</li>@endforelse</ul></div></div>
 <div class="col-lg-6"><div class="card h-100"><div class="card-header">Recent activity</div><ul class="feed">
  @forelse($recentActivity as $a)<li>{{ $a->action }} {{ $a->model }}<small>{{ $a->created_at->diffForHumans() }} · {{ $a->user?->name ?? 'system' }} · {{ $a->ip }}</small></li>@empty<li class="text-muted">No activity recorded.</li>@endforelse</ul></div></div>
</div>
@endif
@endsection
