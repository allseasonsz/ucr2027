@extends('layout')
@section('body')
<small>Operations · {{ date('d M Y') }}</small><h1>Booking desk</h1>
<div class="grid">
@foreach(['Pending','Confirmed','Cancelled'] as $status)
<article class="line">{{ $status }} <strong>{{ $stats[$status]??0 }}</strong></article>
@endforeach
</div>
@php
$tabs=['bookings'=>'Bookings','places'=>'Locations','trips'=>'Routes','cars'=>'Vehicles','rates'=>'Seasonal rates'];
$labels=['pickup'=>'Pickup location','dropoff'=>'Return location','units'=>'Fleet size','daily'=>'Daily fare (₹)','active'=>'Published','photo'=>'Photo URL (HTTPS)','name'=>$tab==='trips'?'Stops in order':'Name'];
$choices=['pickup'=>$places,'dropoff'=>$places,'car'=>$cars,'trip'=>$trips,'active'=>[0=>'No',1=>'Yes'],'type'=>['round_trip'=>'Round trip','uttarakhand_tour'=>'Multi-day Uttarakhand tour']];
@endphp
<nav>@foreach($tabs as $key=>$title)<a class="{{ $tab===$key?'selected':'' }}" href="/admin?tab={{ $key }}">{{ $title }}</a>@endforeach</nav>
@if($tab==='bookings')
<form action="/admin"><input name="search" placeholder="Name, phone or booking reference" value="{{ request('search') }}"><button>Search</button> <a href="/admin">Clear</a></form>
@else
<section><h2>{{ $edit?'Edit':'Add' }} · {{ $tabs[$tab] }}</h2>
<form method="post" action="/admin/{{ $tab }}">@csrf
<input type="hidden" name="id" value="{{ $edit->id??0 }}"><div class="grid">
@foreach($fields[$tab] as $key=>$rule)
@php($value=old($key,$edit->$key??''))
<label>{{ $labels[$key]??ucfirst($key) }}
@if(isset($choices[$key]))
<select name="{{ $key }}" required>
@foreach($choices[$key] as $id=>$title)
<option value="{{ $id }}" @selected((string)$value===(string)$id)>{{ $title }}</option>
@endforeach
</select>
@else
<input name="{{ $key }}" type="{{ in_array($key,['starts','ends'])?'date':(str_contains($rule,'integer')?'number':($key==='photo'?'url':'text')) }}" value="{{ $value }}" @required($key!=='photo')>
@endif
</label>
@endforeach
</div><button>Save</button> <a href="/admin?tab={{ $tab }}">Reset</a></form></section>
@endif
@forelse($rows as $row)
<section>
@if($tab==='bookings')
@php($summary=json_decode($row->snapshot))
<div class="line"><strong>{{ $row->customer }} · {{ $row->status }}</strong>₹{{ number_format($row->total) }}</div>
<p>{{ $row->phone }} · {{ $row->email }}<br>{{ $row->starts }} → {{ $row->ends }} · {{ $row->guests }} passengers<br>{{ $summary->route }} · {{ $summary->vehicle }}</p>
<a href="/receipt/{{ $row->reference }}">View / print {{ $row->reference }}</a>
@if($row->status!=='Cancelled')
<form method="post" action="/admin/bookings">@csrf<input type="hidden" name="id" value="{{ $row->id }}">
@if($row->status==='Pending')<button name="status" value="Confirmed">Confirm</button>@endif
<button class="danger" name="status" value="Cancelled" onclick="return confirm('Cancel and release this vehicle?')">Cancel booking</button></form>
@endif
@else
@foreach($fields[$tab] as $key=>$rule)
<div class="line"><span>{{ $labels[$key]??ucfirst($key) }}</span><strong style="overflow-wrap:anywhere">{{ $choices[$key][$row->$key]??$row->$key }}</strong></div>
@endforeach
<a class="button" href="/admin?tab={{ $tab }}&edit={{ $row->id }}">Edit</a>
@endif
</section>
@empty
<p>No records found.</p>
@endforelse
@if($rows->previousPageUrl())<a href="{{ $rows->previousPageUrl() }}">Previous</a>@endif
@if($rows->nextPageUrl())<a href="{{ $rows->nextPageUrl() }}">Next</a>@endif
@endsection
