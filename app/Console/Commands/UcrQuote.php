<?php
namespace App\Console\Commands;
use Illuminate\Console\Command;
use App\Services\UcrFare;

final class UcrQuote extends Command
{
    protected $signature='ucr:quote {type} {vehicle} {route} {start} {end}';
    protected $description='Calculate vehicle hire from approved seasonal tariffs';
    public function handle(UcrFare $fare): int
    {
        $file=storage_path('app/private/ucr-rates.json');
        if (!is_readable($file)) {
            $this->error('Missing private tariff file.');
            return 1;
        }
        try {
            $plans=json_decode(file_get_contents($file),true,512,JSON_THROW_ON_ERROR);
            if (!is_array($plans) || !array_is_list($plans)) throw new \DomainException('Expected a tariff list.');
            $result=$fare->quote($plans,$this->argument('type'),$this->argument('vehicle'),$this->argument('route'),$this->argument('start'),$this->argument('end'));
            $this->table(['Travel date','Season','INR'],$result['days']);
            $this->info('Vehicle hire INR '.$result['total_inr']);
            return 0;
        } catch (\DomainException|\JsonException|\TypeError $e) {
            $this->error($e->getMessage());
            return 1;
        }
    }
}
