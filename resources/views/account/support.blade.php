@extends('layouts.dashboard')
@section('title','Support')
@section('content')
<h1>Support</h1>
<div class="grid g2">
<div class="card"><h3>New ticket</h3><form method="POST" action="{{ route('account.support') }}">@csrf
<label>Subject</label><input name="subject" required>
<label>Message</label><textarea name="message" rows="5" required></textarea>
<button class="btn lime mt">Send ticket</button></form></div>
<div>@forelse($tickets as $t)<div class="card" style="margin-bottom:1rem"><b>{{ $t->subject }}</b>
<span class="badge {{ $t->status=='open' ? 'amber' : '' }}">{{ ucfirst($t->status) }}</span>
<p class="muted">{{ $t->message }}</p>
@if($t->admin_reply)<p><b>Sasco team:</b> {{ $t->admin_reply }}</p>@endif
<p class="small muted">{{ $t->created_at->diffForHumans() }}</p></div>
@empty<div class="card"><p class="muted">No tickets yet.</p></div>@endforelse</div>
</div>
@endsection
