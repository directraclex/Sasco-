@extends('layouts.dashboard')
@section('title','Profile')
@section('content')
<h1>Profile</h1><p class="muted">{{ ucfirst($user->role) }} · {{ $user->email }} · {{ ucfirst($user->verification_status) }}</p>
<div class="card" style="max-width:560px"><form method="POST" action="{{ route('account.profile') }}">@csrf
<label>Full name</label><input name="name" value="{{ $user->name }}" required>
<label>Phone</label><input name="phone" value="{{ $user->phone }}">
<label>City</label><input name="city" value="{{ $user->city }}">
<label>New password (leave blank to keep)</label><input type="password" name="password">
<label>Confirm new password</label><input type="password" name="password_confirmation">
<button class="btn lime mt">Save profile</button></form></div>
@endsection
