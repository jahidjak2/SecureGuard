@extends('layout')@section('content')
<h4>Account security</h4>
<div class="card" style="max-width:560px"><div class="card-header d-flex justify-content-between">Two-factor authentication
 <span class="badge text-bg-{{ auth()->user()->two_factor_enabled ? 'success' : 'secondary' }}">{{ auth()->user()->two_factor_enabled ? 'On' : 'Off' }}</span></div><div class="card-body">
@if(auth()->user()->two_factor_enabled)
 <p>A code from your authenticator app is required each time you sign in.</p>
 <form method="POST" action="/account/2fa/disable">@csrf<label class="form-label">Confirm your password to turn it off</label>
 <input class="form-control mb-3" type="password" name="password" required><button class="btn btn-outline-dark">Turn off</button></form>
@elseif($pending)
 <p>Scan this with Google Authenticator, Authy or 1Password, then enter the 6-digit code.</p>
 <div id="qr" class="mb-3"></div><p class="mb-3">Can’t scan? Enter this key: <code>{{ $pending }}</code></p>
 <form method="POST" action="/account/2fa/enable">@csrf<input class="form-control mb-3 mono" name="code" inputmode="numeric" maxlength="6" placeholder="123456" required>
 <button class="btn btn-dark">Confirm and turn on</button></form>
 <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
 <script>new QRCode(document.getElementById('qr'),{text:@json($uri),width:176,height:176});</script>
@else
 <p>Add a second step to sign-in so a stolen password alone is not enough.</p>
 <form method="POST" action="/account/2fa/start">@csrf<button class="btn btn-dark">Set up two-factor</button></form>
@endif
</div></div>
@endsection
