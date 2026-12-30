@extends('layouts.dashboard')
@section('title','Admin overview')
@section('content')
<div class="topbar"><div><h1>Sasco admin</h1><p class="muted">Marketplace health at a glance. Commission {{ $pricing->commissionRate() }}% · Weekly ₦{{ number_format($pricing->weeklyFee()) }} · Shared discount up to {{ $pricing->maxSharedDiscount() }}%</p></div>
<a class="btn" href="{{ route('admin.bookings.export') }}">Export bookings CSV</a></div>
<div class="grid g4">
<div class="stat"><b>{{ $stats['users'] }}</b><span>Users ({{ $stats['riders'] }} riders · {{ $stats['drivers'] }} drivers)</span></div>
<div class="stat"><b>{{ $stats['verified'] }}</b><span>Verified users</span></div>
<div class="stat"><b>{{ $stats['bookings'] }}</b><span>Bookings · {{ $stats['trips'] }} trips</span></div>
<div class="stat"><b>₦{{ number_format($stats['gmv']) }}</b><span>Paid GMV</span></div>
<div class="stat"><b>₦{{ number_format($stats['commission']) }}</b><span>Commission revenue</span></div>
<div class="stat"><b>{{ $stats['pendingVerifications'] }}</b><span>Pending verifications</span></div>
<div class="stat"><b>{{ $stats['openTickets'] }}</b><span>Open support tickets</span></div>
<div class="stat"><b>{{ $stats['leads'] }}</b><span>Leads & waitlist</span></div>
</div>
<h2 class="mt">Recent bookings</h2>
<table><tr><th>Ref</th><th>Rider</th><th>Driver</th><th>Route</th><th>Total</th><th>Commission</th><th>Status</th></tr>
@forelse($recentBookings as $b)<tr><td>{{ $b->reference }}</td><td>{{ $b->rider->name }}</td><td>{{ $b->trip->driver->name }}</td>
<td>{{ $b->trip->corridor->label() }}</td><td>₦{{ number_format($b->total_amount) }}</td><td>₦{{ number_format($b->commission_amount) }}</td>
<td><span class="badge">{{ ucfirst($b->status) }}</span></td></tr>
@empty<tr><td colspan="7" class="muted">No bookings yet.</td></tr>@endforelse</table>
<h2 class="mt">Latest leads</h2>
@forelse($recentLeads as $l)<p><b>{{ $l->email }}</b> <span class="badge">{{ str_replace('_',' ',$l->type) }}</span> <span class="muted small">{{ $l->city }} · {{ $l->created_at->diffForHumans() }}</span></p>
@empty<p class="muted">No leads yet.</p>@endforelse
@endsection
