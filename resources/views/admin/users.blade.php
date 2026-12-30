@extends('layouts.dashboard')
@section('title','Users')
@section('content')
<h1>Users</h1>
<form method="GET" class="card flex" style="align-items:end">
<div style="flex:2"><label>Search</label><input name="q" value="{{ request('q') }}" placeholder="Name or email"></div>
<div><label>Role</label><select name="role"><option value="">All</option>@foreach(['admin','rider','driver'] as $role)<option @selected(request('role')==$role)>{{ $role }}</option>@endforeach</select></div>
<button class="btn">Filter</button></form>
<table class="mt"><tr><th>User</th><th>Role</th><th>Verification</th><th>Active</th><th>Joined</th><th></th></tr>
@foreach($users as $u)<tr><td><b>{{ $u->name }}</b><br><span class="small muted">{{ $u->email }} · {{ $u->phone }} · {{ $u->city }}</span></td>
<td colspan="5"><form method="POST" action="{{ route('admin.users.update',$u) }}" class="flex">@csrf
<select name="role" style="max-width:130px">@foreach(['admin','rider','driver'] as $role)<option @selected($u->role==$role)>{{ $role }}</option>@endforeach</select>
<select name="verification_status" style="max-width:150px">@foreach(['unverified','pending','verified','rejected'] as $s)<option @selected($u->verification_status==$s)>{{ $s }}</option>@endforeach</select>
<select name="is_active" style="max-width:110px"><option value="1" @selected($u->is_active)>Active</option><option value="0" @selected(!$u->is_active)>Disabled</option></select>
<span class="small muted">{{ $u->created_at->format('d M Y') }}</span>
<button class="btn small">Save</button></form></td></tr>@endforeach</table>
<div class="mt">{{ $users->links() }}</div>
@endsection
