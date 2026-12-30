@extends('layouts.dashboard')
@section('title','Passengers')
@section('content')
<h1>Passengers</h1>
<table><tr><th>Booking</th><th>Rider</th><th>Route</th><th>Seats</th><th>You earn</th><th>Payment</th><th>Status</th></tr>
@forelse($bookings as $b)<tr><td>{{ $b->reference }}<br><span class="small muted">{{ $b->trip->departure_at->format('d M · g:i A') }}</span></td>
<td>{{ $b->rider->name }} @if($b->rider->isVerified())✓@endif<br><span class="small muted">{{ $b->rider->phone }}</span></td>
<td>{{ $b->trip->corridor->label() }}<br><span class="small muted">Pickup: {{ $b->pickup_point }}</span></td>
<td>{{ $b->seats }}</td><td><b>₦{{ number_format($b->driver_amount) }}</b><br><span class="small muted">gross ₦{{ number_format($b->total_amount) }}</span></td>
<td><span class="badge {{ $b->payment?->status=='paid' ? '' : 'amber' }}">{{ ucfirst($b->payment?->status ?? '—') }}</span></td>
<td>{{ ucfirst($b->status) }}</td></tr>
@empty<tr><td colspan="7" class="muted">No passengers yet. Publish a trip to get bookings.</td></tr>@endforelse</table>
<div class="mt">{{ $bookings->links() }}</div>
@endsection
