@extends('layout')@section('content')<h4>Check rules</h4>
<p class="text-muted">Each rule is one cross-check between tables. Add rules for any table and column pair without changing code.</p>
<table class="table mb-4"><tr><th>Name</th><th>Type</th><th>Compares</th><th>Severity</th><th></th></tr>
@foreach($rules as $r)<tr class="{{ $r->is_active ? '' : 'text-muted' }}"><td>{{ $r->name }}</td><td><span class="badge text-bg-secondary">{{ $r->type }}</span></td>
<td><code>{{ $r->table_a }}.{{ $r->column_a }}</code>@if($r->table_b) → <code>{{ $r->table_b }}.{{ $r->column_b }}</code>@endif @if($r->type==='mismatch')<div class="small">values: <code>{{ $r->value_a }}</code> vs <code>{{ $r->value_b }}</code></div>@endif</td>
<td><span class="badge text-bg-{{ $r->severity }}">{{ $r->severity }}</span></td>
<td><div class="inline-form justify-content-end"><form method="POST" action="/rules/{{ $r->id }}/toggle">@csrf<button class="btn btn-xs btn-outline-dark">{{ $r->is_active?'Pause':'Resume' }}</button></form>
<form method="POST" action="/rules/{{ $r->id }}">@csrf @method('DELETE')<button class="btn btn-xs btn-outline-danger">Remove</button></form></div></td></tr>@endforeach</table>
<div class="card" style="max-width:760px"><div class="card-header">Add a rule</div><div class="card-body">
<form method="POST" action="/rules" class="row g-3">@csrf
 <div class="col-md-8"><label class="form-label">Name</label><input class="form-control" name="name" required value="{{ old('name') }}"></div>
 <div class="col-md-4"><label class="form-label">Severity</label><select class="form-select" name="severity"><option>warning</option><option>danger</option></select></div>
 <div class="col-md-12"><label class="form-label">Type</label><select class="form-select" name="type" id="type">
  <option value="orphan">Orphan: every value in A must exist in B</option><option value="missing">Missing: every value in A must have a match in B</option>
  <option value="mismatch">Mismatch: matched rows must have equal values</option><option value="duplicate">Duplicate: values in A must be unique</option></select></div>
 <div class="col-md-6"><label class="form-label">Table A</label><select class="form-select" name="table_a" id="table_a">@foreach(array_keys($map) as $t)<option>{{ $t }}</option>@endforeach</select></div>
 <div class="col-md-6"><label class="form-label">Column in A</label><select class="form-select" name="column_a" id="column_a"></select></div>
 <div class="col-md-6 b"><label class="form-label">Table B</label><select class="form-select" name="table_b" id="table_b">@foreach(array_keys($map) as $t)<option>{{ $t }}</option>@endforeach</select></div>
 <div class="col-md-6 b"><label class="form-label">Matching column in B</label><select class="form-select" name="column_b" id="column_b"></select></div>
 <div class="col-md-6 v"><label class="form-label">Value column in A</label><select class="form-select" name="value_a" id="value_a"></select></div>
 <div class="col-md-6 v"><label class="form-label">Value column in B</label><select class="form-select" name="value_b" id="value_b"></select></div>
 <div class="col-12"><button class="btn btn-dark">Add rule</button></div></form></div></div>
<script>
const map=@json($map);
function fill(t,ids){const v=document.getElementById(t).value;ids.forEach(i=>{document.getElementById(i).innerHTML=(map[v]||[]).map(x=>'<option>'+x+'</option>').join('');});}
function typeChange(){const t=document.getElementById('type').value;document.querySelectorAll('.b').forEach(e=>e.style.display=t==='duplicate'?'none':'');document.querySelectorAll('.v').forEach(e=>e.style.display=t==='mismatch'?'':'none');}
document.getElementById('table_a').onchange=()=>fill('table_a',['column_a','value_a']);document.getElementById('table_b').onchange=()=>fill('table_b',['column_b','value_b']);
document.getElementById('type').onchange=typeChange;fill('table_a',['column_a','value_a']);fill('table_b',['column_b','value_b']);typeChange();
</script>@endsection
