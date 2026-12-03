@extends('layout')@section('content')<h4>Reports</h4>
<form method="GET" action="/reports/download" class="row g-2 mb-4"><div class="col-auto"><select name="period" class="form-select"><option value="daily">Daily</option><option value="weekly">Weekly</option><option value="monthly">Monthly</option></select></div>
<div class="col-auto"><select name="format" class="form-select"><option value="csv">CSV</option><option value="pdf">PDF</option></select></div><div class="col-auto"><button class="btn btn-dark">Generate and download</button></div></form>
<p class="text-muted">Each report covers logins, security events, activity, cross-checking and consistency results (including duplicates) and validation errors. A copy is saved below.</p>
<table class="table"><tr><th>Generated</th><th>Period</th><th>Format</th><th></th></tr>
@forelse($history as $h)<tr><td>{{ $h->created_at }}</td><td>{{ ucfirst($h->period) }}</td><td>{{ strtoupper($h->format) }}</td><td class="text-end"><a class="btn btn-xs btn-outline-dark" href="/reports/{{ $h->id }}">Download again</a></td></tr>
@empty<tr><td colspan="4" class="text-muted">No reports generated yet.</td></tr>@endforelse</table>@endsection
