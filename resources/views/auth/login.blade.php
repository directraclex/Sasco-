@extends('layouts.app')
@section('title','Log in — Sasco')
@section('content')
<section><div class="wrap"><div class="card form-card">
<p class="eyebrow">Welcome back</p><h2>Log in to Sasco</h2>
<form method="POST" action="{{ route('login') }}">@csrf
<label>Email</label><input type="email" name="email" required value="{{ old('email') }}" autofocus>
<label>Password</label><input type="password" name="password" required>
<label style="font-weight:500"><input type="checkbox" name="remember" style="width:auto"> Remember me</label>
<button class="btn lime mt" style="width:100%;justify-content:center">Log in</button></form>
<p class="small muted mt">New to Sasco? <a href="{{ route('register') }}" style="font-weight:800;color:var(--pine2)">Create an account</a></p>
<div class="card" style="background:#eef3e6"><b>Demo accounts</b> (password: <code>password</code>)<br>
<span class="small">Admin: admin@sasco.ng · Driver: driver@sasco.ng · Rider: rider@sasco.ng</span></div>
</div></div></section>
@endsection
