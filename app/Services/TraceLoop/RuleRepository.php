<?php
// ================================================================
//  TraceLoop-MX  ICU  Rule  Engine  (Laravel-native, v0.3)
//  • Fully ingests **ALL** uploaded rulebook batches (1-12)    
//  • Builds hierarchical DAG with priority / gating / synergy  
//  • Deterministic arbitration per conflict-group (device)     
//  • Logs every decision JSON-line for audit & replay          
// ================================================================

/**
 *  Folder structure expected                                 
 *  ├─ storage/app/rules/                                     
 *  │   ├─ traceloop_rulebook_batch1.json                     
 *  │   ├─ traceloop_rulebook_batch2.json                     
 *  │   └─ … batch12.json                                     
 *  └─ …                                                     
 *  All batches are merged, de-duplicated and validated on boot.
 */

namespace App\Services\TraceLoop;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

// ------------------------------------------------------------
// RuleRepository – loads & validates JSON rulebooks
// ------------------------------------------------------------
class RuleRepository
{
    /** @return Collection<array> raw rule rows */
    public static function loadAll(): Collection
    {
        $glob = storage_path('app/rules/traceloop_rulebook_batch*.json');
        $paths = glob($glob, GLOB_NOSORT) ?: [];
        $rows  = collect();
        foreach ($paths as $file) {
            $json = json_decode(file_get_contents($file), true) ?? [];
            $rows = $rows->merge($json);
        }
        // 1️⃣ dedupe by id keeping highest priority
        $rows = $rows->sortByDesc('priority')->unique('id')->values();
        // 2️⃣ validate minimal schema
        $bad  = $rows->first(fn ($r) => !isset($r['id'],$r['layer'],$r['condition'],$r['actions']));
        if ($bad) {
            throw new \RuntimeException('Rule '.$bad['id'].' missing required fields');
        }
        Log::info('RuleRepository loaded '.count($rows).' unique rules from '.count($paths).' batches');
        return $rows;
    }
}
