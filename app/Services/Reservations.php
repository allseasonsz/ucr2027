<?php
namespace App\Services;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
class Reservations
{
    public static function fail(string $message): never
    {
        throw ValidationException::withMessages(['trip'=>$message]);
    }

    public static function itinerary($t):string
    {
        $places = DB::table('places')->pluck('name','id');
        return $places[$t->pickup].' → '.$t->name.' → '.$places[$t->dropoff];
    }

    public static function occupied(int $car,string $start,string $end):int
    {
        $usage=[];
        $rows=DB::table('bookings')->where('car',$car)->where('status','!=','Cancelled')
            ->where('starts','<=',$end)->where('ends','>=',$start)->lockForUpdate()->get();
        foreach($rows as $b){
            for($day=max($start,$b->starts);$day<=min($end,$b->ends);$day=date('Y-m-d',strtotime($day.' +1 day')))
                $usage[$day]=($usage[$day]??0)+1;
        }
        return max([0,...array_values($usage)]);
    }

    public static function price(array $q):array
    {
        $car=DB::table('cars')->where('active',1)->where('id',$q['car'])->lockForUpdate()->first();
        $trip=DB::table('trips')->where('active',1)->where('id',$q['trip'])->lockForUpdate()->first();
        if(!$car||!$trip||$q['guests']>$car->seats||$q['starts']<date('Y-m-d'))
            self::fail('Check your dates, route and vehicle capacity.');
        if(self::occupied($car->id,$q['starts'],$q['ends']) >= $car->units)
            self::fail('Vehicle unavailable for these dates. Try another vehicle.');
        $plans=[];
        foreach(DB::table('rates')->where(['car'=>$car->id,'trip'=>$trip->id,'active'=>1])->lockForUpdate()->get() as $r)
            $plans[]=['approved'=>true,'type'=>$trip->type,'vehicle'=>$car->name,'route'=>self::itinerary($trip),
                'from'=>$r->starts,'to'=>$r->ends,'daily_inr'=>(int)$r->daily,'season'=>$r->season];
        try {
            return (new UcrFare)->quote($plans,$trip->type,$car->name,self::itinerary($trip),$q['starts'],$q['ends']);
        } catch(\DomainException $e){self::fail($e->getMessage());}
    }
}
