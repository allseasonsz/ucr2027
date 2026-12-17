<?php
require __DIR__.'/../app/Services/UcrFare.php';
$engine=new App\Services\UcrFare;
$a=['type'=>'round_trip','vehicle'=>'demo','route'=>'loop','approved'=>true,'from'=>'2027-05-01','to'=>'2027-05-31','daily_inr'=>3000,'season'=>'A'];
$b=array_replace($a,['from'=>'2027-06-01','to'=>'2027-06-30','daily_inr'=>4000,'season'=>'B']);
$t='uttarakhand_tour';
$count=0;
function checkFare($plans,$start,$end,$expected,$type='round_trip'){
 global $engine,$count;
 try {$actual=$engine->quote($plans,$type,'demo','loop',$start,$end)['total_inr'];}
 catch(DomainException $e){$actual=null;}
 if($actual!==$expected) throw new Exception('Failure in case '.($count+1));
 $count++;
}
$x='2027-05-31'; $y='2027-06-01';
checkFare([$a],$x,$x,3000);
checkFare([$a,$b],$x,$y,7000);
checkFare([$a,$b],$x,'2027-06-02',11000);
checkFare([$a],$x,$y,null);
checkFare([$a,$a],$x,$x,null);
checkFare([$a],$y,$x,null);
checkFare([$a],'2027-05-32',$y,null);
checkFare([$a],$x,$x,null,'one_way');
foreach(['vehicle'=>'x','route'=>'x','approved'=>false,'daily_inr'=>-1] as $k=>$v) checkFare([array_replace($a,[$k=>$v])],$x,$x,null);
$a['type']=$b['type']=$t;
checkFare([$a],$x,$x,null,$t);
checkFare([$a,$b],$x,$y,7000,$t);
echo PHP_VERSION." - $count checks passed\n";
