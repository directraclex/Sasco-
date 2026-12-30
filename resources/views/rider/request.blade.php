@extends('layouts.dashboard')
@section('title','Request a ride')
@section('content')
<h1>Request a ride</h1><p class="muted">No trip on your route yet? Post a request and drivers can match you.</p>
<div class="grid g2"><div class="card"><form method="POST" action="{{ route('rider.request.store') }}">@csrf
<label>Corridor (optional)</label><select name="corridor_id"><option value="">Custom route</option>
@foreach($corridors as $c)<option value="{{ $c->id }}">{{ $c->label() }} — shared ₦{{ number_format($pricing->seatPrice($c)) }}/seat</option>@endforeach</select>
<label>Pickup</label><input name="pickup" required placeholder="e.g. Kubwa Phase 2 gate">
<label>Drop-off</label><input name="dropoff" required placeholder="e.g. Wuse Zone 4">
<label>When</label><input type="datetime-local" name="desired_at" required>
<label>Seats</label><select name="seats"><option>1</option><option>2</option><option>3</option></select>
<label style="font-weight:500"><input type="checkbox" name="shared" value="1" checked style="width:auto"> I'm happy to share and save up to 40%</label>
<button class="btn lime mt">Post request</button></form></div>
<div>@forelse($requests as $req)<div class="card" style="margin-bottom:1rem"><b>{{ $req->pickup }} → {{ $req->dropoff }}</b>
<span class="badge">{{ ucfirst($req->status) }}</span><p class="muted small">{{ $req->desired_at->format('D d M · g:i A') }} · {{ $req->seats }} seat(s) · {{ $req->shared ? 'Shared' : 'Solo' }} · est. ₦{{ number_format($req->estimated_fare) }}</p></div>
@empty<div class="card"><p class="muted">No requests yet.</p></div>@endforelse</div></div>
@endsection
