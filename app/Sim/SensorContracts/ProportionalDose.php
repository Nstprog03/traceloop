<?php

namespace App\Sim\SensorContracts;

trait ProportionalDose
{
    protected function proportionalDose(
        float $err,
        float $mag,
        float $scale = 1.0
    ): float {
        $k   = 0.25 / (0.2 * $mag);
        $min = round(0.05 * $mag, 3);
        return round(max($min, min(10, $k * $err * $scale)), 3);
    }
}