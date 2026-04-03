<?php

namespace App\Sim\SensorContracts;

interface Simulatable
{
    public function slug(): string;
    public function value(): float;
    public function tick(): void;
    public function maybeDose(?int $batchId): ?float;
}