<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\BetchModel;
use App\Models\Stage;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class AdvanceBatchStage extends Command
{
    protected $signature = 'batch:advance-stage';
    protected $description = 'Advance Qualified batches through stages based on duration';

    public function handle()
    {
        Log::info("Running");
        $qualifiedBatches = BetchModel::where('type', 'Qualified')->get();
        $allStages = Stage::orderBy('id')->get()->values();  // 👈 force zero-based index
        $stageSlugs = $allStages->pluck('stage_name')->toArray();

        foreach ($qualifiedBatches as $batch) {
            $currentStageSlug = $batch->stage;
            $currentIndex = array_search($currentStageSlug, $stageSlugs);

            if ($currentIndex === false) {
                // Not in any stage yet → assign first stage
                $nextStage = $allStages->first();
                $this->advance($batch, $nextStage);
                continue;
            }

            $currentStage = $allStages->get($currentIndex);
            $durationMinutes = $currentStage->duration_hours * 60 + $currentStage->duration_minutes;

            $lastUpdated = Carbon::parse($batch->updated_at);

            if (now()->diffInMinutes($lastUpdated) >= $durationMinutes) {
                $nextStage = $allStages->get($currentIndex + 1);
                if ($nextStage) {
                    $this->advance($batch, $nextStage);
                }
            }
        }
    }

    protected function advance(BetchModel $batch, Stage $nextStage): void
    {
        DB::transaction(function () use ($batch, $nextStage) {
            $oldStage       = $batch->stage;
            $batch->stage   = $nextStage->stage_name;
            $batch->updated_at = now();
            $batch->save();

            \App\Models\StageLog::create([
                'batch_id'   => $batch->id,
                'betch_id'   => $batch->betch_id,
                'from_stage' => $oldStage,
                'to_stage'   => $nextStage->stage_name,
                'changed_at' => now(),
            ]);

            $this->info("Batch #{$batch->id} → '{$nextStage->stage_name}'");
        });
        Log::info("Started {$nextStage->stage_name}");

        /* ──────────────── *after* commit: start simulation ─────────────── */
        $this->startSimulationIfNeeded($batch->fresh());   // make sure we have latest stage value
    }

    /**
     * Launch the correct sim:* command (background) if the stage needs sensors
     */
    protected function startSimulationIfNeeded(BetchModel $batch): void
    {
        /* Only launch if simulation flag is ON */

        $simCmd = match ($batch->stage) {
            'chromatographic-fractionation' => 'sim:run-pf3',
            'viral-inactivation'            => 'sim:run-s3',
            'polishing'                     => 'sim:run-s4',
            default                         => null,
        };

        if (!$simCmd) {
            return;             // stage has no sensors
        }

        $logFile = storage_path("logs/{$simCmd}-{$batch->id}.log");
        $cmd     = "nohup php artisan {$simCmd} {$batch->id} --interval=5 "
                 . "> {$logFile} 2>&1 &";

        exec($cmd);             // launches detached process
        Log::info("Started {$simCmd} for batch {$batch->id}", ['cmd' => $cmd]);
    }
}
