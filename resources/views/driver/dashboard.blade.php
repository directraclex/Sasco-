@extends('layouts.dashboard')
@section('title','Driver dashboard')
@section('content')
<div class="topbar"><div><h1>Hi {{ auth()->user()->name }} 🚗</h1>
<p class="muted">Plan: <b>{{ $profile?->weeklyPlanActive() ? '₦'.number_format($pricing->weeklyFee()).'/week flat (0% commission)' : $pricing->commissionRate().'% commission' }}</b>
· ★ {{ $profile?->rating ?? '5.0' }} · {{ $profile?->trips_completed ?? 0 }} trips completed</p></div>
<a class="btn lime" href="{{ route('driver.trips.create') }}">+ Publish a trip</a></div>
@if(!auth()->user()->isVerified() || !$profile?->is_approved)
<div class="alert error">Complete <a href="{{ route('account.verification') }}" style="font-weight:800;text-decoration:underline">identity verification</a> and admin approval before publishing trips.</div>@endif
<div class="grid g4">
<div class="stat"><b>₦{{ number_format($weekGross) }}</b><span>Gross this week</span></div>
<div class="stat"><b>₦{{ number_format($weekNet) }}</b><span>You keep this week</span></div>
<div class="stat"><b>₦{{ number_format($totalNet) }}</b><span>Available earnings</span></div>
<div class="stat"><b>{{ $upcoming->count() }}</b><span>Upcoming trips</span></div>
</div>
<div class="card mt"><h3>Your plan check</h3>
<p class="muted">Weekly plan beats commission above ₦{{ number_format($comparison['break_even']) }} gross/week.
@if($comparison['recommended']=='weekly')<b>At your current pace, ₦{{ number_format($pricing->weeklyFee()) }}/week would pay.</b>@else<b>Commission is right for you right now.</b>@endif</p>
<a class="btn small" href="{{ route('driver.plan') }}">Compare plans</a></div>
<h2 class="mt">Upcoming trips</h2>
@forelse($upcoming as $trip)<div class="card" style="margin-bottom:1rem"><div class="flex between">
<div><b>{{ $trip->corridor->label() }}</b><br><span class="muted small">{{ $trip->departure_at->format('D d M · g:i A') }} · {{ $trip->seats_booked }}/{{ $trip->seats_total }} seats booked · ₦{{ number_format($trip->price_per_seat) }}/seat</span></div>
<a class="btn small ghost" href="{{ route('driver.trips') }}">Manage</a></div></div>
@empty<div class="card"><p class="muted">No upcoming trips. Publish your usual commute route and fill the empty seats.</p></div>@endforelse
@endsection
