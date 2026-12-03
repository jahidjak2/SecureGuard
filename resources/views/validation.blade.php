@extends('layout')@section('content')<h4>Validation errors</h4>
<p class="text-muted">Required fields, email, phone, date and numeric checks on the transactions table. New and edited records are blocked from saving if they fail these rules.</p>
<div class="row g-3 mb-3"><div class="col-lg-4"><div class="card"><div class="card-header">Errors by type</div><div class="card-body py-2">
@forelse($byMessage as $m => $n)<div class="d-flex justify-content-between py-1 small"><span>{{ $m }}</span><b>{{ $n }}</b></div>@empty<span class="text-muted">No errors found.</span>@endforelse</div></div></div>
<div class="col-lg-8"><table class="table"><tr><th>Record</th><th>Reference</th><th>Field</th><th>Value</th><th>Problem</th></tr>
@forelse($errors->take(100) as $e)<tr><td>#{{ $e['id'] }}</td><td>{{ $e['reference'] }}</td><td><code>{{ $e['field'] }}</code></td><td>{{ $e['value'] === '' ? '(empty)' : $e['value'] }}</td><td>{{ $e['message'] }}</td></tr>
@empty<tr><td colspan="5" class="text-muted">All records pass validation.</td></tr>@endforelse</table></div></div>@endsection
