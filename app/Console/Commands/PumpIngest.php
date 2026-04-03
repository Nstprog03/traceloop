<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\PumpIngestService;

class PumpIngest extends Command
{
    protected $signature = 'pump:ingest';
    protected $description = 'Ingest pump points from ts-node and store into DB';

    public function handle(PumpIngestService $svc): int
    {
        $res = $svc->fetchPointsAndStore();

        $this->info("Parsed: {$res['parsed']} | Stored attempted: {$res['stored_attempted']}");
        if (!empty($res['stderr'])) {
            $this->warn("stderr: " . trim($res['stderr']));
        }

        return self::SUCCESS;
    }
}
