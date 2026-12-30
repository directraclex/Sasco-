@extends('layouts.dashboard')
@section('title','My bookings')
@section('content')
<h1>My bookings</h1>
@forelse($bookings as $b)<div class="card" style="margin-bottom:1rem">
<div class="flex between"><div><b>{{ $b->trip->corridor->label() }}</b> <span class="badge {{ $b->status=='cancelled' ? 'red' : '' }}">{{ ucfirst($b->status) }}</span><br>
<span class="muted small">{{ $b->reference }} · {{ $b->trip->departure_at->format('D d M · g:i A') }} · Driver {{ $b->trip->driver->name }} · {{ $b->seats }} seat(s) · Pickup: {{ $b->pickup_point }}</span></div>
<div style="text-align:right"><b>₦{{ number_format($b->total_amount) }}</b><br><span class="small muted">saved {{ $b->discount_percent }}% · payment: {{ $b->payment?->status ?? '—' }}</span></div></div>
<div class="flex mt">
@if($b->status=='confirmed' && $b->payment?->status=='pending')
<form method="POST" action="{{ route('rider.bookings.pay',$b) }}">@csrf<button class="btn lime small">Pay ₦{{ number_format($b->total_amount) }} (demo)</button></form>@endif
@if($b->status=='confirmed')
<form method="POST" action="{{ route('rider.bookings.cancel',$b) }}" data-confirm="Cancel this booking?">@csrf<button class="btn ghost small">Cancel booking</button></form>@endif
</div>
@if(in_array($b->status,['confirmed','completed']))
<form method="POST" action="{{ route('rider.bookings.review',$b) }}" class="flex mt" style="align-items:end">@csrf
<div><label>Rate driver</label><select name="rating">@for($i=5;$i>=1;$i--)<option value="{{ $i }}" @selected($b->review?->rating==$i)>{{ $i }} ★</option>@endfor</select></div>
<div style="flex:2"><label>Comment</label><input name="comment" value="{{ $b->review?->comment }}" placeholder="Safe, punctual, clean car…"></div>
<button class="btn small">Save review</button></form>@endif
</div>
@empty<div class="card"><p class="muted">No bookings yet.</p></div>@endforelse
{{ $bookings->links() }}
@endsection
