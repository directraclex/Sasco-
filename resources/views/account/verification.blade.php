@extends('layouts.dashboard')
@section('title','Identity verification')
@section('content')
<h1>Identity verification</h1>
<p class="lead">Status: <span class="badge {{ $user->isVerified() ? '' : 'amber' }}">{{ ucfirst($user->verification_status) }}</span></p>
@if($user->isVerified())<div class="alert success">You are verified. {{ $user->isDriver() ? 'Publish trips from your driver dashboard once approved.' : 'You can book shared rides.' }}</div>@endif
<div class="grid g2">
<div class="card"><h3>Submit verification</h3>
<form method="POST" action="{{ route('account.verification') }}" enctype="multipart/form-data">@csrf
<label>Type</label><select name="type"><option value="nin">NIN identity</option><option value="selfie">Selfie / facial check</option>@if($user->isDriver())<option value="drivers_license">Driver's licence</option><option value="vehicle_papers">Vehicle papers</option>@endif</select>
<label>Reference (only last 4 digits are stored)</label><input name="reference" placeholder="e.g. NIN ending digits">
<label>Document photo/PDF (optional, max 5MB)</label><input type="file" name="document" accept=".jpg,.jpeg,.png,.pdf">
<button class="btn lime mt">Submit for review</button></form>
<p class="small muted mt">Privacy: Sasco stores masked references only — never your full NIN.</p></div>
<div class="card"><h3>Your submissions</h3>
@forelse($verifications as $v)<p><b>{{ ucwords(str_replace('_',' ',$v->type)) }}</b> {{ $v->reference }}<br>
<span class="badge {{ $v->status=='approved' ? '' : ($v->status=='rejected' ? 'red' : 'amber') }}">{{ ucfirst($v->status) }}</span>
<span class="small muted">{{ $v->created_at->diffForHumans() }}</span>
@if($v->reviewer_note)<br><span class="small">{{ $v->reviewer_note }}</span>@endif</p>
@empty<p class="muted">No submissions yet.</p>@endforelse</div>
</div>
@endsection
