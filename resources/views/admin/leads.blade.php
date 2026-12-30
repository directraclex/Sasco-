@extends('layouts.dashboard')
@section('title','Leads')
@section('content')
<h1>Leads & waitlist</h1>
<table><tr><th>Lead</th><th>Type</th><th>City / message</th><th>Status</th><th>Date</th></tr>
@forelse($leads as $l)<tr><td><b>{{ $l->name ?? '—' }}</b><br><span class="small muted">{{ $l->email }} · {{ $l->phone }}</span></td>
<td><span class="badge">{{ str_replace('_',' ',$l->type) }}</span></td>
<td>{{ $l->city }}<br><span class="small muted">{{ Str::limit($l->message,90) }}</span></td>
<td><form method="POST" action="{{ route('admin.leads.update',$l) }}" class="flex">@csrf
<select name="status" style="max-width:140px">@foreach(['new','contacted','converted','closed'] as $s)<option @selected($l->status==$s)>{{ $s }}</option>@endforeach</select>
<button class="btn small">Save</button></form></td><td>{{ $l->created_at->format('d M Y') }}</td></tr>
@empty<tr><td colspan="5" class="muted">No leads yet.</td></tr>@endforelse</table>
<div class="mt">{{ $leads->links() }}</div>
@endsection
