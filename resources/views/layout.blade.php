<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>SecureGuard</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono&family=IBM+Plex+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="{{ asset('css/secureguard.css') }}" rel="stylesheet"></head>
<body>
@auth
@php
 $role = auth()->user()->role; $staff = in_array($role, ['admin','moderator']); $admin = $role === 'admin';
 $unread = $staff ? \App\Models\Alert::where('is_read', false)->count() : 0;
 $nav = [
  'Overview' => [['/dashboard','Dashboard','bi-speedometer2',true]],
  'Monitor' => [['/alerts','Alerts','bi-bell',$staff],['/logins','Login activity','bi-person-lock',$staff],['/audit','Audit log','bi-journal-text',$staff],['/ips','IP rules','bi-hdd-network',$admin]],
  'Integrity' => [['/files','File integrity','bi-file-earmark-lock',$admin],['/integrity','Data checks','bi-check2-square',$admin],['/validation','Validation errors','bi-exclamation-diamond',$staff],['/rules','Check rules','bi-diagram-3',$admin],['/compare','CSV / Excel compare','bi-file-earmark-diff',$admin],['/config-audit','Config audit','bi-shield-check',$admin]],
  'Manage' => [['/users','Users','bi-people',$admin],['/transactions','Transactions','bi-receipt',$staff],['/reports','Reports','bi-file-earmark-bar-graph',$admin],['/settings','Settings','bi-sliders',$admin]],
 ];
@endphp
<div class="topbar"><button type="button" id="menu" aria-label="Open menu"><i class="bi bi-list"></i></button><b>SecureGuard</b></div>
<div class="shell">
 <aside class="side" id="side">
  <a class="brand" href="/dashboard"><i class="bi bi-shield-lock-fill"></i> SecureGuard</a>
  @foreach($nav as $group => $items)
   @if(collect($items)->contains(fn($i)=>$i[3]))<div class="grp">{{ $group }}</div>@endif
   @foreach($items as [$url,$label,$icon,$show])@if($show)
    <a class="nav-i {{ request()->is(ltrim($url,'/')) ? 'on' : '' }}" href="{{ $url }}"><i class="bi {{ $icon }}"></i>{{ $label }}
    @if($url==='/alerts' && $unread)<span class="count">{{ $unread }}</span>@endif</a>
   @endif @endforeach
  @endforeach
  <div class="me">
   <div class="who">{{ auth()->user()->name }}</div><div class="role">{{ ucfirst($role) }}</div>
   <a class="nav-i {{ request()->is('account/password') ? 'on' : '' }}" style="margin:.6rem -.5rem 0" href="/account/password"><i class="bi bi-key"></i>Change password</a>
   <a class="nav-i {{ request()->is('account/security') ? 'on' : '' }}" style="margin:0 -.5rem" href="/account/security"><i class="bi bi-phone"></i>Two-factor</a>
   <form method="POST" action="/logout">@csrf<button><i class="bi bi-box-arrow-left me-1"></i>Sign out</button></form>
  </div>
 </aside>
 <main class="main">@include('partials.flash')@yield('content')</main>
</div>
<script>document.getElementById('menu').onclick=()=>document.getElementById('side').classList.toggle('open');</script>
@else
<main>@yield('content')</main>
@endauth
</body></html>
