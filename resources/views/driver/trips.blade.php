@extends('layouts.dashboard')
@section('title','My trips')
@section('content')
<div class="topbar"><h1>My trips</h1><a class="btn lime" href="{{ route('driver.trips.create') }}">+ Publish trip</a></div>
@forelse($trips as $trip)<div class="card" style="margin-bottom:1rem">
<div class="flex between"><div><b>{{ $trip->corridor->label() }}</b> <span class="badge {{ $trip->status=='cancelled' ? 'red' : '' }}">{{ ucwords(str_replace('_',' ',$trip->status)) }}</span><br>
<span class="muted small">{{ $trip->departure_at->format('D d M Y · g:i A') }} · {{ $trip->pickup_point }} → {{ $trip->dropoff_point }}<br>
{{ $trip->seats_booked }}/{{ $trip->seats_total }} seats · ₦{{ number_format($trip->price_per_seat) }}/seat · {{ $trip->bookings_count }} booking(s)</span></div></div>
@if(in_array($trip->status,['scheduled','boarding','in_progress']))
<form method="POST" action="{{ route('driver.trips.status',$trip) }}" class="flex mt">@csrf
<select name="status" style="max-width:220px"><option value="boarding">Boarding</option><option value="in_progress">Start trip</option><option value="completed">Complete trip</option><option value="cancelled">Cancel trip</option></select>
<button class="btn small">Update status</button></form>@endif
</div>@empty<div class="card"><p class="muted">No trips yet.</p></div>@endforelse
{{ $trips->links() }}
@endsection
