@extends('layouts.app')
@section('title','Routes — Sasco')
@section('content')

<section><div class="wrap"><p class="eyebrow">Abuja corridors</p><h1>Routes where sharing<br>already makes sense.</h1>
<div class="grid g3 mt">
@foreach($corridors as $c)
<div class="card"><span class="badge">{{ $c->city }}</span> @if($c->trips_count)<span class="badge amber">{{ $c->trips_count }} open trips</span>@endif
<h3 class="mt">{{ $c->origin }} → {{ $c->destination }}</h3>
<p class="muted">{{ $c->description }}</p>
<p class="small muted">{{ $c->distance_km }} km · Peak: {{ $c->peak_window }}</p>
<p><s>₦{{ number_format($c->solo_fare) }}</s> <b style="font-size:1.3rem">₦{{ number_format($pricing->seatPrice($c)) }}</b>/seat <span class="badge">save 40%</span></p>
<a class="btn small" href="{{ route('register') }}">Book this route</a></div>
@endforeach
</div></div></section>

@endsection
