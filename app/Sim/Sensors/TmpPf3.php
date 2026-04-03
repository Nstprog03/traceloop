<?php

namespace App\Sim\Sensors;

use App\Sim\SensorContracts\Simulatable;
use App\Sim\SensorContracts\ProportionalDose;
use App\Models\Intervention;
use App\Models\SensorSetting;
use Carbon\Carbon;

class TmpPf3 implements Simulatable
{
    use ProportionalDose;

    private float $value = 2.0;
    private float $trendDir = 1;

    private array $band = ['min' => 1.0, 'max' => 3.0];
    private float $deviMag = 1.2;
    private float $stepPct = 0.02;

    public function slug(): string { return 'tmp_pf3'; }
    public function value(): float { return $this->value; }

    public function __construct()
    {
        $this->loadSettings();
    }

    private function loadSettings(): void
    {
        $settings = SensorSetting::firstOrCreate(
            ['sensor_slug' => $this->slug()],
            ['config' => $this->getDefaultSettings()]
        )->config;

        $this->band = ['min' => $settings['min'], 'max' => $settings['max']];
        $this->deviMag = $settings['deviMag'];
        $this->stepPct = $settings['stepPct'];
    }

    private function getDefaultSettings(): array
    {
        return [
            'min' =>  1.0,
            'max' => 3.0,
            'deviMag' => 1.2,
            'stepPct' =>  0.02
        ];
    }



    public function tick(): void
    {
        $range = $this->band['max'] - $this->band['min'];
        $this->value += $this->trendDir * ($this->stepPct * $range);
        if (rand(0, 50) === 0) $this->trendDir *= -1;
    }

    public function maybeDose($batchId): ?float
    {
        $warnBand = 0.10 * ($this->band['max'] - $this->band['min']);
        $warnHi = $this->band['max'] - $warnBand;
        $warnLo = $this->band['min'] + $warnBand;
        $breach = $this->value > $this->band['max'] || $this->value < $this->band['min'];

        if (($this->value > $warnHi || $this->value < $warnLo) || $breach) {
            $err = $this->value > $this->band['max']
                ? $this->value - $this->band['max']
                : ($this->value < $this->band['min']
                    ? $this->band['min'] - $this->value
                    : max($this->value - $warnHi, $warnLo - $this->value));

            $scale = $breach ? 1.0 : 0.4;
            $dose = $this->proportionalDose($err, $this->deviMag, $scale);

            Intervention::updateOrCreate(
                ['timestamp' => Carbon::now()->floorSecond(), 'stage_slug' => 'pf3','betch_id' => $batchId],
                ['dosage' => $dose]
            );

            $dir = $this->value >= 2.0 ? -1 : 1;
            $this->value += $dir * $dose * ($breach ? 0.75 : 0.5);

            return $dose;
        }

        return null;
    }
}
