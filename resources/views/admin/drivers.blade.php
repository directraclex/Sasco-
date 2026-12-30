@extends('layouts.dashboard')
@section('title','Drivers')
@section('content')
<h1>Drivers</h1>
<table><tr><th>Driver</th><th>Vehicle</th><th>Plan</th><th>Rating / trips</th><th>Approved</th><th></th></tr>
@forelse($drivers as $d)<tr><td><b>{{ $d->name }}</b><br><span class="small muted">{{ $d->email }} · {{ $d->phone }} · {{ ucfirst($d->verification_status) }}</span></td>
<td>{{ $d->driverProfile?->vehicle_color }} {{ $d->driverProfile?->vehicle_make }} {{ $d->driverProfile?->vehicle_model }}<br><span class="small muted">{{ $d->driverProfile?->plate_number }}</span></td>
<td>{{ $d->driverProfile?->weeklyPlanActive() ? 'Weekly flat' : 'Commission' }}</td>
<td>★ {{ $d->driverProfile?->rating ?? '—' }} · {{ $d->trips_as_driver_count }} trips</td>
<td><span class="badge {{ $d->driverProfile?->is_approved ? '' : 'amber' }}">{{ $d->driverProfile?->is_approved ? 'Approved' : 'Pending' }}</span></td>
<td><form method="POST" action="{{ route('admin.drivers.approve',$d) }}">@csrf
<input type="hidden" name="is_approved" value="{{ $d->driverProfile?->is_approved ? 0 : 1 }}">
<button class="btn small {{ $d->driverProfile?->is_approved ? 'ghost' : 'lime' }}">{{ $d->driverProfile?->is_approved ? 'Revoke' : 'Approve' }}</button></form></td></tr>
@empty<tr><td colspan="6" class="muted">No drivers yet.</td></tr>@endforelse</table>
<div class="mt">{{ $drivers->links() }}</div>
@endsection
