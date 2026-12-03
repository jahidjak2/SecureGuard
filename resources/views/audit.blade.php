@extends('layout')@section('content')<h4>Audit log</h4>
@php $show = fn($x) => is_null($x) ? '(empty)' : (is_scalar($x) ? $x : json_encode($x)); @endphp
<form class="row g-2 mb-3">
 <div class="col-auto"><select class="form-select" name="user_id"><option value="">All users</option>@foreach($users as $u)<option value="{{ $u->id }}" @selected(request('user_id')==$u->id)>{{ $u->name }}</option>@endforeach</select></div>
 <div class="col-auto"><input class="form-control" type="date" name="date" value="{{ request('date') }}"></div>
 <div class="col-auto"><input class="form-control" name="action" placeholder="Action, e.g. login" value="{{ request('action') }}"></div>
 <div class="col-auto"><button class="btn btn-dark">Filter</button> <a class="btn btn-outline-dark" href="/audit">Clear</a></div></form>
<table class="table"><tr><th>Time</th><th>User</th><th>Action</th><th>Record</th><th>Previous → updated value</th><th>IP</th></tr>
@forelse($rows as $r)@php $o=$r->old_values??[]; $n=$r->new_values??[]; @endphp
<tr><td>{{ $r->created_at }}</td><td>{{ $r->user?->name ?? 'system' }}</td><td>{{ $r->action }}</td><td>{{ $r->model }} {{ $r->model_id }}</td>
<td class="diff">@foreach(array_keys($n+$o) as $k)<div><code>{{ $k }}</code> @if(array_key_exists($k,$o))<del>{{ $show($o[$k]) }}</del> → @endif<ins>{{ $show($n[$k]??null) }}</ins></div>@endforeach</td><td><code>{{ $r->ip }}</code></td></tr>
@empty<tr><td colspan="6" class="text-muted">No entries match.</td></tr>@endforelse</table>
<div class="mt-3">{{ $rows->links('pagination::bootstrap-5') }}</div>@endsection
