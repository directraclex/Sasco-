@extends('layouts.app')
@section('title','Sasco — Verified shared rides in Abuja. Save up to 40%.')
@section('content')
<section class="hero" style="padding-top:5rem">
 <div class="wrap hero-grid">
  <div>
   <span class="pill">● Abuja pilot · Kubwa → Berger/Wuse first</span>
   <h1>Same route.<br>Verified people.<br><span style="color:var(--lime)">Up to 40% cheaper.</span></h1>
   <p class="lead">Sasco matches verified riders going the same way into one car, and pays drivers fairly — just <b style="color:#fff">8% commission</b>, or a flat <b style="color:#fff">₦9,900/week</b> once demand is proven. No 20% cuts. No strangers you can't trust.</p>
   <div class="flex mt">
     <a class="btn lime" href="{{ route('register') }}">Ride with Sasco →</a>
     <a class="btn white" href="{{ route('drivers') }}">Drive & keep 92%</a>
   </div>
   <div class="hero-stats">
     <div><b>8%</b><span>driver commission</span></div>
     <div><b>₦9,900</b><span>weekly flat option</span></div>
     <div><b>−40%</b><span>shared ride savings</span></div>
     <div><b>100%</b><span>identity-verified</span></div>
   </div>
  </div>
  <div class="phone">
    <div class="flex between"><b>Tomorrow · 6:45 AM</b><span class="badge">3 seats</span></div>
    @forelse($trips as $trip)
    <div class="route">
      <div class="route-line"><span><span class="dot"></span> {{ $trip->corridor->origin }}</span><b>₦{{ number_format($trip->price_per_seat) }}</b></div>
      <div class="route-line muted small"><span><span class="dot amber"></span> {{ $trip->corridor->destination }}</span>
      <span><s>₦{{ number_format($trip->solo_fare) }}</s> solo</span></div>
      <div class="small muted">{{ $trip->departure_at->format('D d M · g:i A') }} · {{ $trip->driver->name }} ✓ verified · {{ $trip->seatsLeft() }} seats left</div>
    </div>
    @empty
    <div class="route"><b>Kubwa → Berger</b><p class="muted small">Pilot trips open soon. Join the waitlist below.</p></div>
    @endforelse
    <a class="btn lime" style="width:100%;justify-content:center" href="{{ route('register') }}">Book a verified seat</a>
  </div>
 </div>
</section>

<section><div class="wrap">
  <p class="eyebrow">Why Sasco wins</p><h2>Built on the two pains<br>everyone already feels.</h2>
  <div class="grid g3 mt">
    <div class="card"><div class="icon">💸</div><h3>Drivers are overcharged</h3><p class="muted">Incumbents take 15–20% of every fare. Sasco takes 8% — and high earners can switch to ₦9,900/week flat, keeping 100% of fares after that.</p></div>
    <div class="card"><div class="icon">🚌</div><h3>Riders overpay alone</h3><p class="muted">Thousands commute the same Abuja corridors daily in half-empty cars. Sharing a verified same-route ride cuts the fare by up to 40%.</p></div>
    <div class="card"><div class="icon">🛡️</div><h3>Nobody trusts strangers</h3><p class="muted">Every rider and driver is identity-verified before their first trip. You see who you're riding with — name, photo status, rating.</p></div>
  </div>
</div></section>

<section style="background:#eef3e6"><div class="wrap">
  <p class="eyebrow">Pilot corridors</p><h2>One dense route first.<br>Then the city.</h2>
  <div class="grid g3 mt">
  @foreach($corridors as $c)
    <div class="card"><span class="badge">{{ $c->city }}</span>
      <h3 class="mt">{{ $c->origin }} → {{ $c->destination }}</h3>
      <p class="muted small">{{ $c->distance_km }} km · {{ $c->peak_window }}</p>
      <p><span class="strike">₦{{ number_format($c->solo_fare) }}</span> <b style="font-size:1.4rem">₦{{ number_format($pricing->seatPrice($c)) }}</b> <span class="badge">save 40%</span></p>
    </div>
  @endforeach
  </div>
  <p class="mt"><a class="btn" href="{{ route('corridors') }}">See all routes →</a></p>
</div></section>

<section><div class="wrap grid g2">
  <div><p class="eyebrow">For drivers</p><h2>Keep ₦12,000 more<br>every ₦100,000 you earn.</h2>
  <p class="lead">At 20% commission you keep ₦80,000. On Sasco's 8% you keep ₦92,000. Earn over ₦123,750/week? Switch to ₦9,900 flat and keep even more.</p>
  <a class="btn" href="{{ route('pricing') }}">Try the earnings calculator</a></div>
  <div class="card"><h3>Weekly take-home on ₦200,000 gross</h3>
    <table><tr><th>Platform</th><th>You keep</th></tr>
    <tr><td>20% commission rival</td><td>₦160,000</td></tr>
    <tr><td><b>Sasco 8%</b></td><td><b>₦184,000</b></td></tr>
    <tr><td><b>Sasco ₦9,900/week</b></td><td><b style="color:var(--pine2)">₦190,100</b></td></tr></table>
    <p class="small muted">Illustrative. Your plan, your choice — switch anytime.</p></div>
</div></section>

<section style="background:var(--pine);color:#fff"><div class="wrap" style="text-align:center">
  <h2>Be in the first car.</h2>
  <p class="lead" style="color:#cfe3d8;margin:0 auto">Join the Abuja pilot waitlist as a rider or driver. Verified early members get launch pricing locked in.</p>
  <form method="POST" action="{{ route('waitlist') }}" class="flex mt" style="justify-content:center">@csrf
    <input type="email" name="email" placeholder="Your email" required style="max-width:340px">
    <select name="type" style="max-width:200px"><option value="rider_interest">I'm a rider</option><option value="driver_interest">I'm a driver</option></select>
    <button class="btn lime">Join waitlist</button></form>
</div></section>
@endsection
