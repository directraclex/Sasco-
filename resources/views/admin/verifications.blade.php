@extends('layouts.dashboard')
@section('title','Verifications')
@section('content')
<h1>Identity verifications</h1>
<table><tr><th>User</th><th>Type</th><th>Reference</th><th>Status</th><th>Review</th></tr>
@forelse($verifications as $v)<tr><td><b>{{ $v->user->name }}</b><br><span class="small muted">{{ $v->user->email }} · {{ ucfirst($v->user->role) }}</span></td>
<td>{{ ucwords(str_replace('_',' ',$v->type)) }}</td><td>{{ $v->reference ?? '—' }}</td>
<td><span class="badge {{ $v->status=='approved' ? '' : ($v->status=='rejected' ? 'red' : 'amber') }}">{{ ucfirst($v->status) }}</span></td>
<td><form method="POST" action="{{ route('admin.verifications.review',$v) }}" class="flex">@csrf
<input name="reviewer_note" placeholder="Note (optional)" value="{{ $v->reviewer_note }}" style="max-width:200px">
<button class="btn small lime" name="status" value="approved">Approve</button>
<button class="btn small danger" name="status" value="rejected">Reject</button></form></td></tr>
@empty<tr><td colspan="5" class="muted">No verifications submitted.</td></tr>@endforelse</table>
<div class="mt">{{ $verifications->links() }}</div>
@endsection
