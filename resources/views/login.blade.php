@extends('layout')
@section('body')
<section style="max-width:450px;margin:6vh auto"><h2>Staff sign in</h2><form method="post" action="/login">@csrf
<label>Email<input type="email" name="email" required></label><label>Password<input type="password" name="password" required></label><button>Sign in</button></form></section>
@endsection
