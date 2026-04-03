<?php

namespace App\Http\Controllers;

use App\Models\Conflicts;
use App\Models\AckEvent;
use Symfony\Component\Process\Process;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\AckService;
use Illuminate\Validation\Rule;

class ConflictController extends Controller
{
	public function show(Request $request, int $id)
    {
        $offset = (int) $request->query('offset', 0);
        $lab_reading = $request->query('lab_reading');

        // Decide which relation to use
        $readingRelation = !empty($lab_reading) ? 'labReading' : 'sensorReading';

        // Eager load selected relation
        $with = $readingRelation . ':id,name,value,pct_of_ref,measured_at';

        if ($offset === 1) {
            $c = Conflicts::with($with)
                ->where('id', '>', $id)
                ->orderBy('id')
                ->first();

            if (!$c) {
                $c = Conflicts::with($with)
                    ->orderBy('id')
                    ->first();
            }

        } elseif ($offset === -1) {
            $c = Conflicts::with($with)
                ->where('id', '<', $id)
                ->orderByDesc('id')
                ->first();

            if (!$c) {
                $c = Conflicts::with($with)
                    ->orderByDesc('id')
                    ->first();
            }

        } else {
            $c = Conflicts::with($with)->find($id);

            if (!$c) {
                return response()->json(['message' => 'Conflicts not found.'], 404);
            }
        }

        // ---- normalize orders (unchanged) ----
        $orders = collect($c->orders ?? [])
            ->map(function ($raw) {
                if (isset($raw['action']) && is_array($raw['action'])) {
                    $raw = array_merge($raw, $raw['action']);
                    unset($raw['action']);
                }

                $therapy = $raw['therapy'] ?? $raw['pump'] ?? null;
                $therapy = is_string($therapy) ? trim($therapy) : $therapy;
                $therapy = preg_replace('/ pump$/i', '', $therapy ?? '');
                if (!$therapy || strcasecmp($therapy, 'UNKNOWN') === 0) {
                    $therapy = '';
                }

                $command = $raw['drug_guard_action'] ?? ($raw['halt'] ?? '');
                if ($command === '' && isset($raw['rate'])) {
                    $command = 'set rate → ' . $raw['rate'];
                }

                $intent = match (true) {
                    str_contains($command, 'halt'),
                    str_contains($command, 'stop') => 'halt',
                    str_contains($command, 'wean'),
                    str_contains($command, 'titrate') => 'wean',
                    str_contains($command, 'set rate') => 'set',
                    default => 'alarm',
                };

                return [
                    'therapy' => $therapy,
                    'layer'   => $raw['layer'] ?? '',
                    'rule'    => $raw['rule'] ?? '',
                    'intent'  => $intent,
                    'command' => $command,
                    'meta'    => $raw,
                ];
            })
            ->values()
            ->all();

        $acknowledged = DB::table('ack_events')
            ->where('event', 'ACK')
            // ->where('conflict_id', $c->id)
            ->get();

        // Pull the chosen reading instance dynamically
        $reading = $c->{$readingRelation} ?? null;

        return response()->json([
            'id'         => (int) $c->id,
            'scope'      => (string) ($c->scope ?? ''),
            'kind'       => (string) ($c->kind ?? 'sensor'),
            'severity'   => (string) ($c->severity ?? 'info'),
            'reason'     => (string) ($c->reason ?? ''),
            'resolution' => (string) ($c->resolution ?? ''),
            'orders'     => $orders,

            // Keep key name "sensor" for compatibility,
            // but data may come from labReading when lab_reading param is present.
            'sensor'     => $reading ? [
                'id'          => (int) $reading->id,
                'name'        => (string) $reading->name,
                'value'       => (float)  $reading->value,
                'pct_of_ref'  => $reading->pct_of_ref !== null ? (float) $reading->pct_of_ref : null,
                'measured_at' => optional($reading->measured_at)->toIso8601String(),
                'source'      => $readingRelation, // helpful hint for frontend/debug
            ] : null,

            'ack_events' => $acknowledged,
            'created_at' => optional($c->created_at)->toIso8601String(),
            'updated_at' => optional($c->updated_at)->toIso8601String(),
        ]);
    }

    public function restart(Request $request)
    {
        $yaml = $request->input('yaml');
        if (!$yaml) {
            return back()->with('error', 'Please select a scenario YAML file.');
        }

        $yamlPath = storage_path('scenarios/' . $yaml);
        if (!is_file($yamlPath)) {
            return back()->with('error', "Scenario not found: {$yaml}");
        }

        $artisan = base_path('artisan');
        $logPath = storage_path('logs/therapy.log');
        $pidFile = storage_path('app/therapy.pid');

        $phpCli = rtrim(PHP_BINDIR, '/').'/php';
        if (!is_file($phpCli)) $phpCli = 'php';

        // --- STOP OLD ---
        if (is_file($pidFile)) {
            $oldPid = (int)trim(@file_get_contents($pidFile));
            if ($oldPid > 0) {
                // Try TERM; if it won't die in 5s, KILL
                Process::fromShellCommandline("kill -TERM {$oldPid}")->run();
                $waited = 0;
                while ($waited < 50) { // 50 * 100ms = 5s
                    $chk = Process::fromShellCommandline("ps -p {$oldPid} -o pid=");
                    $chk->run();
                    if (trim($chk->getOutput()) === '') break;
                    usleep(100_000);
                    $waited++;
                }
                if ($waited >= 50) {
                    Process::fromShellCommandline("kill -KILL {$oldPid}")->run();
                }
            }
            @unlink($pidFile);
        }
        
        // Ensure log directory exists
        @mkdir(dirname($logPath), 0775, true);
        
        // --- START NEW (detached) ---
        $cmd = sprintf(
            // run detached and print the new PID
            'bash -lc \'nohup %s %s therapy:generate --interval=1 --file=%s >> %s 2>&1 < /dev/null & echo $!\'',
            escapeshellcmd($phpCli),
            escapeshellarg($artisan),
            escapeshellarg($yamlPath),
            escapeshellarg($logPath)
        );
        
        $proc = Process::fromShellCommandline($cmd, base_path());
        $proc->setTimeout(10);
        $proc->run();
        
        $pid = trim($proc->getOutput() ?: '');
        if (!ctype_digit($pid)) {
            return back()->with('error', "Failed to start generator. STDOUT: {$proc->getOutput()} STDERR: {$proc->getErrorOutput()}");
        }
        
        file_put_contents($pidFile, $pid);
        
        // Verify it actually started
        $check = Process::fromShellCommandline("ps -p {$pid} -o pid=");
        $check->run();
        // dd($check->getOutput(), $check->getErrorOutput());
        if (trim($check->getOutput()) === '') {
            return back()->with('error', "Process failed to start (pid {$pid}). Check {$logPath}.");
        }
        @unlink(storage_path('app/therapy.status.json'));
        $statusFile = storage_path('app/therapy.status.json');

        file_put_contents($statusFile, json_encode([
            'pid'        => (int) $pid,
            'yaml'       => basename($yaml),                 // just the filename
            'yaml_path'  => $yamlPath,                       // full path if you want to show it
            'started_at' => now()->toDateTimeString(),
            'log'        => $logPath,
        ], JSON_PRETTY_PRINT));
        // $this->activatePatientByYaml($yaml);

        return back()->with('success', "Therapy generator restarted with [{$yaml}] (pid {$pid}).");
    }

    public function activatePatientByYaml(string $yaml)
    {
        // Verify the target exists first (optional but helpful)
        $target = DB::table('patients')->where('file_name', $yaml)->first();
        if (!$target) {
            return false;
        }

        return DB::transaction(function () use ($yaml, $target) {
            // 1) Deactivate everyone
            $deactivated = DB::table('patients')
                ->where('is_active', 1)   // reduces writes, keeps it fast
                ->update(['is_active' => 0]);

            // 2) Activate the one matching file_name
            $activated = DB::table('patients')
                ->where('file_name', $yaml)
                ->update(['is_active' => 1]);

            // Re-fetch the activated patient to return updated state
            $patient = DB::table('patients')->where('id', $target->id)->first();

            return true;
        });
    }

    public function ack(Request $request, $id)
    {
        $conflict = Conflicts::find($id);
        $patientId = (string)(DB::table('patients')->where('is_active', 1)->value('id') ?? 'unknown');
        $dashboardVersion = $request->input('dashboard_version', 'v1');
        $action           = $request->input('action');        // 'ACK' or 'OVERRIDE'

        // Basic validation for enum
        if (in_array($action, ['ACK', 'OVERRIDE'], true)) {
            if ($conflict->status !== Conflicts::STATUS_RESOLVED) {
                $conflict->status = Conflicts::STATUS_ACKED;
                $conflict->save();
            }
            if($conflict->lab_reading_id != null){
                 AckEventLab::create([
                'patient_id'  => $patientId,
                'loop_id'     => (string) $id,
                'policy_tag'  => $request->input('policy_tag', 'orders'),
                'event'       => $action,
                'user_id'     => (string) (auth()->id() ?? 'system'),
                'order_key'   => $request->input('order_key'),
                'occurred_at' => now(),
                'source'      => $dashboardVersion === 'v2' ? 'dashboard-v2' : 'dashboard',
            ]);
            }else{
                AckEvent::create([
                'patient_id'  => $patientId,
                'loop_id'     => (string) $id,
                'policy_tag'  => $request->input('policy_tag', 'orders'),
                'event'       => $action,
                'user_id'     => (string) (auth()->id() ?? 'system'),
                'order_key'   => $request->input('order_key'),
                'occurred_at' => now(),
                'source'      => $dashboardVersion === 'v2' ? 'dashboard-v2' : 'dashboard',
                ]);
            }
            return response()->json(['ok' => true, 'event' => $action]);
        }

        if($conflict->lab_reading_id != null){
        // Create ack_events row
            AckEventLab::create([
                'patient_id'  => $patientId,
                'loop_id'     => (string) $id,
                'policy_tag'  => $request->input('policy_tag', 'orders'),
                'event'       => $action,
                'user_id'     => (string) (auth()->id() ?? 'system'),
                'order_key'   => $request->input('order_key'),
                'occurred_at' => now(),
                'source'      => $dashboardVersion === 'v2' ? 'dashboard-v2' : 'dashboard',
            ]);
        }else{
             AckEvent::create([
                'patient_id'  => $patientId,
                'loop_id'     => (string) $id,
                'policy_tag'  => $request->input('policy_tag', 'orders'),
                'event'       => $action,
                'user_id'     => (string) (auth()->id() ?? 'system'),
                'order_key'   => $request->input('order_key'),
                'occurred_at' => now(),
                'source'      => $dashboardVersion === 'v2' ? 'dashboard-v2' : 'dashboard',
            ]);
        }
        // Lite v2: DO NOT change status here
        if ($dashboardVersion === 'v2') {

            if ($action === 'ACK' && $conflict->status !== 1 && $dashboardVersion === 'v2') {
                $conflict->status = 1;
                $conflict->save();
            }
            return response()->json([
                'ok'    => true,
                'event' => $action,
                'mode'  => 'lite-v2',
            ]);
        }
       

        return response()->json([
            'ok'    => true,
            'event' => $action,
            'mode'  => 'full',
        ]);
    }
}
