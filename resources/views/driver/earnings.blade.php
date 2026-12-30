@extends('layouts.dashboard')
@section('title','Earnings')
@section('content')
<h1>Earnings</h1>
<div class="grid g3">
<div class="stat"><b>₦{{ number_format($available) }}</b><span>Available for payout</span></div>
<div class="stat"><b>₦{{ number_format($pending) }}</b><span>Pending (unpaid bookings)</span></div>
<div class="stat"><b>₦{{ number_format($commissionPaid) }}</b><span>Total Sasco commission ({{ $pricing->commissionRate() }}%)</span></div>
</div>
<table class="mt"><tr><th>Date</th><th>Route</th><th>Gross</th><th>Commission</th><th>You keep</th><th>Status</th></tr>
@forelse($earnings as $e)<tr><td>{{ $e->created_at->format('d M Y') }}</td><td>{{ $e->booking?->trip?->corridor?->label() ?? '—' }}</td>
<td>₦{{ number_format($e->gross_amount) }}</td><td>₦{{ number_format($e->commission_amount) }}</td><td><b>₦{{ number_format($e->net_amount) }}</b></td>
<td><span class="badge {{ $e->status=='available' ? '' : 'amber' }}">{{ ucwords(str_replace('_',' ',$e->status)) }}</span></td></tr>
@empty<tr><td colspan="6" class="muted">No earnings yet.</td></tr>@endforelse</table>
<div class="mt">{{ $earnings->links() }}</div>
<p class="small muted">Payouts are processed by the Sasco team to your bank account on file.</p>
@endsection
