<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Factor;

class SyncTraceLoopRules extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'traceloop:sync';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync TraceLoop JSON rule files into the factors table.';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $path = storage_path('app/rules');

        if (!is_dir($path)) {
            $this->error("❌ Directory not found: $path");
            return 1;
        }

        $files = glob("$path/*.json");

        if (empty($files)) {
            $this->warn("⚠️ No JSON files found in $path");
            return 0;
        }

        foreach ($files as $file) {
            $json = json_decode(file_get_contents($file), true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                $this->warn("⚠️ Skipping invalid JSON file: " . basename($file));
                continue;
            }

            // ✅ Handle top-level bundles with "rules" key
            $rules = $json['rules'] ?? [$json];

            foreach ($rules as $rule) {
                Factor::updateOrCreate(
                    ['id' => $rule['id']],
                    [
                        'layer'        => $rule['layer'] ?? null,
                        'trigger_vars' => $rule['trigger_vars'] ?? [],
                        'condition'    => $rule['condition'] ?? null,
                        'actions'      => $rule['actions'] ?? [],
                        'priority'     => $rule['priority'] ?? null,
                        'rationale'    => $rule['rationale'] ?? null,
                    ]
                );
            }

            $this->info("✅ Synced " . count($rules) . " rules from " . basename($file));
        }

        return 0;
    }
}
