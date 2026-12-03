@extends('layout')@section('content')<div class="d-flex justify-content-between"><h4>File Integrity</h4>
<form method="POST" action="/files/scan">@csrf<button class="btn btn-dark">Scan now</button></form></div>
<form method="POST" action="/files" class="row g-2 my-2">@csrf<div class="col-auto"><input class="form-control" name="path" placeholder="relative path e.g. app/Models/User.php" size="40"></div><div class="col-auto"><button class="btn btn-outline-dark">Add file</button></div></form>
<table class="table table-sm bg-white"><tr><th>Path</th><th>Status</th><th>Hash</th><th>Last checked</th><th></th></tr>
@foreach($files as $f)<tr><td>{{ $f->path }}</td><td><span class="badge text-bg-{{ $f->status=='ok'?'success':($f->status=='new'?'secondary':'danger') }}">{{ $f->status }}</span></td>
<td><code class="small">{{ substr($f->hash,0,16) }}</code></td><td>{{ $f->last_checked_at }}</td>
<td><form method="POST" action="/files/{{ $f->id }}/baseline">@csrf<button class="btn btn-sm btn-outline-secondary">Accept as baseline</button></form></td></tr>@endforeach</table>@endsection
