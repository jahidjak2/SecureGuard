@extends('layout')@section('content')<h4>Security Configuration Audit</h4>
<table class="table bg-white"><tr><th>Check</th><th>Status</th><th>Detail</th></tr>
@foreach($checks as $c)<tr><td>{{ $c[0] }}</td><td><span class="badge text-bg-{{ $c[1]=='Pass'?'success':($c[1]=='Warning'?'warning':'danger') }}">{{ $c[1] }}</span></td><td class="small text-muted">{{ $c[2] }}</td></tr>@endforeach</table>@endsection
