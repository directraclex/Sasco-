@extends('layouts.app')
@section('title','Contact — Sasco')
@section('content')

<section><div class="wrap"><div class="card form-card"><p class="eyebrow">Contact</p><h2>Talk to Sasco</h2>
<form method="POST" action="{{ route('contact.store') }}">@csrf
<input type="hidden" name="type" value="contact">
<label>Name</label><input name="name" value="{{ old('name') }}">
<label>Email</label><input type="email" name="email" required value="{{ old('email') }}">
<label>Phone</label><input name="phone" value="{{ old('phone') }}">
<label>City</label><input name="city" value="Abuja">
<label>Message</label><textarea name="message" rows="5" required>{{ old('message') }}</textarea>
<button class="btn lime mt" style="width:100%;justify-content:center">Send message</button></form>
<p class="small muted mt">Drivers: mention your corridor and vehicle. Partners: tell us about your estate, office or campus route.</p>
</div></div></section>

@endsection
