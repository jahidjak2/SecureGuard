@extends('layout')@section('content')
<div class="d-flex justify-content-between align-items-start mb-3 flex-wrap gap-2"><h4 class="mb-0">Data checks</h4>
 <div class="inline-form"><a class="btn btn-outline-dark btn-sm" href="/integrity/export"><i class="bi bi-download me-1"></i>Inconsistency report (CSV)</a>
 <form method="POST" action="/integrity/run">@csrf<button class="btn btn-dark btn-sm">Run checks and raise alerts</button></form></div></div>
<p class="text-muted">Cross-checking and consistency results from your <a href="/rules">check rules</a> and from foreign keys declared in the database. Viewing this page does not create alerts.</p>
@foreach($sections as $s)
<div class="card mb-3"><div class="card-header d-flex justify-content-between">{{ $s[0] }}<span class="badge text-bg-{{ count($s[2])?$s[1]:'success' }}">{{ count($s[2]) }}</span></div>
@if(count($s[2]))<div class="table-responsive"><table class="table mb-0"><tr>@foreach(array_keys((array)$s[2]->first()) as $c)<th>{{ $c }}</th>@endforeach</tr>
@foreach($s[2]->take(20) as $r)<tr>@foreach((array)$r as $v)<td>{{ $v }}</td>@endforeach</tr>@endforeach</table></div>
@if(count($s[2])>20)<div class="card-body small text-muted">Showing 20 of {{ count($s[2]) }}. The CSV report has all rows.</div>@endif @endif</div>
@endforeach @endsection
