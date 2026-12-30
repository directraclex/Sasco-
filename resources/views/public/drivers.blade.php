@extends('layouts.app')
@section('title','For drivers — Sasco')
@section('content')

<section><div class="wrap"><p class="eyebrow">For drivers</p><h1>Drive the route<br>you already drive.<br><span style="color:var(--pine2)">Keep 92%.</span></h1>
<p class="lead">Sasco fills your empty seats with verified riders on your corridor — at 8% commission, not 15–20%. Proven earners switch to a ₦9,900 weekly flat fee and keep 100% of fares after it.</p>
<div class="grid g3 mt">
<div class="card"><div class="icon">📈</div><h3>More per trip</h3><p class="muted">Three shared seats can out-earn one solo fare, and you keep 92% of all of it.</p></div>
<div class="card"><div class="icon">🧾</div><h3>Transparent ledger</h3><p class="muted">Every booking shows gross, commission and your net. No mystery deductions.</p></div>
<div class="card"><div class="icon">🛡️</div><h3>Verified passengers</h3><p class="muted">Every rider is identity-checked before booking. Safer cars, fewer no-shows.</p></div>
</div>
<div class="card mt"><h3>Requirements</h3><ul><li>Valid driver's licence and vehicle papers</li><li>Identity verification (NIN reference + selfie)</li><li>Clean, roadworthy vehicle with working seatbelts</li><li>Admin approval before your first trip</li></ul>
<a class="btn lime" href="{{ route('register') }}">Apply to drive</a></div>
</div></section>

@endsection
