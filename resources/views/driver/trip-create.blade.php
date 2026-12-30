@extends('layouts.dashboard')
@section('title','Publish a trip')
@section('content')
<h1>Publish a trip</h1><p class="muted">Seat price is set automatically at the shared rate (40% below solo) so riders save and you fill the car.</p>
<div class="card" style="max-width:640px"><form method="POST" action="{{ route('driver.trips.store') }}">@csrf
<label>Corridor</label><select name="corridor_id" required>
@foreach($corridors as $c)<option value="{{ $c->id }}">{{ $c->label() }} — ₦{{ number_format($pricing->seatPrice($c)) }}/seat (solo ₦{{ number_format($c->solo_fare) }})</option>@endforeach</select>
<label>Departure</label><input type="datetime-local" name="departure_at" required>
<label>Pickup point</label><input name="pickup_point" required placeholder="e.g. Kubwa Phase 2, Arab Road junction">
<label>Drop-off point</label><input name="dropoff_point" required placeholder="e.g. Berger Junction / Wuse Zone 4">
<label>Seats available</label><select name="seats_total"><option>3</option><option>2</option><option>4</option><option>1</option></select>
<label>Notes for riders</label><textarea name="notes" rows="3" placeholder="AC on, one small bag per rider…"></textarea>
<button class="btn lime mt">Publish trip</button></form></div>
@endsection
