@extends('layouts.app')
@section('title','How it works — Sasco')
@section('content')

<section><div class="wrap"><p class="eyebrow">How it works</p><h1>Verified people,<br>same route, one car.</h1>
<div class="grid g3 mt">
<div class="card"><div class="icon">1️⃣</div><h3>Verify once</h3><p class="muted">Riders and drivers confirm identity before the first trip. No anonymous strangers — ever.</p></div>
<div class="card"><div class="icon">2️⃣</div><h3>Pick your corridor</h3><p class="muted">Drivers publish scheduled trips on dense Abuja corridors like Kubwa → Berger. Riders book a seat, not a whole car.</p></div>
<div class="card"><div class="icon">3️⃣</div><h3>Share & save</h3><p class="muted">Two riders save 25% each. Three or more save up to 40%. Drivers earn from every seat at only 8% commission.</p></div>
</div>
<div class="grid g2 mt">
<div class="card"><h3>For riders</h3><ol><li>Register and verify your identity</li><li>Search trips on your corridor</li><li>Book a seat and pay in-app</li><li>Meet at the pickup point, ride, rate your driver</li></ol><a class="btn" href="{{ route('register') }}">Start riding</a></div>
<div class="card"><h3>For drivers</h3><ol><li>Register, verify, add your vehicle</li><li>Get approved by the Sasco team</li><li>Publish trips on your usual route</li><li>Fill seats, keep 92% — or switch to ₦9,900/week</li></ol><a class="btn lime" href="{{ route('register') }}">Start driving</a></div>
</div></div></section>

@endsection
