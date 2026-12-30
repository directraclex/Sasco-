@extends('layouts.dashboard')
@section('title','Bookings')
@section('content')
<div class="topbar"><h1>Bookings</h1><a class="btn" href="{{ route('admin.bookings.export') }}">Export CSV</a></div>
<table><tr><th>Ref</th><th>Rider → Driver</th><th>Route</th><th>Total / commission</th><th>Payment</th><th>Status</th></tr>
@forelse($bookings as $b)<tr><td>{{ $b->reference }}<br><span class="small muted">{{ $b->created_at->format('d M Y') }}</span></td>
<td>{{ $b->rider->name }} → {{ $b->trip->driver->name }}</td><td>{{ $b->trip->corridor->label() }}<br><span class="small muted">{{ $b->seats }} seat(s)</span></td>
<td>₦{{ number_format($b->total_amount) }} / ₦{{ number_format($b->commission_amount) }}</td>
<td><span class="badge {{ $b->payment?->status=='paid' ? '' : 'amber' }}">{{ ucfirst($b->payment?->status ?? '—') }}</span></td>
<td><form method="POST" action="{{ route('admin.bookings.update',$b) }}" class="flex">@csrf
<select name="status" style="max-width:140px">@foreach(['confirmed','completed','cancelled','no_show'] as $s)<option @selected($b->status==$s)>{{ $s }}</option>@endforeach</select>
<button class="btn small">Save</button></form></td></tr>
@empty<tr><td colspan="6" class="muted">No bookings yet.</td></tr>@endforelse</table>
<div class="mt">{{ $bookings->links() }}</div>
@endsection
