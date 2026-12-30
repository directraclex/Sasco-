@extends('layouts.app')
@section('title','Pricing — Sasco')
@section('content')

<section><div class="wrap"><p class="eyebrow">Pricing</p><h1>Fair for drivers.<br>Cheaper for riders.</h1>
<div class="grid g3 mt">
<div class="card"><span class="badge">Riders</span><p class="price">−40%</p><p class="muted">Shared same-route fare vs solo. Two riders save 25%, three or more save up to 40%.</p></div>
<div class="card" style="border:2px solid var(--lime2)"><span class="badge">Drivers · default</span><p class="price">8%</p><p class="muted">Commission per booking. No weekly fee, no lock-in. You keep 92% of every fare.</p></div>
<div class="card"><span class="badge amber">Drivers · high earners</span><p class="price">₦9,900<span class="small muted">/week</span></p><p class="muted">Flat fee, 0% commission. Beats 8% once you gross over ₦{{ number_format($pricing->weeklyBreakEven()) }}/week.</p></div>
</div>
<div class="calc mt"><h3 style="color:#fff">Driver earnings calculator</h3>
<label>Your weekly gross fares: <b id="calc-gross-out"></b></label>
<input type="range" id="calc-gross" min="30000" max="400000" step="5000" value="200000">
<div class="grid g3 mt">
<div><span class="small">Sasco 8% — you keep</span><div class="out" id="calc-sasco"></div></div>
<div><span class="small">Sasco ₦9,900/week — you keep</span><div class="out" id="calc-weekly"></div></div>
<div><span class="small">20% rival — you keep</span><div class="out" id="calc-rival" style="color:#ffb224"></div></div>
</div><p id="calc-save" style="color:var(--lime);font-weight:700"></p></div>
<p class="mt"><a class="btn lime" href="{{ route('register') }}">Join Sasco</a></p>
</div></section>

@endsection
