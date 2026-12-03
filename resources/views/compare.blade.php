@extends('layout')@section('content')<h4>CSV / Excel comparison</h4>
<div class="card mb-4" style="max-width:820px"><div class="card-body">
<form method="POST" action="/compare" enctype="multipart/form-data" class="row g-3">@csrf
 <div class="col-12"><label class="form-label">File (.csv or .xlsx, up to 5 MB; the first sheet is read)</label><input class="form-control" type="file" name="file" accept=".csv,.txt,.xlsx" required></div>
 <div class="col-md-6"><label class="form-label">Key column name in the file</label><input class="form-control" name="fkey" value="{{ old('fkey','reference') }}" required></div>
 <div class="col-md-6"><label class="form-label">Value column name in the file</label><input class="form-control" name="fval" value="{{ old('fval','amount') }}" required></div>
 <div class="col-md-4"><label class="form-label">Compare with table</label><select class="form-select" name="table" id="table">@foreach(array_keys($map) as $t)<option @selected(old('table')==$t)>{{ $t }}</option>@endforeach</select></div>
 <div class="col-md-4"><label class="form-label">Key column</label><select class="form-select" name="tkey" id="tkey"></select></div>
 <div class="col-md-4"><label class="form-label">Value column</label><select class="form-select" name="tval" id="tval"></select></div>
 <div class="col-12"><button class="btn btn-dark">Compare</button></div></form></div></div>
@if($result)
<div class="facts mb-3"><div><b>{{ count($result['new']) }}</b><span>New in file</span></div><div><b>{{ count($result['missing']) }}</b><span>Missing from file</span></div>
<div><b>{{ count($result['different']) }}</b><span>Different values</span></div><div><b>{{ count($result['duplicates']) }}</b><span>Duplicate keys in file</span></div></div>
@foreach([['new','New in file (not in database)',['Key','File value']],['missing','Missing from file',['Key','Database value']],['different','Different values',['Key','Database','File']]] as $set)
@if(count($result[$set[0]]))<div class="card mb-3"><div class="card-header">{{ $set[1] }}</div><table class="table mb-0"><tr>@foreach($set[2] as $c)<th>{{ $c }}</th>@endforeach</tr>
@foreach(array_slice($result[$set[0]],0,100) as $row)<tr>@foreach($row as $v)<td>{{ $v }}</td>@endforeach</tr>@endforeach</table></div>@endif
@endforeach
@if(count($result['duplicates']))<div class="card mb-3"><div class="card-header">Duplicate keys in file</div><ul class="list-group list-group-flush">@foreach($result['duplicates'] as $k=>$n)<li class="list-group-item">{{ $k }} appears {{ $n }} times</li>@endforeach</ul></div>@endif
@endif
<h6 class="mt-4">Recent comparisons</h6>
<table class="table"><tr><th>When</th><th>File</th><th>Compared with</th><th>Rows</th><th>New</th><th>Missing</th><th>Different</th><th>Duplicates</th></tr>
@forelse($history as $h)<tr><td>{{ $h->created_at }}</td><td>{{ $h->filename }}</td><td><code>{{ $h->target_table }}.{{ $h->key_column }}</code></td><td>{{ $h->rows_in_file }}</td><td>{{ $h->new_count }}</td><td>{{ $h->missing_count }}</td><td>{{ $h->different_count }}</td><td>{{ $h->duplicate_count }}</td></tr>
@empty<tr><td colspan="8" class="text-muted">No comparisons yet.</td></tr>@endforelse</table>
<script>
const map=@json($map);const t=document.getElementById('table');
function fill(){const c=(map[t.value]||[]).map(x=>'<option>'+x+'</option>').join('');document.getElementById('tkey').innerHTML=c;document.getElementById('tval').innerHTML=c;}
t.onchange=fill;fill();
</script>@endsection
