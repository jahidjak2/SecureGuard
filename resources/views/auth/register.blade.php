@extends('layout')@section('content')
<div class="auth">
 <div class="auth-side"><div><div class="brand p-0"><i class="bi bi-shield-lock-fill"></i> SecureGuard</div>
  <h1 class="mt-5">Create an account with a strong password.</h1></div>
  <ul><li><i class="bi bi-check-lg"></i>At least 8 characters</li><li><i class="bi bi-check-lg"></i>Upper and lower case, a number and a symbol</li>
  <li><i class="bi bi-check-lg"></i>Not found in known data breaches</li></ul></div>
 <div class="auth-form"><div class="box">
  <h2>Create account</h2><p class="text-muted mb-4">New accounts start with the User role.</p>
  @include('partials.flash')
  <form method="POST" action="/register">@csrf
   <label class="form-label" for="name">Name</label><input class="form-control mb-3" id="name" name="name" value="{{ old('name') }}" required>
   <label class="form-label" for="email">Email</label><input class="form-control mb-3" id="email" type="email" name="email" value="{{ old('email') }}" required>
   <label class="form-label" for="pw">Password</label><input class="form-control" id="pw" type="password" name="password" autocomplete="new-password" required>
   <div class="progress my-2" style="height:6px"><div id="bar" class="progress-bar" style="width:0"></div></div>
   <div id="hint" class="form-text mb-3">Start typing to check strength.</div>
   <label class="form-label" for="pc">Confirm password</label><input class="form-control mb-4" id="pc" type="password" name="password_confirmation" required>
   <button class="btn btn-dark w-100">Create account</button></form>
  <p class="mt-4 mb-0 text-muted">Already registered? <a href="/login">Sign in</a></p>
 </div></div></div>
<script>
const pw=document.getElementById('pw'),bar=document.getElementById('bar'),hint=document.getElementById('hint');
pw.addEventListener('input',()=>{const p=pw.value,m=[];
 if(p.length<8)m.push('8+ characters');if(!/[A-Z]/.test(p))m.push('an uppercase letter');if(!/[a-z]/.test(p))m.push('a lowercase letter');
 if(!/\d/.test(p))m.push('a number');if(!/[^A-Za-z0-9]/.test(p))m.push('a symbol');
 const lvl=(p.length<8||m.length>=3)?'Weak':(m.length?'Medium':'Strong');
 bar.style.width=(100-m.length*20)+'%';bar.className='progress-bar '+(lvl=='Weak'?'bg-danger':lvl=='Medium'?'bg-warning':'bg-success');
 hint.textContent=lvl+(m.length?'. Add '+m.join(', ')+'.':'.');});
</script>
@endsection
