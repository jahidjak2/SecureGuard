@extends('layout')@section('content')<h4>Transactions</h4>
<div class="card mb-4"><div class="card-header">Add a transaction</div><div class="card-body">
<form method="POST" action="/transactions" class="row g-2">@csrf
 <div class="col-md-2"><select class="form-select" name="user_id" required><option value="">User</option>@foreach($users as $u)<option value="{{ $u->id }}" @selected(old('user_id')==$u->id)>{{ $u->name }}</option>@endforeach</select></div>
 <div class="col-md-2"><input class="form-control" name="reference" placeholder="Reference" value="{{ old('reference') }}" required></div>
 <div class="col-md-1"><input class="form-control" name="amount" placeholder="Amount" value="{{ old('amount') }}" required></div>
 <div class="col-md-3"><input class="form-control" name="email" placeholder="Email" value="{{ old('email') }}" required></div>
 <div class="col-md-2"><input class="form-control" name="phone" placeholder="+8801…" value="{{ old('phone') }}" required></div>
 <div class="col-md-2"><input class="form-control" type="date" name="transaction_date" value="{{ old('transaction_date') }}" required></div>
 <div class="col-12"><button class="btn btn-dark btn-sm">Add transaction</button> <span class="small text-muted ms-2">Invalid data is rejected with a specific message. Edits are recorded in the audit log.</span></div></form></div></div>
<div class="table-responsive"><table class="table"><tr><th>ID</th><th>User</th><th>Reference</th><th>Amount</th><th>Email</th><th>Phone</th><th>Date</th><th></th></tr>
@foreach($rows as $r)<tr><td>{{ $r->id }}<form id="f{{ $r->id }}" method="POST" action="/transactions/{{ $r->id }}">@csrf @method('PUT')</form></td><td>{{ $r->user_id }}</td><td>{{ $r->reference }}</td>
<td><input form="f{{ $r->id }}" class="form-control form-control-sm" name="amount" value="{{ $r->amount }}" style="min-width:80px"></td>
<td><input form="f{{ $r->id }}" class="form-control form-control-sm" name="email" value="{{ $r->email }}"></td>
<td><input form="f{{ $r->id }}" class="form-control form-control-sm" name="phone" value="{{ $r->phone }}"></td>
<td><input form="f{{ $r->id }}" class="form-control form-control-sm" name="transaction_date" value="{{ $r->transaction_date }}" style="min-width:110px"></td>
<td><button form="f{{ $r->id }}" class="btn btn-xs btn-dark">Save</button></td></tr>@endforeach</table></div>
<div class="mt-3">{{ $rows->links('pagination::bootstrap-5') }}</div>@endsection
