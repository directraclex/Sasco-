@extends('layouts.dashboard')
@section('title','Payments')
@section('content')
<h1>Payments</h1>
<table><tr><th>Reference</th><th>Trip</th><th>Amount</th><th>Method</th><th>Status</th><th>Date</th></tr>
@forelse($payments as $p)<tr><td>{{ $p->reference }}</td><td>{{ $p->booking?->trip?->corridor?->label() ?? 'Weekly plan / other' }}</td>
<td>₦{{ number_format($p->amount) }}</td><td>{{ ucfirst($p->method) }}</td>
<td><span class="badge {{ $p->status=='paid' ? '' : ($p->status=='pending' ? 'amber' : 'red') }}">{{ ucfirst($p->status) }}</span></td>
<td>{{ $p->created_at->format('d M Y') }}</td></tr>
@empty<tr><td colspan="6" class="muted">No payments yet.</td></tr>@endforelse</table>
<div class="mt">{{ $payments->links() }}</div>
@endsection
