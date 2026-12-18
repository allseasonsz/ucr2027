@extends('layout')
@section('body')
<small>Uttarakhand · Private vehicle hire</small>
<h1>Plan your journey</h1>
@if(!$trips->count() || !$cars->count())
<section>Online bookings are currently closed. Please check back once routes and vehicles are available.</section>
@else
<form method="post" action="/quote">@csrf
<section><h2>Where are you travelling?</h2>
<label>Itinerary · pickup → stops → return
<select name="trip" required><option value="">Select a route</option>
@foreach(['round_trip'=>'Round trips','uttarakhand_tour'=>'Multi-day Uttarakhand tours'] as $type=>$label)
<optgroup label="{{ $label }}">
@foreach($trips->where('type',$type) as $t)
<option value="{{ $t->id }}" @selected(old('trip')==$t->id)>{{ App\Services\Reservations::itinerary($t) }}</option>
@endforeach
</optgroup>
@endforeach
</select></label>
<div class="grid">
<label>Pickup date<input required type="date" min="{{ date('Y-m-d') }}" name="starts" value="{{ old('starts') }}"></label>
<label>Return date<input required type="date" min="{{ date('Y-m-d') }}" name="ends" value="{{ old('ends') }}"></label>
<label>Passengers<input name="guests" type="number" required min="1" max="80" value="{{ old('guests',2) }}"></label>
</div></section>
<h2>Choose a vehicle</h2><div class="grid">
@foreach($cars as $car)
<label class="choice">
@if($car->photo)<img referrerpolicy="no-referrer" src="{{ $car->photo }}" alt="{{ $car->name }}">@endif
<input type="radio" required name="car" value="{{ $car->id }}" @checked(old('car')==$car->id)> {{ $car->name }}<br>{{ $car->seats }} passenger seats</label>
@endforeach
</div><p>Pickup and return days are both charged. Tours require at least two days.</p>
<button>Check availability &amp; fare →</button></form>
@endif
@endsection
