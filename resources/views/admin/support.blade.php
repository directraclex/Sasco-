@extends('layouts.dashboard')
@section('title','Support')
@section('content')
<h1>Support tickets</h1>
@forelse($tickets as $t)<div class="card" style="margin-bottom:1rem">
<b>{{ $t->subject }}</b> <span class="badge {{ $t->status=='open' ? 'amber' : '' }}">{{ ucfirst($t->status) }}</span>
<span class="small muted">from {{ $t->user->name }} ({{ $t->user->email }}) · {{ $t->created_at->diffForHumans() }}</span>
<p class="muted">{{ $t->message }}</p>
<form method="POST" action="{{ route('admin.support.reply',$t) }}">@csrf
<label>Reply</label><textarea name="admin_reply" rows="3" required>{{ $t->admin_reply }}</textarea>
<div class="flex mt"><select name="status" style="max-width:160px"><option value="answered">Answered</option><option value="closed">Closed</option></select>
<button class="btn small lime">Send reply</button></div></form></div>
@empty<div class="card"><p class="muted">No tickets.</p></div>@endforelse
{{ $tickets->links() }}
@endsection
