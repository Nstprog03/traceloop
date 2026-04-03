<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PruneOldRecordsSimple extends Command
{
    protected $signature = 'prune:simple
        {--table=sensor_readings : Parent table to prune (defaults to sensor_readings)}
        {--column=measured_at : Date/DATETIME/TIMESTAMP column on the parent table}
        {--hours=3 : Delete rows older than this many hours}
        {--batch=10000 : Rows to target per batch per table}
        {--timezone= : Override app timezone (e.g. UTC)}
        {--child=* : Child table(s) in the form table:fk_column OR just table (ignored in --independent mode except for ordering)}
        {--child-date=* : Child date spec(s) in the form table:date_column (only used in --independent mode)}
        {--independent : Prune each table independently by its own date column (no JOINs/FKs)}
        {--no-default-children : If set, do not use built-in child relations}';

    protected $description = 'Delete records older than N hours in batches. With --independent, deletes therapy_readings, then conflicts, then parent by their own date columns (no joins).';

    /** Default child relations (table => fk column on child pointing to parent.id). Not used in --independent mode except for ordering. */
    private array $defaultChildren = [
        'therapy_readings'  => 'sensor_reading_id',
        'conflicts'         => 'sensor_reading_id',
    ];

    /** Fallback child date columns to try (in order) when not specified */
    private array $fallbackChildDateCols = [
        'measured_at', 'recorded_at', 'created_at', 'updated_at', 'timestamp', 'created_on',
    ];

    public function handle(): int
    {
        $parentTable = $this->option('table') ?: 'sensor_readings';
        $parentDate  = $this->option('column') ?: 'measured_at';
        $hours       = (int) ($this->option('hours') ?: 10);
        $batch       = max(1, (int) ($this->option('batch') ?: 10000));
        $tz          = $this->option('timezone');
        $independent = (bool) $this->option('independent');

        $now    = $tz ? Carbon::now($tz) : now();
        $cutoff = $now->clone()->subHours($hours);

        // Build child list (defaults + CLI-provided)
        $children = [];
        if (!$this->option('no-default-children')) {
            $children = $this->defaultChildren; // map(table => fk) but fk is irrelevant in --independent
        }
        foreach ((array) $this->option('child') as $spec) {
            // Accept "table:fk" or just "table"
            $table = $spec;
            $fk    = 'sensor_reading_id';
            if (str_contains($spec, ':')) {
                [$table, $fk] = array_pad(explode(':', $spec, 2), 2, null);
            }
            $table = trim((string) $table);
            $fk    = trim((string) ($fk ?: 'sensor_reading_id'));
            if ($table === '') {
                $this->error("Invalid --child spec '{$spec}'");
                return self::INVALID;
            }
            $children[$table] = $fk;
        }

        // Parse --child-date specs (table => date_col)
        $childDates = [];
        foreach ((array) $this->option('child-date') as $spec) {
            if (!str_contains($spec, ':')) {
                $this->error("Invalid --child-date spec '{$spec}', expected table:date_column");
                return self::INVALID;
            }
            [$t, $d] = array_map('trim', explode(':', $spec, 2));
            if ($t === '' || $d === '') {
                $this->error("Invalid --child-date spec '{$spec}'");
                return self::INVALID;
            }
            $childDates[$t] = $d;
        }

        // Basic safety validation for identifiers (table/column names)
        $identOk = fn (string $s) => (bool) preg_match('/^[A-Za-z0-9_]+$/', $s);
        if (!$identOk($parentTable) || !$identOk($parentDate)) {
            $this->error('Parent table/column contains invalid characters.');
            return self::INVALID;
        }
        foreach ($children as $t => $fk) {
            if (!$identOk($t)) {
                $this->error("Child table invalid: {$t}");
                return self::INVALID;
            }
            if (!$independent && !$identOk($fk)) {
                $this->error("Child fk invalid: {$t}:{$fk}");
                return self::INVALID;
            }
        }
        foreach ($childDates as $t => $d) {
            if (!$identOk($t) || !$identOk($d)) {
                $this->error("Child date spec invalid: {$t}:{$d}");
                return self::INVALID;
            }
        }

        // Resolve child execution order: therapy_readings first, then conflicts, then any others
        $orderedChildren = collect(array_keys($children))
            ->unique()
            ->sortBy(fn ($t) => match ($t) {
                'therapy_readings' => 0,
                'conflicts'        => 1,
                default            => 2,
            })
            ->values()
            ->all();

        $this->info(sprintf(
            'Cutoff: %s (hours: %d, batch: %d, mode: %s)',
            $cutoff->toDateTimeString(), $hours, $batch, $independent ? 'independent' : 'relational'
        ));
        $this->line('Order: ' . implode(' → ', array_merge($orderedChildren, [$parentTable])));

        // Short lock waits + reduced contention during pruning
        DB::statement('SET SESSION innodb_lock_wait_timeout = 5');
        DB::statement('SET SESSION TRANSACTION ISOLATION LEVEL READ COMMITTED');

        $totalParentDeleted = 0;
        $attemptMax = 6;

        if ($independent) {
            // Validate table/column existence and figure out date columns for children
            if (!Schema::hasTable($parentTable) || !Schema::hasColumn($parentTable, $parentDate)) {
                $this->error("Parent table/column not found: {$parentTable}.{$parentDate}");
                return self::INVALID;
            }

            $resolvedChildDates = [];
            foreach ($orderedChildren as $t) {
                if (!Schema::hasTable($t)) {
                    $this->warn("Child table '{$t}' does not exist. Skipping.");
                    continue;
                }
                // If specified via --child-date, use that
                if (isset($childDates[$t])) {
                    $d = $childDates[$t];
                    if (!Schema::hasColumn($t, $d)) {
                        $this->warn("Child table '{$t}' has no column '{$d}'. Skipping.");
                        continue;
                    }
                    $resolvedChildDates[$t] = $d;
                    continue;
                }
                // Fall back: try common timestamp names
                $found = null;
                foreach ($this->fallbackChildDateCols as $cand) {
                    if (Schema::hasColumn($t, $cand)) {
                        $found = $cand;
                        break;
                    }
                }
                if (!$found) {
                    $this->warn("No suitable date column found for '{$t}'. Skipping.");
                    continue;
                }
                $resolvedChildDates[$t] = $found;
            }

            // Main loop: delete until no more rows in ANY table for the cutoff
            while (true) {
                $deletedAny = 0;

                // 1) therapy_readings, conflicts, others — each by its own date col
                foreach ($resolvedChildDates as $childTable => $dateCol) {
                    $deletedChild = 0;
                    for ($attempt = 1; $attempt <= $attemptMax; $attempt++) {
                        try {
                            $extraWhere = $childTable === 'conflicts'
                                ? ' AND lab_reading_id IS NULL'
                                : '';

                            $sql = "
                                DELETE FROM {$childTable}
                                WHERE {$dateCol} < ?{$extraWhere}
                                ORDER BY {$dateCol}, id
                                LIMIT ?
                            ";
                            $deletedChild = DB::affectingStatement($sql, [$cutoff, $batch]);
                            break; // success
                        } catch (\Illuminate\Database\QueryException $e) {
                            if (str_contains($e->getMessage(), 'SQLSTATE[HY000]') &&
                                str_contains($e->getMessage(), '1205')) {
                                $sleep = min(10, 2 ** ($attempt - 1)); // 1,2,4,8,10,10
                                $this->warn("[{$childTable}] Delete lock timeout (attempt {$attempt}/{$attemptMax}). Retrying in {$sleep}s…");
                                usleep($sleep * 1_000_000);
                                continue;
                            }
                            throw $e;
                        }
                    }
                    if ($deletedChild > 0) {
                        $deletedAny += $deletedChild;
                        $this->line("Deleted from {$childTable}: {$deletedChild}");
                    }
                }

                // 2) parent table by its own dateCol
                $deletedParent = 0;
                for ($attempt = 1; $attempt <= $attemptMax; $attempt++) {
                    try {
                        $sql = "
                            DELETE FROM {$parentTable}
                            WHERE {$parentDate} < ?
                            ORDER BY {$parentDate}, id
                            LIMIT ?
                        ";
                        $deletedParent = DB::affectingStatement($sql, [$cutoff, $batch]);
                        break; // success
                    } catch (\Illuminate\Database\QueryException $e) {
                        if (str_contains($e->getMessage(), 'SQLSTATE[HY000]') &&
                            str_contains($e->getMessage(), '1205')) {
                            $sleep = min(10, 2 ** ($attempt - 1));
                            $this->warn("[parent] Delete lock timeout (attempt {$attempt}/{$attemptMax}). Retrying in {$sleep}s…");
                            usleep($sleep * 1_000_000);
                            continue;
                        }
                        throw $e;
                    }
                }
                if ($deletedParent > 0) {
                    $deletedAny += $deletedParent;
                    $totalParentDeleted += $deletedParent;
                    $this->line("Deleted from {$parentTable}: {$deletedParent}");
                }

                if ($deletedAny === 0) {
                    break; // nothing more below cutoff
                }
            }

            $this->info("Done. Deleted parent rows total: {$totalParentDeleted}");
            return self::SUCCESS;
        }

        // ------- Original relational mode (joins) remains as fallback -------
        $this->line('Relational mode (child->parent by join).');

        $totalParentDeleted = 0;
        while (true) {
            // 1) Delete CHILD rows referencing old parent IDs (slice up to :batch parent IDs per pass)
            $deletedChildTotal = 0;
            foreach ($orderedChildren as $childTable) {
                $childFkCol = $children[$childTable] ?? 'sensor_reading_id';
                $deletedChild = 0;
                for ($attempt = 1; $attempt <= $attemptMax; $attempt++) {
                    try {
                        $extraWhere = $childTable === 'conflicts'
                            ? ' AND c.lab_reading_id IS NULL'
                            : '';

                        $sqlChild = "
                            DELETE c
                            FROM {$childTable} c
                            JOIN (
                                SELECT id
                                FROM {$parentTable}
                                WHERE {$parentDate} < ?
                                ORDER BY {$parentDate}, id
                                LIMIT ?
                            ) s ON s.id = c.{$childFkCol}
                            WHERE 1=1{$extraWhere}
                        ";
                        $deletedChild = DB::affectingStatement($sqlChild, [$cutoff, $batch]);
                        break;
                    } catch (\Illuminate\Database\QueryException $e) {
                        if (str_contains($e->getMessage(), 'SQLSTATE[HY000]') &&
                            str_contains($e->getMessage(), '1205')) {
                            $sleep = min(10, 2 ** ($attempt - 1));
                            $this->warn("[{$childTable}] Child delete lock timeout (attempt {$attempt}/{$attemptMax}). Retrying in {$sleep}s…");
                            usleep($sleep * 1_000_000);
                            continue;
                        }
                        throw $e;
                    }
                }
                $deletedChildTotal += $deletedChild;
                if ($deletedChild > 0) {
                    $this->line("Deleted from {$childTable}: {$deletedChild}");
                }
            }

            // 2) Delete PARENT rows for the same slice of old IDs
            $deletedParent = 0;
            for ($attempt = 1; $attempt <= $attemptMax; $attempt++) {
                try {
                    $sqlParent = "
                        DELETE p
                        FROM {$parentTable} p
                        JOIN (
                            SELECT id
                            FROM {$parentTable}
                            WHERE {$parentDate} < ?
                            ORDER BY {$parentDate}, id
                            LIMIT ?
                        ) s ON s.id = p.id
                    ";
                    $deletedParent = DB::affectingStatement($sqlParent, [$cutoff, $batch]);
                    break;
                } catch (\Illuminate\Database\QueryException $e) {
                    if (str_contains($e->getMessage(), 'SQLSTATE[HY000]') &&
                        str_contains($e->getMessage(), '1205')) {
                        $sleep = min(10, 2 ** ($attempt - 1));
                        $this->warn("Parent delete lock timeout (attempt {$attempt}/{$attemptMax}). Retrying in {$sleep}s…");
                        usleep($sleep * 1_000_000);
                        continue;
                    }
                    throw $e;
                }
            }

            if ($deletedChildTotal === 0 && $deletedParent === 0) {
                break;
            }

            $totalParentDeleted += $deletedParent;
            $this->line("Deleted: children {$deletedChildTotal}, parent {$deletedParent}");
        }

        $this->info("Done. Deleted parent rows total: {$totalParentDeleted}");
        return self::SUCCESS;
    }
}
