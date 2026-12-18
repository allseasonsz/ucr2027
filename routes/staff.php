<?php
use Illuminate\Support\Facades\{Route,DB};
use Illuminate\Http\Request;
use App\Services\Reservations as R;

$staff=function(){
    $hash=DB::table('staff')->where('id',session('staff'))->value('password');
    return $hash && hash_equals(hash('sha256',$hash),session('stamp',''));
};
$fields=[
 'places'=>['name'=>'required|string|max:80|unique:places,name'],
 'cars'=>['name'=>'required|string|max:90','photo'=>'nullable|url:https|max:250','seats'=>'required|integer|between:1,80','units'=>'required|integer|between:0,500','active'=>'required|boolean'],
 'trips'=>['name'=>'required|string|max:180','pickup'=>'required|integer|exists:places,id','dropoff'=>'required|integer|exists:places,id','type'=>'required|in:round_trip,uttarakhand_tour','active'=>'required|boolean'],
 'rates'=>['trip'=>'required|integer|exists:trips,id','car'=>'required|integer|exists:cars,id','starts'=>'required|date_format:Y-m-d','ends'=>'required|date_format:Y-m-d|after_or_equal:starts','season'=>'required|string|max:70','daily'=>'required|integer|between:1,1000000','active'=>'required|boolean']
];
Route::get('/admin',function(Request $r)use($staff,$fields){
    if(!$staff())return redirect('/login');
    $tab=$r->query('tab','bookings');
    abort_unless($tab==='bookings'||isset($fields[$tab]),404);
    $editing=$r->integer('edit');
    $edit=$editing && $tab!=='bookings'?DB::table($tab)->find($editing):null;
    $query=DB::table($tab)->orderByDesc('id');
    if($tab==='bookings'&&$r->filled('search')){
        $term='%'.$r->string('search')->toString().'%';
        $query->where('customer','like',$term)->orWhere('phone','like',$term)->orWhere('reference','like',$term);
    }
    $stats=DB::table('bookings')->selectRaw('status,count(*) as n')->groupBy('status')->pluck('n','status');
    $rows=$query->paginate(25)->withQueryString();
    $places=DB::table('places')->pluck('name','id');
    $cars=DB::table('cars')->pluck('name','id');
    $trips=DB::table('trips')->get()->mapWithKeys(fn($t)=>[$t->id=>R::itinerary($t).' / '.str_replace('_',' ',$t->type)]);
    return response()->view('admin',compact('tab','edit','fields','rows','stats','places','cars','trips'))->header('Cache-Control','private, no-store');
});
Route::post('/admin/{tab}',function(Request $r,string $tab)use($staff,$fields){
    abort_unless($staff(),403);
    $id=$r->integer('id');
    if($tab==='bookings'){
        $r->validate(['status'=>'required|in:Confirmed,Cancelled']);
        $allowed=$r->status==='Confirmed'?['Pending']:['Pending','Confirmed'];
        if(!DB::table('bookings')->where('id',$id)->whereIn('status',$allowed)->update(['status'=>$r->status,'updated_at'=>now()]))R::fail('Booking already changed.');
    }else{
        abort_unless(isset($fields[$tab]),404);
        if($id && $tab==='places')$fields[$tab]['name'].=','.$id;
        $data=$r->validate($fields[$tab]);
        DB::transaction(function()use($tab,$id,$data){
            if($tab==='rates'){
                DB::table('cars')->where('id',$data['car'])->lockForUpdate()->firstOrFail();
                if($data['active'] && DB::table('rates')->where('id','!=',$id)->where(['car'=>$data['car'],'trip'=>$data['trip'],'active'=>1])
                    ->where('starts','<=',$data['ends'])->where('ends','>=',$data['starts'])->lockForUpdate()->first())
                    R::fail('An active rate already covers part of this period.');
            }
            if($tab==='trips' && $data['type']==='round_trip' && $data['pickup']!=$data['dropoff'])R::fail('Round trips must return to the pickup location.');
            if($id){
                $old=DB::table($tab)->where('id',$id)->lockForUpdate()->firstOrFail();
                if($tab==='cars' && $data['units']<$old->units && R::occupied($id,date('Y-m-d'),'9999-12-31')>$data['units'])R::fail('Existing bookings require more vehicles.');
                DB::table($tab)->where('id',$id)->update($data);
            }else DB::table($tab)->insert($data);
        },3);
    }
    return redirect('/admin?tab='.$tab)->with('saved','Changes saved.');
});
