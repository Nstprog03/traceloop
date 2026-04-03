<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

use App\Models\BetchModel;
use App\Models\Stage;                // master stage sequence table
use App\Models\StageLog;             // audit trail

/* stage data models */
use App\Models\Stages\PlasmaThawingPreTreatment;
use App\Models\Stages\ChromatographicFractionation;
use App\Models\Stages\ViralInactivation;
use App\Models\Stages\ConcentrationDiafiltration;
use App\Models\Stages\IonExchangePurification;
use App\Models\Stages\Polishing;
use App\Models\Stages\Formulation;
use App\Models\Stages\SterileFiltration;
use App\Models\Stages\FillFinishPackaging;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Artisan;
class StageController extends Controller
{
    /**
     * Map stage slug → ['model' => Model::class, 'fields' => [formField => dbColumn, ...], 'rules' => [...]]
     * Adjust the formField keys to match your Blade inputs.
     */
    protected array $map = [
        'plasma-thawing-&-pre-treatment' => [
            'model'  => PlasmaThawingPreTreatment::class,
            'fields' => [
                'thaw_duration_min'  => 'thaw_duration_min',
                'post_thaw_volume_ml'  => 'post_thaw_volume_ml',
                'notes'        => 'notes',
            ],
            'rules'  => [
                'thaw_duration_min'  => ['nullable','numeric'],
                'post_thaw_volume_ml'  => ['nullable','string','max:50'],
                'notes'        => ['nullable','string'],
            ],
        ],
        'chromatographic-fractionation' => [
            'model'  => ChromatographicFractionation::class,
            'fields' => [
                'uv_reading'       => 'uv_reading',
                'ph'  => 'ph',
                'yield_value'  => 'yield_value',
                'notes'               => 'notes',
            ],
            'rules'  => [
                'uv_reading'       => ['nullable','numeric'],
                'ph'  => ['nullable','numeric'],
                'yield_value'  => ['nullable','numeric'],
                'notes'               => ['nullable','string'],
            ],
        ],
        'viral-inactivation' => [
            'model'  => ViralInactivation::class,
            'fields' => [
                'yield_value'    => 'yield_value',
                'temperature' => 'temperature',
                'duration_min' => 'duration_min',
                'ph' => 'ph',
                'notes'              => 'notes',
            ],
            'rules'  => [
                'yield_value'    => ['nullable','numeric'],
                'duration_min'    => ['nullable','integer'],
                'ph'    => ['nullable','numeric'],
                'temperature' => ['nullable','numeric'],
                'notes'              => ['nullable','string'],
            ],
        ],
        'concentration-&-diafiltration' => [
            'model'  => ConcentrationDiafiltration::class,
            'fields' => [
                'process_duration_min'     => 'process_duration_min',
                'membrane_pressure_bar'  => 'membrane_pressure_bar',
                'final_volume_ml'  => 'final_volume_ml',
                'initial_volume_ml'  => 'initial_volume_ml',
                'notes'         => 'notes',
            ],
            'rules'  => [
                'process_duration_min'     => ['nullable','numeric'],
                'membrane_pressure_bar'  => ['nullable','numeric'],
                'final_volume_ml'  => ['nullable','numeric'],
                'initial_volume_ml'  => ['nullable','numeric'],
                'notes'         => ['nullable','string'],
            ],
        ],
        'ion-exchange-purification' => [
            'model'  => IonExchangePurification::class,
            'fields' => [
                'yield_value'         => 'yield_value',
                'gradient_conditions' => 'gradient_conditions',
                'notes'              => 'notes',
            ],
            'rules'  => [
                'yield_value'         => ['nullable','string','max:40'],
                'gradient_conditions' => ['nullable','numeric'],
                'notes'              => ['nullable','string'],
            ],
        ],
        'polishing' => [
            'model'  => Polishing::class,
            'fields' => [
                'yield_value' => 'yield_value',
                'method' => 'method',
                'ph' => 'ph',
                'notes'                 => 'notes',
            ],
            'rules'  => [
                'method' => ['nullable','string'],
                'ph' => ['nullable','numeric'],
                'yield_value' => ['nullable','numeric'],
                'notes'                 => ['nullable','string'],
            ],
        ],
        'formulation' => [
            'model'  => Formulation::class,
            'fields' => [
                'final_concentration'   => 'final_concentration',
                'stabilizers' => 'stabilizers',
                'formulation_details' => 'formulation_details',
                'notes'             => 'notes',
            ],
            'rules'  => [
                'final_concentration'   => ['nullable','numeric'],
                'stabilizers'             => ['nullable','string'],
                'formulation_details'             => ['nullable','string'],
                'notes'             => ['nullable','string'],
            ],
        ],
        'sterile-filtration' => [
            'model'  => SterileFiltration::class,
            'fields' => [
                'filter_integrity'   => 'filter_integrity',
                'endotoxin_level' => 'endotoxin_level',
                'filtration_duration_min' => 'filtration_duration_min',
                'notes'        => 'notes',
            ],
            'rules'  => [
                'filter_integrity'   => ['nullable','string','max:40'],
                'endotoxin_level' => ['nullable','numeric'],
                'filtration_duration_min' => ['nullable','numeric'],
                'notes'        => ['nullable','string'],
            ],
        ],
        'fill-finish-&-packaging' => [
            'model'  => FillFinishPackaging::class,
            'fields' => [
                'vial_count'   => 'vial_count',
                'fill_volume_ml' => 'fill_volume_ml',
                'packaging_status' => 'packaging_status',
                'notes'          => 'notes',
            ],
            'rules'  => [
                'vial_count'   => ['nullable','integer'],
                'fill_volume_ml' => ['nullable','numeric'],
                'packaging_status'          => ['nullable','string'],
                'notes'          => ['nullable','string'],
            ],
        ],
    ];
     protected array $mapscreen = [
        'plasma-thawing-&-pre-treatment' => PlasmaThawingPreTreatment::class,
        'chromatographic-fractionation'  => ChromatographicFractionation::class,
        'viral-inactivation'             => ViralInactivation::class,
        'concentration-&-diafiltration'  => ConcentrationDiafiltration::class,
        'ion-exchange-purification'      => IonExchangePurification::class,
        'polishing'                      => Polishing::class,
        'formulation'                    => Formulation::class,
        'sterile-filtration'             => SterileFiltration::class,
        'fill-finish-&-packaging'        => FillFinishPackaging::class,
    ];

    public function show(Request $req, int $id, string $stage)
    {
        abort_unless(isset($this->mapscreen[$stage]), 404);
        $batch   = BetchModel::findOrFail($id);
        // dd($id);
        $model   = $this->mapscreen[$stage];
        $row     = $model::where('batch_id', $batch->id)->first();  // may be null

        $view = "screening.$stage";
        abort_unless(view()->exists($view), 404);

        return view($view, compact('batch', 'row'));
    }

    /**
     * Store current stage data, mark complete, advance batch, seed next stage row.
     */
    public function store(Request $request, BetchModel $batch, $batchId, string $stage)
    {
        // normalize slug (just in case incoming is weird caps / spaces)
        $stage = strtolower(trim($stage));
        $batch   = BetchModel::findOrFail($batchId);
        // dd($stage);
        if (!isset($this->map[$stage])) {
            abort(404, "Unknown stage: $stage");
        }

        $cfg = $this->map[$stage];

        // validate only the fields this stage expects
        $validated = $request->validate($cfg['rules']);

        /* we ONLY fill the mapped subset to protect DB columns */
        $data = [];
        foreach ($cfg['fields'] as $formKey => $dbColumn) {
            if ($request->has($formKey)) {
                $data[$dbColumn] = $validated[$formKey] ?? null;
            }
        }

        /* atomic: update current, advance, open next */
        DB::transaction(function () use ($batch, $stage, $cfg, $data) {

            $now = Carbon::now();

            // 1. current stage row (create if first visit; else update)
            /** @var \Illuminate\Database\Eloquent\Model $modelClass */
            $modelClass = $cfg['model'];

            /** @var \Illuminate\Database\Eloquent\Model $row */
            $row = $modelClass::where('batch_id', $batch->id)->first();

            if (!$row) {
                // If no placeholder row exists (user skipped a stage etc), insert it
                $row = new $modelClass([
                    'batch_id'   => $batch->id,
                    'start_time' => $now,
                ]);
            }

            $row->fill($data);
            $row->end_time = $now;          // mark completed now
            $row->save();

        // 2. StageLog (optional but recommended)
        $allStages = Stage::orderBy('id')->get()->values();
        $stageSlugs = $allStages->pluck('stage_name')->toArray();
        $currentIndex = array_search($stage, $stageSlugs);
        $nextStage    = $allStages->get($currentIndex + 1);

        StageLog::create([
            'batch_id'   => $batch->id,
            'betch_id'   => $batch->betch_id,
            'from_stage' => $stage,
            'to_stage'   => $nextStage?->stage_name,
            'changed_at' => $now,
        ]);
        // $this->startSimulationForStage($batch->id,$nextStage?->stage_name);
        $this->stopSimulationForStage($batch->id,$stage);

        // 3. Advance batch
        if ($nextStage) {
            $batch->stage       = $nextStage->stage_name;
            $batch->updated_at  = $now;
            $batch->save();

            // 4. Insert placeholder row in next stage table
            $nextSlug    = $nextStage->stage_name;
            $nextModel   = $this->map[$nextSlug]['model'] ?? null;

            if ($nextModel) {
                $nextModel::firstOrCreate(
                    ['batch_id' => $batch->id],
                    ['batch_id' => $batch->id]
                );
            }
        }
        });

        return redirect()->back()->with('status', 'Stage saved & advanced.');
    }

    /**
     * Helper: get the slug of the next stage using the authoritative stages table.
     * Returns null if none (final stage).
     */
    protected function nextStageSlug(string $currentSlug): ?string
    {
        // We assume Stage table has an ordered sequence.
        // If it does not, change to 'id' sort or add an 'order' column.
        $stages = Stage::orderBy('id')->pluck('stage_name')->values();

        $i = $stages->search($currentSlug);
        if ($i === false) {
            return null;
        }

        return $stages[$i + 1] ?? null;
    }

    protected function startSimulationForStage(int $batchId, string $stage): void
    {
        $commands = [
           'chromatographic-fractionation' => 'sim:run-pf3',
            'viral-inactivation'            => 'sim:run-s3',
            'polishing'                     => 'sim:run-s4',
        ];

        if (!array_key_exists($stage, $commands)) return;
        $logFile = storage_path("logs/{$commands[$stage]}-{$batchId}.log");
        $artisonPath = base_path('artisan');
        $command = "nohup php {$artisonPath} {$commands[$stage]} {$batchId} --interval=5 > {$logFile} 2>&1 & echo $!";
        $pid = exec($command);

        // Store PID in cache with batch+stage combination
         Cache::put("sim_pid_{$stage}_{$batchId}", $pid);
    }
    protected function stopSimulationForStage(int $batchId, string $stage): void
    {
        $key = "sim_pid_{$stage}_{$batchId}";
        $pid = Cache::get($key);

        if ($pid) {
            exec("kill $pid");
            Cache::forget($key);
        }
    }
    public function startStage(Request $request, int $batch, string $stage)
    {
        $stage = strtolower(trim($stage));
        abort_unless(isset($this->map[$stage]), 404);

        $batch   = BetchModel::findOrFail($batch);
        $model   = $this->map[$stage]['model'];

        $row = $model::firstOrCreate(['batch_id' => $batch->id]);

        if (is_null($row->start_time)) {
            $row->start_time = Carbon::now();
            $row->save();

            // kick‑off simulation
            $this->startSimulationForStage($batch->id, $stage);
        }

        return response()->json(['ok' => true]);
    }
}
