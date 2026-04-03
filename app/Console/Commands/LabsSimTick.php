<?php

namespace App\Console\Commands;

use App\Models\LabReading;
use App\Models\Patient;
use Carbon\CarbonImmutable;
use Illuminate\Console\Command;
use App\Services\ConflictFinder;

class LabsSimTick extends Command
{
    protected $signature = 'labs:tick {--patientId=} {--burst=1 : generate N samples per due check (for catch-up)}';
    protected $description = 'Generate synthetic lab readings at configured intervals';

    public function handle(): int
    {
        $patientId = $this->option('patientId') ?? 'demo-patient-uuid';
        $patient   = Patient::where('id', $patientId)->first();

        $cfg = config('lab_sim');
        $now = CarbonImmutable::now();

        foreach ($cfg['panels'] as $panel) {
            $name         = $panel['name'];
            $unit         = $panel['unit'] ?? null;
            $intervalMin  = (int) $panel['interval_min'];
            $refMin       = (float) $panel['ref_min'];
            $refMax       = (float) $panel['ref_max'];
            $precision    = $panel['precision'] ?? 1;

            // find most recent reading for this patient+analyte
            $last = LabReading::where('patient_id', $patient->id)
                ->where('name', $name)
                ->where('is_aging', 0)
                ->orderByDesc('measured_at')
                ->first();

            $nextDueAt = $last
                ? CarbonImmutable::parse($last->measured_at)->addMinutes($intervalMin)
                : $now->subMinutes($intervalMin); // force immediate first reading
            $isAging = 0;
            if ($now->lt($nextDueAt)) {
                $isAging = 1;
                // $this->line("⏭️  {$name} not due yet (next: {$nextDueAt->toDateTimeString()})");
                // continue;
            }

            // how many samples to create (1 per interval elapsed, up to --burst)
            $elapsedMin = $last ? $last->measured_at->diffInMinutes($now) : $intervalMin;
            $samples    = max(1, (int) floor($elapsedMin / $intervalMin));
            // $samples    = min($samples, (int) $this->option('burst'));

            // value will wander a little around previous value, but kept in soft bounds
            $softMin = $refMin * (1 - ($cfg['soft_min_buffer_pct'] ?? 0));
            $softMax = $refMax * (1 + ($cfg['soft_max_buffer_pct'] ?? 0));

            $prevValue = $last?->value ?? $this->randInRange($refMin, $refMax, $precision);

            for ($i = 1; $i >= 1; $i--) {
                $ts = $now->subMinutes(($i - 1) * $intervalMin);

                // small random walk
                $step = $this->randInRange(-($refMax-$refMin) * 0.05, ($refMax-$refMin) * 0.05, $precision + 1);
                $value = round($prevValue + $step, $precision);

                // clamp to soft min/max; if still out, reset to center in-range
                if ($value < $softMin || $value > $softMax) {
                    $value = $this->randInRange($refMin, $refMax, $precision);
                }
                if($isAging){
                    $value = $prevValue;
                }
                $conflictFinder = new ConflictFinder();
                $reading = LabReading::create([
                    'patient_id'      => $patient->id,
                    'name'            => $name,
                    'value'           => $value,
                    'unit'            => $unit,
                    'reference_range' => sprintf('%s-%s', $refMin, $refMax),
                    'pct_of_ref'      => $this->sensorPct($name,(float)$value,(float) $refMax,(float) $refMin),
                    'measured_at'     => $now,
                    'is_aging'      => $isAging
                ]);
                $id = $reading->id;
                $conflictFinder->detectRealtime(
                    ['name' => $name, 'value' => $value, 'id' => null,'lab_reading_id'=>$id],
                    null
                );
                

                $prevValue = $value;
                $this->info("✅ {$name}: {$value} {$unit} @ {$ts->toDateTimeString()}");
            }
        }

        return Command::SUCCESS;
    }

    public function sensorPct(string $key, float $value, float $hi, float $lo): float
    {
        return (($value - $lo) / max(1e-6, $hi - $lo)) * 100;
    }

    private function randInRange(float $min, float $max, int $precision = 1): float
    {
        // uniform; feel free to swap for gaussian if you want more central clustering
        $val = $min + mt_rand() / mt_getrandmax() * ($max - $min);
        $p   = max(0, $precision);
        return round($val, $p);
    }
}
