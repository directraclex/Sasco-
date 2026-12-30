<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title','Dashboard') — Sasco</title><link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
<link rel="stylesheet" href="{{ asset('css/app.css') }}"></head>
<body><div class="dash">
<aside class="side">
  <a class="logo" href="{{ route('home') }}"><span class="logo-mark">S</span> sasco</a>
  <div class="small" style="padding:0 .9rem">{{ auth()->user()->name }}<br>
    <span class="badge">{{ ucfirst(auth()->user()->role) }}</span>
    @if(auth()->user()->isVerified())<span class="badge">✓ Verified</span>@else<span class="badge amber">Unverified</span>@endif
  </div>
  @if(auth()->user()->isAdmin())
    <div class="group">Admin</div>
    <a href="{{ route('admin.dashboard') }}">Overview</a>
    <a href="{{ route('admin.users') }}">Users</a>
    <a href="{{ route('admin.drivers') }}">Drivers</a>
    <a href="{{ route('admin.verifications') }}">Verifications</a>
    <a href="{{ route('admin.corridors') }}">Corridors</a>
    <a href="{{ route('admin.trips') }}">Trips</a>
    <a href="{{ route('admin.bookings') }}">Bookings</a>
    <a href="{{ route('admin.payments') }}">Payments</a>
    <a href="{{ route('admin.leads') }}">Leads & waitlist</a>
    <a href="{{ route('admin.support') }}">Support</a>
    <a href="{{ route('admin.settings') }}">Pricing settings</a>
  @elseif(auth()->user()->isDriver())
    <div class="group">Driver</div>
    <a href="{{ route('driver.dashboard') }}">Overview</a>
    <a href="{{ route('driver.trips.create') }}">Publish a trip</a>
    <a href="{{ route('driver.trips') }}">My trips</a>
    <a href="{{ route('driver.bookings') }}">Passengers</a>
    <a href="{{ route('driver.earnings') }}">Earnings</a>
    <a href="{{ route('driver.plan') }}">My plan (8% / ₦9,900)</a>
    <a href="{{ route('driver.vehicle') }}">Vehicle</a>
  @else
    <div class="group">Rider</div>
    <a href="{{ route('rider.dashboard') }}">Overview</a>
    <a href="{{ route('rider.trips') }}">Find a shared ride</a>
    <a href="{{ route('rider.request') }}">Request a ride</a>
    <a href="{{ route('rider.bookings') }}">My bookings</a>
    <a href="{{ route('rider.payments') }}">Payments</a>
  @endif
  <div class="group">Account</div>
  <a href="{{ route('account.profile') }}">Profile</a>
  <a href="{{ route('account.verification') }}">Identity verification</a>
  <a href="{{ route('account.support') }}">Support</a>
  <form method="POST" action="{{ route('logout') }}" style="padding:.9rem">@csrf<button class="btn lime small" style="width:100%;justify-content:center">Log out</button></form>
</aside>
<main class="main">
  @if(session('success'))<div class="alert success">{{ session('success') }}</div>@endif
  @if(session('error'))<div class="alert error">{{ session('error') }}</div>@endif
  @if($errors->any())<div class="alert error"><ul style="margin:0;padding-left:1.2rem">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
  @yield('content')
</main></div>
<script src="{{ asset('js/app.js') }}"></script>
</body></html>
