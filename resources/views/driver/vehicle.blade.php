@extends('layouts.dashboard')
@section('title','Vehicle')
@section('content')
<h1>Vehicle</h1>
<div class="card" style="max-width:560px"><form method="POST" action="{{ route('driver.vehicle.update') }}">@csrf
<label>Make</label><input name="vehicle_make" value="{{ $profile?->vehicle_make }}" placeholder="Toyota">
<label>Model</label><input name="vehicle_model" value="{{ $profile?->vehicle_model }}" placeholder="Corolla">
<label>Colour</label><input name="vehicle_color" value="{{ $profile?->vehicle_color }}" placeholder="Silver">
<label>Plate number</label><input name="plate_number" value="{{ $profile?->plate_number }}" placeholder="ABC-123DE">
<label>Licence number</label><input name="license_number" value="{{ $profile?->license_number }}">
<button class="btn lime mt">Save vehicle</button></form></div>
@endsection
