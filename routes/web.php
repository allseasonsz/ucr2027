<?php
use Illuminate\Support\Facades\{Route,DB,Hash};
use Illuminate\Http\Request;
use App\Services\Reservations as R;
date_default_timezone_set('Asia/Kolkata');
Route::get('/',fn()=>view('home',[
    'trips'=>DB::table('trips')->where('active',1)->get(),
    'cars'=>DB::table('cars')->where('active',1)->get()
]));
Route::post('/quote',function(Request $r){
    $q=$r->validate(['trip'=>'required|integer','car'=>'required|integer','guests'=>'required|integer|min:1',
        'starts'=>'required|date_format:Y-m-d|after_or_equal:today','ends'=>'required|date_format:Y-m-d|after_or_equal:starts']);
    if(strtotime($q['ends'])-strtotime($q['starts'])>365*86400) R::fail('Please select up to 366 days.');
    $fare=DB::transaction(fn()=>R::price($q));
    $token=bin2hex(random_bytes(16));
    session(['offer'=>compact('q','fare','token')]);
    return redirect('/review');
})->middleware('throttle:40,1');
Route::get('/review',fn()=>session('offer')?view('review',session('offer')):redirect('/'));
Route::post('/reserve',function(Request $r){
    $contact=$r->validate(['customer'=>'required|string|max:100','phone'=>['required','string','regex:/^[+]?[0-9]{8,15}$/'],'email'=>'required|email|max:180']);
    $offer=session('offer');
    if(!$offer||$offer['token']!==$r->input('token'))return redirect('/')->withErrors(['Please request a fresh quote.']);
    $ref=strtoupper($offer['token']);
    DB::transaction(function()use($offer,$contact,$ref){
        $q=$offer['q'];
        $fare=R::price($q);
        if($fare!==$offer['fare'])R::fail('The fare changed. Please calculate again.');
        DB::table('bookings')->insert($q+$contact+['reference'=>$ref,'snapshot'=>json_encode($fare,JSON_THROW_ON_ERROR),
            'status'=>'Pending','total'=>$fare['total_inr'],'created_at'=>now(),'updated_at'=>now()]);
    },3);
    session()->forget('offer');
    return redirect('/receipt/'.$ref);
})->middleware('throttle:6,1');
Route::get('/receipt/{ref}',function($ref){
    $booking=DB::table('bookings')->where('reference',$ref)->firstOrFail();
    return response()->view('review',['booking'=>$booking,'fare'=>json_decode($booking->snapshot,true)])
        ->header('Cache-Control','private, no-store')->header('Referrer-Policy','no-referrer');
});
Route::get('/login',fn()=>view('login'));
Route::post('/login',function(Request $r){
    $r->validate(['email'=>'required|email','password'=>'required|string']);
    $staff=DB::table('staff')->where('email',strtolower($r->email))->first();
    if(!$staff||!Hash::check($r->password,$staff->password))R::fail('Invalid staff credentials.');
    $r->session()->regenerate();
    session(['staff'=>$staff->id,'stamp'=>hash('sha256',$staff->password)]);
    return redirect('/admin');
})->middleware('throttle:5,1');
Route::post('/logout',function(Request $r){
    $r->session()->invalidate();$r->session()->regenerateToken();return redirect('/');
});
require __DIR__.'/staff.php';
