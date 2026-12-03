@extends('layout')@section('content')<div class="d-flex justify-content-between"><h4>Alerts</h4>
<form method="POST" action="/alerts/read">@csrf<button class="btn btn-sm btn-outline-dark">Mark all read</button></form></div>
<table class="table"><tr><th>Latest</th><th>Type</th><th>Message</th><th>Seen</th></tr>
@forelse($rows as $r)<tr class="{{ $r->is_read ? '' : 'table-warning' }}"><td>{{ $r->updated_at }}</td><td><span class="badge text-bg-{{ $r->severity }}">{{ $r->type }}</span></td><td>{{ $r->message }}</td><td>{{ $r->occurrences }}×</td></tr>
@empty<tr><td colspan="4" class="text-muted">No alerts yet.</td></tr>@endforelse</table>
<div class="mt-3">{{ $rows->links('pagination::bootstrap-5') }}</div>@endsection
