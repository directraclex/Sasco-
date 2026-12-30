@extends('layouts.dashboard')
@section('title','Payments')
@section('content')
<h1>Payments</h1>
<div class="grid g2"><div class="stat"><b>₦{{ number_format($paidTotal) }}</b><span>Paid</span></div>
<div class="stat"><b>₦{{ number_format($pendingTotal) }}</b><span>Pending</span></div></div>
<table class="mt"><tr><th>Reference</th><th>User</th><th>Booking</th><th>Amount</th><th>Method</th><th>Status</th><th>Date</th></tr>
@forelse($payments as $p)<tr><td>{{ $p->reference }}</td><td>{{ $p->user->name }}</td><td>{{ $p->booking?->reference ?? '—' }}</td>
<td>₦{{ number_format($p->amount) }}</td><td>{{ ucfirst($p->method) }}</td>
<td><span class="badge {{ $p->status=='paid' ? '' : 'amber' }}">{{ ucfirst($p->status) }}</span></td><td>{{ $p->created_at->format('d M Y') }}</td></tr>
@empty<tr><td colspan="7" class="muted">No payments yet.</td></tr>@endforelse</table>
<div class="mt">{{ $payments->links() }}</div>
@endsection
