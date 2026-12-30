@extends('layouts.dashboard')
@section('title','Find a shared ride')
@section('content')
<h1>Find a shared ride</h1><p class="muted">Verified drivers, same-route seats, up to 40% off solo.</p>
<form method="GET" class="card flex" style="align-items:end">
<div style="flex:2"><label>Corridor</label><select name="corridor_id"><option value="">All corridors</option>
@foreach($corridors as $c)<option value="{{ $c->id }}" @selected(request('corridor_id')==$c->id)>{{ $c->label() }}</option>@endforeach</select></div>
<div style="flex:1"><label>Date</label><input type="date" name="date" value="{{ request('date') }}"></div>
<button class="btn">Search</button></form>
<div class="grid g2 mt">
@forelse($trips as $trip)<div class="card">
<div class="flex between"><b>{{ $trip->corridor->origin }} → {{ $trip->corridor->destination }}</b><span class="badge">{{ $trip->seatsLeft() }} seats left</span></div>
<p class="muted small">{{ $trip->departure_at->format('D d M Y · g:i A') }}<br>
Pickup: {{ $trip->pickup_point }} · Drop-off: {{ $trip->dropoff_point }}<br>
Driver: {{ $trip->driver->name }} ✓ verified
@if($trip->driver->driverProfile) · {{ $trip->driver->driverProfile->vehicle_color }} {{ $trip->driver->driverProfile->vehicle_make }} {{ $trip->driver->driverProfile->vehicle_model }} · {{ $trip->driver->driverProfile->plate_number }} · ★ {{ $trip->driver->driverProfile->rating }}@endif</p>
<p><s>₦{{ number_format($trip->solo_fare) }}</s> <b style="font-size:1.4rem">₦{{ number_format($trip->price_per_seat) }}</b>/seat <span class="badge">save {{ round((1-$trip->price_per_seat/$trip->solo_fare)*100) }}%</span></p>
<form method="POST" action="{{ route('rider.book',$trip) }}" class="flex" style="align-items:end">@csrf
<div><label>Seats</label><select name="seats">@for($i=1;$i<=min(3,$trip->seatsLeft());$i++)<option>{{ $i }}</option>@endfor</select></div>
<div><label>Pay with</label><select name="payment_method"><option value="card">Card</option><option value="transfer">Transfer</option><option value="wallet">Wallet</option><option value="cash">Cash</option></select></div>
<button class="btn lime">Book seat</button></form></div>
@empty<div class="card"><p class="muted">No trips match. <a href="{{ route('rider.request') }}" style="font-weight:800">Post a ride request →</a></p></div>@endforelse
</div><div class="mt">{{ $trips->links() }}</div>
@endsection
