@extends('layouts.dashboard')
@section('title','Corridors')
@section('content')
<h1>Corridors</h1>
<div class="card"><h3>Add corridor</h3><form method="POST" action="{{ route('admin.corridors.store') }}">@csrf
<div class="grid g3">
<div><label>Name</label><input name="name" required placeholder="Kubwa → Berger"></div>
<div><label>Origin</label><input name="origin" required></div>
<div><label>Destination</label><input name="destination" required></div>
<div><label>City</label><input name="city" value="Abuja"></div>
<div><label>Distance (km)</label><input type="number" step="0.1" name="distance_km"></div>
<div><label>Solo fare (₦)</label><input type="number" name="solo_fare" required min="100"></div>
<div><label>Peak window</label><input name="peak_window" placeholder="6:30–9:30 AM"></div>
<div><label>Active</label><select name="is_active"><option value="1">Yes</option><option value="0">No</option></select></div>
</div><label>Description</label><textarea name="description" rows="2"></textarea>
<button class="btn lime mt">Create corridor</button></form></div>
@foreach($corridors as $c)<div class="card mt"><form method="POST" action="{{ route('admin.corridors.update',$c) }}">@csrf
<div class="flex between"><b>{{ $c->label() }}</b><span class="badge {{ $c->is_active ? '' : 'grey' }}">{{ $c->is_active ? 'Active' : 'Inactive' }} · {{ $c->trips_count }} trips</span></div>
<div class="grid g3">
<div><label>Name</label><input name="name" value="{{ $c->name }}"></div>
<div><label>Origin</label><input name="origin" value="{{ $c->origin }}"></div>
<div><label>Destination</label><input name="destination" value="{{ $c->destination }}"></div>
<div><label>City</label><input name="city" value="{{ $c->city }}"></div>
<div><label>Distance (km)</label><input type="number" step="0.1" name="distance_km" value="{{ $c->distance_km }}"></div>
<div><label>Solo fare (₦)</label><input type="number" name="solo_fare" value="{{ $c->solo_fare }}"></div>
<div><label>Peak window</label><input name="peak_window" value="{{ $c->peak_window }}"></div>
<div><label>Active</label><select name="is_active"><option value="1" @selected($c->is_active)>Yes</option><option value="0" @selected(!$c->is_active)>No</option></select></div>
</div><label>Description</label><textarea name="description" rows="2">{{ $c->description }}</textarea>
<button class="btn small mt">Save</button></form>
<form method="POST" action="{{ route('admin.corridors.delete',$c) }}" data-confirm="Delete this corridor and its trips?">@csrf @method('DELETE')
<button class="btn small danger mt">Delete</button></form></div>@endforeach
@endsection
