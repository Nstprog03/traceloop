<?php

namespace App\Services;

class GraphBuilder
{
    public static function riskCutoff(): float
    {
        return (float) config('traceloop.risk_cutoff', 0.30);
    }
}
