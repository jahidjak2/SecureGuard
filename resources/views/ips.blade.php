@extends('layout')@section('content')<h4>IP monitoring</h4>
<form method="POST" action="/ips" class="row g-2 mb-4">@csrf<div class="col-auto"><input class="form-control" name="ip" placeholder="IP address" required></div>
<div class="col-auto"><select class="form-select" name="type"><option>block</option><option>allow</option></select></div><div class="col-auto"><button class="btn btn-dark">Save rule</button></div></form>
<div class="row g-4">
 <div class="col-lg-6"><h6>Block and allow rules</h6><table class="table">@forelse($rules as $r)<tr><td><code>{{ $r->ip }}</code></td><td><span class="badge text-bg-{{ $r->type=='block'?'danger':'success' }}">{{ $r->type }}</span></td>
 <td class="text-end"><form method="POST" action="/ips/{{ $r->id }}">@csrf @method('DELETE')<button class="btn btn-xs btn-outline-danger">Remove</button></form></td></tr>@empty<tr><td class="text-muted">No rules yet.</td></tr>@endforelse</table></div>
 <div class="col-lg-6"><h6>Failed logins by IP</h6><table class="table"><tr><th>IP</th><th>Attempts</th><th>Failed</th></tr>@foreach($top as $t)<tr><td><code>{{ $t->ip }}</code></td><td>{{ $t->total }}</td><td>{{ $t->failed }}</td></tr>@endforeach</table></div>
 <div class="col-lg-6"><h6>Most active IPs (important actions)</h6><table class="table"><tr><th>IP</th><th>Actions</th><th>Last seen</th></tr>@foreach($activity as $a)<tr><td><code>{{ $a->ip }}</code></td><td>{{ $a->actions }}</td><td>{{ $a->last_seen }}</td></tr>@endforeach</table></div>
 <div class="col-lg-6"><h6>Recent important requests</h6><table class="table"><tr><th>Time</th><th>User</th><th>Action</th><th>IP</th></tr>@foreach($recent as $a)<tr><td>{{ $a->created_at }}</td><td>{{ $a->user?->name ?? 'system' }}</td><td>{{ $a->action }}</td><td><code>{{ $a->ip }}</code></td></tr>@endforeach</table></div>
</div>@endsection
