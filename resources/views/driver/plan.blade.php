@extends('layouts.dashboard')
@section('title','My plan')
@section('content')
<h1>My plan</h1>
<p class="lead">Current: <b>{{ $profile?->weeklyPlanActive() ? '₦'.number_format($pricing->weeklyFee()).'/week flat — 0% commission until '.$profile->weekly_plan_until->format('d M Y') : $pricing->commissionRate().'% commission' }}</b></p>
<div class="grid g2">
<div class="card"><span class="badge">Commission</span><p class="price">{{ $pricing->commissionRate() }}%</p>
<p class="muted">Pay only when you earn. Best below ₦{{ number_format($comparison['break_even']) }} gross/week.</p>
<p>On ₦{{ number_format($comparison['gross']) }} gross you keep <b>₦{{ number_format($comparison['commission_keep']) }}</b>.</p>
<form method="POST" action="{{ route('driver.plan.switch') }}">@csrf<input type="hidden" name="plan" value="commission">
<button class="btn ghost">Use commission plan</button></form></div>
<div class="card" style="border:2px solid var(--lime2)"><span class="badge amber">Weekly flat</span><p class="price">₦{{ number_format($pricing->weeklyFee()) }}<span class="small muted">/week</span></p>
<p class="muted">0% commission for 7 days. Best above ₦{{ number_format($comparison['break_even']) }} gross/week.</p>
<p>On ₦{{ number_format($comparison['gross']) }} gross you keep <b>₦{{ number_format($comparison['weekly_keep']) }}</b>.</p>
<form method="POST" action="{{ route('driver.plan.switch') }}" data-confirm="Pay ₦{{ number_format($pricing->weeklyFee()) }} for 7 days of 0% commission? (demo checkout)">@csrf<input type="hidden" name="plan" value="weekly">
<button class="btn lime">Switch to weekly (demo pay)</button></form></div>
</div>
<p class="muted mt">For comparison, a 20% commission platform would leave you ₦{{ number_format($comparison['rival_20_keep']) }} on the same gross.</p>
@endsection
