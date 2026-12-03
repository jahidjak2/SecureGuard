<html><body style="font-family:sans-serif;font-size:12px"><h2>SecureGuard report</h2><p>Generated {{ $rep->created_at }}</p>
<table border="1" cellpadding="5" cellspacing="0" width="100%"><tr style="background:#eee"><th align="left">Section</th><th align="left">Metric</th><th align="left">Value</th></tr>
@foreach($rows as $r)<tr><td>{{ $r[0] }}</td><td>{{ $r[1] }}</td><td>{{ $r[2] }}</td></tr>@endforeach</table></body></html>
