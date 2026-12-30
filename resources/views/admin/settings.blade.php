@extends('layouts.dashboard')
@section('title','Pricing settings')
@section('content')
<h1>Pricing settings</h1><p class="muted">These values drive the whole marketplace — public pages, seat prices, commission and driver plans.</p>
<div class="card" style="max-width:560px"><form method="POST" action="{{ route('admin.settings.update') }}">@csrf
<label>Driver commission rate (%)</label><input type="number" step="0.5" name="commission_rate" value="{{ $pricing->commissionRate() }}" required>
<label>Weekly flat fee (₦)</label><input type="number" name="weekly_fee" value="{{ $pricing->weeklyFee() }}" required>
<label>Max shared discount (%)</label><input type="number" name="shared_discount_max" value="{{ $pricing->maxSharedDiscount() }}" required>
<p class="small muted mt">Weekly break-even at current settings: ₦{{ number_format($pricing->weeklyBreakEven()) }} gross/week.</p>
<button class="btn lime mt">Save pricing</button></form></div>
@endsection
