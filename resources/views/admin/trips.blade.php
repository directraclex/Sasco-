@extends('layouts.dashboard')
@section('title','Trips')
@section('content')
<h1>Trips</h1>
<table><tr><th>Route</th><th>Driver</th><th>Departure</th><th>Seats</th><th>Price/seat</th><th>Status</th></tr>
@forelse($trips as $t)<tr><td>{{ $t->corridor->label() }}<br><span class="small muted">{{ $t->pickup_point }} → {{ $t->dropoff_point }}</span></td>
<td>{{ $t->driver->name }}</td><td>{{ $t->departure_at->format('d M Y · g:i A') }}</td>
<td>{{ $t->seats_booked }}/{{ $t->seats_total }}</td><td>₦{{ number_format($t->price_per_seat) }}</td>
<td><span class="badge">{{ ucwords(str_replace('_',' ',$t->status)) }}</span></td></tr>
@empty<tr><td colspan="6" class="muted">No trips yet.</td></tr>@endforelse</table>
<div class="mt">{{ $trips->links() }}</div>
@endsection
