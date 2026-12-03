@extends('layout')@section('content')<h4>Login activity</h4>
<div class="mb-3"><a class="btn btn-sm {{ request('suspicious') ? 'btn-outline-dark' : 'btn-dark' }}" href="/logins">All attempts</a>
<a class="btn btn-sm {{ request('suspicious') ? 'btn-dark' : 'btn-outline-dark' }}" href="/logins?suspicious=1">Suspicious only</a></div>
<table class="table"><tr><th>Time</th><th>User</th><th>Email used</th><th>IP address</th><th>Result</th><th>Flag</th></tr>
@forelse($rows as $r)<tr class="{{ $r->suspicious ? 'sus' : '' }}"><td>{{ $r->created_at }}</td><td>{{ $r->user?->name ?? 'Unknown account' }}</td><td>{{ $r->email }}</td><td><code>{{ $r->ip }}</code></td>
<td>@if($r->success)<span class="badge text-bg-success">Success</span>@else<span class="badge text-bg-danger">Failed</span>@endif</td>
<td>@if($r->suspicious)<span class="badge text-bg-warning">Suspicious</span>@endif</td></tr>
@empty<tr><td colspan="6" class="text-muted">Nothing to show.</td></tr>@endforelse</table>
<div class="mt-3">{{ $rows->links('pagination::bootstrap-5') }}</div>@endsection
