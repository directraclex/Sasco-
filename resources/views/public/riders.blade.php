@extends('layouts.app')
@section('title','For riders — Sasco')
@section('content')

<section><div class="wrap"><p class="eyebrow">For riders</p><h1>Your daily commute,<br>up to 40% cheaper.</h1>
<p class="lead">You already travel the same route at the same time as thousands of verified Abuja commuters. Sasco puts you in one car and splits the cost fairly.</p>
<div class="grid g3 mt">
<div class="card"><div class="icon">💰</div><h3>Save every day</h3><p class="muted">₦4,500 solo becomes ₦2,700 shared. That's roughly ₦36,000 saved over 20 commute days.</p></div>
<div class="card"><div class="icon">🛡️</div><h3>Know your co-riders</h3><p class="muted">Everyone is identity-verified. See names and ratings before you book.</p></div>
<div class="card"><div class="icon">⏰</div><h3>Scheduled, not random</h3><p class="muted">Corridor trips run at peak commute windows, so pickup is predictable.</p></div>
</div>
<div class="calc mt"><h3 style="color:#fff">Fare calculator</h3>
<label>Your route</label><select id="fare-corridor">@foreach($corridors as $c)<option data-fare="{{ $c->solo_fare }}">{{ $c->origin }} → {{ $c->destination }}</option>@endforeach</select>
<label>People sharing</label><select id="fare-riders"><option value="1">Just me</option><option value="2">2 riders (−25%)</option><option value="3" selected>3+ riders (−40%)</option></select>
<p>Solo: <s id="fare-solo"></s> &nbsp; Shared: <span class="out" id="fare-shared"></span></p><p id="fare-save" style="color:var(--lime);font-weight:700"></p></div>
<p class="mt"><a class="btn lime" href="{{ route('register') }}">Create rider account</a></p>
</div></section>

@endsection
