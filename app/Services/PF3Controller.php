<?php

namespace App\Services;

use App\Models\FractionStage;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use App\Events\PumpCommand;
use App\Events\JacobianUpdate;

class PF3Controller
{
    protected FractionStage $stage;
    protected string $slot;

    public function __construct()
    {
        $this->stage = FractionStage::whereSlug('pf3')->firstOrFail();
        $this->slot = $this->stage->device_slot;
    }

    public function tick(Collection $vec): void
    {
        $cmd = $this->evaluate($vec);
        if ($cmd) PumpCommand::dispatch($cmd);
    }

    protected function evaluate(Collection $v): array
    {
        $alp  = $v['alb_purity']     ?? null;
        $igg  = $v['igg_loss']       ?? null;
        $prec = $v['precip_percent'] ?? null;
        $pH   = $v['pH_pf3']         ?? null;
        $tmp  = $v['tmp_pf3']        ?? null;
        $hard = collect($this->stage->hard_limits);
        $mu   = collect($this->stage->mu_band);

        if (
            ($alp !== null && $alp < $hard['alb_purity'][0]) ||
            ($tmp !== null && $tmp > $hard['tmp_pf3'][1]) ||
            ($pH  !== null && $pH  > $hard['pH_pf3'][1]) ||
            ($alp === null || $tmp === null)
        ) {
            return [ $this->slot => ['state'=>'bypass'] ];
        }

        $cmd = [];

        if ($prec !== null) {
            if ($prec < $mu['precip_percent'][0]) $cmd[$this->slot]['precip_flow'] = 'up';
            if ($prec > $mu['precip_percent'][1]) $cmd[$this->slot]['precip_flow'] = 'down';
        }

        if ($alp !== null && $alp < $mu['alb_purity'][0]) $cmd[$this->slot]['split_ratio'] = '+0.03';
        if ($igg !== null && $igg > $mu['igg_loss'][1])   $cmd[$this->slot]['split_ratio'] = '-0.03';

        if ($alp !== null) {
            $err = $alp - 94;
            $split = Cache::get('split_pf3', 0.60) - 0.02 * $err;
            $split = max(0.40, min(0.80, $split));
            $cmd[$this->slot]['split_ratio'] = $split;
            Cache::put('split_pf3', $split);
        }

        if (
            $alp !== null && $igg !== null &&
            $alp >= $mu['alb_purity'][0] && $alp <= $mu['alb_purity'][1] &&
            $igg <= $mu['igg_loss'][1] &&
            $this->probeDue()
        ) {
            $probe = (random_int(0,1) ? 1 : -1) * 0.01;
            $newSplit = ($cmd[$this->slot]['split_ratio'] ?? Cache::get('split_pf3')) + $probe;
            $newSplit = max(0.40, min(0.80, $newSplit));
            $cmd[$this->slot]['split_ratio'] = $newSplit;
            JacobianUpdate::dispatch([
                'var' => 'alb_purity',
                'input' => "$this->slot.split_ratio",
                'dx' => $alp - Cache::get('alp_prev', $alp),
                'du' => $probe
            ]);
        }

        Cache::put('alp_prev', $alp);
        return $cmd;
    }

    protected function probeDue(): bool
    {
        $last = Cache::get('pf3_probe_ts', 0);
        if (now()->diffInMinutes($last) >= 20) {
            Cache::put('pf3_probe_ts', now());
            return true;
        }
        return false;
    }
}
