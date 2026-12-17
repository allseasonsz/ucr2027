<?php
namespace App\Services;

use DateTimeImmutable;
use DateTimeZone;
use DomainException;

final class UcrFare
{
    private static function date(string $s): DateTimeImmutable
    {
        $d = DateTimeImmutable::createFromFormat('!Y-m-d', $s, new DateTimeZone('Asia/Kolkata'));
        if (!$d || $d->format('Y-m-d') !== $s) throw new DomainException('Invalid date. Use YYYY-MM-DD.');
        return $d;
    }

    public function quote(array $plans, string $type, string $vehicle, string $route, string $start, string $end): array
    {
        if (!in_array($type, ['round_trip','uttarakhand_tour'], true) || trim($vehicle)==='' || trim($route)==='')
            throw new DomainException('Choose a supported service, vehicle and itinerary.');
        $first = self::date($start);
        $last = self::date($end);
        if ($last < $first || ($type==='uttarakhand_tour' && $first==$last))
            throw new DomainException('Check dates. Tours require at least two calendar days.');
        $days = [];
        $total = 0;
        for ($d=$first; $d <= $last; $d=$d->modify('+1 day')) {
            $key = $d->format('Y-m-d');
            $match = null;
            foreach ($plans as $p) {
                if (($p['approved']??false)!==true || ($p['type']??null)!==$type ||
                    ($p['vehicle']??null)!==$vehicle || ($p['route']??null)!==$route) continue;
                $from=self::date($p['from']??'');
                $to=self::date($p['to']??'');
                if ($from>$to) throw new DomainException('Reversed season dates.');
                if ($d<$from || $d>$to) continue;
                if ($match!==null) throw new DomainException("Overlapping tariffs on $key");
                $match=$p;
            }
            if (!$match) throw new DomainException("No approved tariff on $key");
            $rate=$match['daily_inr']??null;
            if (!is_int($rate) || $rate<=0 || $rate>PHP_INT_MAX-$total || !is_string($match['season']??null) || trim($match['season'])==='')
                throw new DomainException('Invalid daily price or season.');
            $total+=$rate;
            $days[]=['date'=>$key,'season'=>$match['season'],'inr'=>$rate];
        }
        return compact('type','vehicle','route','days')+['total_inr'=>$total];
    }
}
