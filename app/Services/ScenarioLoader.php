<?php

namespace App\Services;

use Symfony\Component\Yaml\Yaml;
use Carbon\Carbon;

class ScenarioLoader
{
    private array $config;
    private Carbon $start;
    private ?int $seed;

    public function __construct(string $path, ?int $seed = null)
    {
        $this->config = Yaml::parseFile($path);
        $this->start  = Carbon::now();

        // optional reproducibility: pass a seed to the ctor
        $this->seed = $seed;
        if ($seed !== null) {
            mt_srand($seed);
        }
    }

    /** get baseline */
    public function baseline(): array
    {
        // expected YAML:
        // baseline:
        //   HR:   { mean: 70, sd: 5 }
        //   SPO2: { mean: 98, sd: 1 }
        return $this->config['baseline'] ?? [];
    }

    /** compute reading at current time according to events[] and add noise */
    public function current(): array
    {
        $elapsedSec = $this->start->diffInSeconds(Carbon::now());

        // initialize means and sds from baseline
        $means = [];
        $sds   = [];
        foreach ($this->baseline() as $name => $v) {
            $means[$name] = $v['mean'] ?? (is_numeric($v) ? (float)$v : 0.0);
            $sds[$name]   = $v['sd']   ?? ($v['sigma'] ?? 0.0); // 0 => no noise
        }

        // apply events to the means
        foreach ($this->config['events'] ?? [] as $evt) {
            $atSec = $this->parseTimeToSeconds($evt['at'] ?? '0s');
            if ($elapsedSec < $atSec) continue;

            foreach (($evt['change'] ?? []) as $k => $delta) {
                if (array_key_exists($k, $means)) $means[$k] += (float)$delta;
            }
            foreach (($evt['plateau'] ?? []) as $k => $val) {
                $means[$k] = (float)$val;
            }
        }

        // add random jitter AFTER events so sd applies to final value
        $labs = [];
        foreach ($means as $k => $m) {
            $sd = (float)($sds[$k] ?? 0.0);
            $labs[$k] = $sd > 0 ? $m + $this->randNormal(0.0, $sd) : $m;
        }

        return $labs;
    }

    private function parseTimeToSeconds(string $str): int
    {
        // supports "2h", "30m", "1h30m", "45s" (any subset)
        $h = $m = $s = 0;
        if (preg_match('/^(?:(\d+)h)?(?:(\d+)m)?(?:(\d+)s)?$/i', trim($str), $mm)) {
            $h = (int)($mm[1] ?? 0);
            $m = (int)($mm[2] ?? 0);
            $s = (int)($mm[3] ?? 0);
        }
        return $h * 3600 + $m * 60 + $s;
    }

    /** Gaussian noise via Box–Muller */
    private function randNormal(float $mean, float $sd): float
    {
        // u in (0,1]; avoid log(0)
        $u = 1.0 - mt_rand() / (mt_getrandmax() + 1);
        $v = mt_rand() / mt_getrandmax();
        $z = sqrt(-2.0 * log($u)) * cos(2.0 * M_PI * $v);
        return $mean + $sd * $z;
    }
}
