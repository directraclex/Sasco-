@extends('layouts.app')
@section('title','Join Sasco')
@section('content')
<section><div class="wrap"><div class="card form-card">
<p class="eyebrow">Join the pilot</p><h2>Create your account</h2>
<form method="POST" action="{{ route('register') }}">@csrf
<label>I am joining as</label>
<select name="role"><option value="rider" @selected(old('role')=='rider')>Rider — save up to 40%</option><option value="driver" @selected(old('role')=='driver')>Driver — keep 92%</option></select>
<label>Full name</label><input name="name" required value="{{ old('name') }}">
<label>Email</label><input type="email" name="email" required value="{{ old('email') }}">
<label>Phone (WhatsApp)</label><input name="phone" required value="{{ old('phone') }}" placeholder="0803 000 0000">
<label>City</label><input name="city" value="{{ old('city','Abuja') }}">
<label>Password</label><input type="password" name="password" required>
<label>Confirm password</label><input type="password" name="password_confirmation" required>
<button class="btn lime mt" style="width:100%;justify-content:center">Create account</button></form>
<p class="small muted mt">Next step after signup: identity verification. It keeps every Sasco car safe.</p>
</div></div></section>
@endsection
