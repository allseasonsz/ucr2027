@extends('layout')
@section('body')
@isset($booking)
<small>Request {{ $booking->reference }}</small><h1>{{ $booking->status }}</h1>
@if($booking->status==='Pending')<p>Your request is awaiting staff confirmation. Save this private link to check its status.</p>@endif
@else
<h1>Review your quote</h1>
@endisset
<section><h2>{{ $fare['route'] }}</h2>
<p>{{ $fare['vehicle'] }} · {{ $booking->guests ?? $q['guests'] }} passengers · {{ str_replace('_',' ',$fare['type']) }}</p>
@foreach($fare['days'] as $day)
<div class="line"><span>{{ $day['date'] }} · {{ $day['season'] }}</span><strong>₹{{ number_format($day['inr']) }}</strong></div>
@endforeach
<hr><h2 class="line">Vehicle hire <strong>₹{{ number_format($fare['total_inr']) }}</strong></h2>
<p>Confirm tolls, parking, taxes and driver allowances with the team before travel. No payment is collected here.</p>
<button type="button" onclick="window.print()">Print / Save PDF</button> <a class="screen" href="/">New quote</a></section>
@unless(isset($booking))
<section class="screen"><h2>Request this vehicle</h2>
<form method="post" action="/reserve">@csrf<input type="hidden" name="token" value="{{ $token }}">
<div class="grid">
<label>Full name<input required name="customer" value="{{ old('customer') }}"></label>
<label>Phone with country code<input required type="tel" name="phone" placeholder="+91…" value="{{ old('phone') }}"></label>
<label>Email<input required type="email" name="email" value="{{ old('email') }}"></label></div>
<button>Send booking request</button></form></section>
@endunless
@endsection
