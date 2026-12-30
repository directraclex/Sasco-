<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title','Sasco — Verified shared commuting for Abuja')</title>
<meta name="description" content="@yield('description','Sasco: verified shared rides in Abuja. Riders save up to 40%. Drivers keep more with 8% commission or ₦9,900/week flat.')">
<link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<header class="site"><div class="wrap nav">
  <a class="logo" href="{{ route('home') }}"><span class="logo-mark">S</span> sasco</a>
  <nav class="nav-links" id="navLinks">
    <a href="{{ route('how') }}">How it works</a>
    <a href="{{ route('riders') }}">For riders</a>
    <a href="{{ route('drivers') }}">For drivers</a>
    <a href="{{ route('pricing') }}">Pricing</a>
    <a href="{{ route('safety') }}">Safety</a>
    <a href="{{ route('corridors') }}">Routes</a>
  </nav>
  <div class="nav-cta">
    @auth
      <a class="btn ghost small" href="{{ route('dashboard') }}">Dashboard</a>
      <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn small">Log out</button></form>
    @else
      <a class="btn ghost small" href="{{ route('login') }}">Log in</a>
      <a class="btn lime small" href="{{ route('register') }}">Get started</a>
    @endauth
    <button class="menu-btn" aria-label="Menu">☰</button>
  </div>
</div></header>

@if(session('success'))<div class="wrap"><div class="alert success">{{ session('success') }}</div></div>@endif
@if(session('error'))<div class="wrap"><div class="alert error">{{ session('error') }}</div></div>@endif
@if($errors->any())<div class="wrap"><div class="alert error"><ul style="margin:0;padding-left:1.2rem">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div></div>@endif

@yield('content')

<footer class="site"><div class="wrap">
  <div class="foot-grid">
    <div><a class="logo" href="{{ route('home') }}"><span class="logo-mark">S</span> sasco</a>
      <p>Verified shared commuting, built for Abuja first. Fair for drivers, cheaper for riders, safer for everyone.</p></div>
    <div><h3 style="color:#fff">Product</h3><p><a href="{{ route('how') }}">How it works</a><br><a href="{{ route('pricing') }}">Pricing</a><br><a href="{{ route('corridors') }}">Routes</a><br><a href="{{ route('safety') }}">Safety</a></p></div>
    <div><h3 style="color:#fff">Company</h3><p><a href="{{ route('about') }}">About</a><br><a href="{{ route('faq') }}">FAQ</a><br><a href="{{ route('contact') }}">Contact</a></p></div>
    <div><h3 style="color:#fff">Join the pilot</h3><p>Kubwa → Berger/Wuse corridor, launching first.</p>
      <form method="POST" action="{{ route('waitlist') }}">@csrf
        <input type="email" name="email" placeholder="Your email" required style="margin-bottom:.6rem">
        <button class="btn lime small" style="width:100%;justify-content:center">Join waitlist</button></form></div>
  </div>
  <p class="small" style="margin-top:2.5rem;color:#8fb3a2">© {{ date('Y') }} Sasco. Built in Nigeria. Demo payments are simulated until a payment provider is connected.</p>
</div></footer>
<script src="{{ asset('js/app.js') }}"></script>
</body></html>
