@extends('layouts.dashboard')
@section('title','Rider dashboard')
@section('content')
<div class="topbar"><div><h1>Hi {{ auth()->user()->name }} 👋</h1><p class="muted">Your verified shared commute, at a glance.</p></div>
<a class="btn lime" href="{{ route('rider.trips') }}">Find a shared ride</a></div>
@if(!auth()->user()->isVerified())<div class="alert error">Verify your identity to book seats. <a href="{{ route('account.verification') }}" style="font-weight:800;text-decoration:underline">Verify now →</a></div>@endif
<div class="grid g4">
<div class="stat"><b>{{ $totalBookings }}</b><span>Total bookings</span></div>
<div class="stat"><b>₦{{ number_format($totalSaved) }}</b><span>Saved vs solo fares</span></div>
<div class="stat"><b>{{ $upcoming->count() }}</b><span>Upcoming rides</span></div>
<div class="stat"><b>{{ $openRequests }}</b><span>Open ride requests</span></div>
</div>
<h2 class="mt">Upcoming rides</h2>
@forelse($upcoming as $b)<div class="card" style="margin-bottom:1rem"><div class="flex between">
<div><b>{{ $b->trip->corridor->origin }} → {{ $b->trip->corridor->destination }}</b><br>
<span class="muted small">{{ $b->trip->departure_at->format('D d M · g:i A') }} · Driver {{ $b->trip->driver->name }} ✓ · {{ $b->seats }} seat(s) · {{ $b->reference }}</span></div>
<b>₦{{ number_format($b->total_amount) }}</b></div></div>
@empty<div class="card"><p class="muted">No upcoming rides. <a href="{{ route('rider.trips') }}" style="font-weight:800">Browse trips →</a></p></div>@endforelse
<h2 class="mt">Next available trips</h2>
<div class="grid g3">@foreach($trips as $trip)<div class="card"><b>{{ $trip->corridor->label() }}</b>
<p class="muted small">{{ $trip->departure_at->format('D d M · g:i A') }} · {{ $trip->seatsLeft() }} seats left</p>
<p><s>₦{{ number_format($trip->solo_fare) }}</s> <b>₦{{ number_format($trip->price_per_seat) }}</b>/seat</p>
<a class="btn small lime" href="{{ route('rider.trips') }}">Book seat</a></div>@endforeach</div>
@endsection
