<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\InventoryForBottle;

class GenerateInventoryBottles extends Command
{
    protected $signature = 'generate:bottles';
    protected $description = 'Generate 3000 inventory_for_bottle records with unique UCNs';

    public function handle()
    {
        $base = [
            'caseNumber' => 'SHBCASE24A',
            'collectionDate' => '2024-05-28',
            'totalVolumn' => '1',
            'unitStatus' => 'Applicant',
            'hazardous' => '2',
            'holds' => 1,
            'notes' => '',
            'releaseStatus' => 'Plasma',
            'shipment' => '3',
            'donorId' => 240, // or rotate between 240, 258, 259 as in your sample if needed
            'visitId' => 'HVST17168866602234',
            'created_at' => now(),
            'betch_id' => '000008', // or same as ucn
        ];

        $this->info('Inserting 3000 records...');
        $batchSize = 500;
        $data = [];

        for ($i = 1; $i <= 3000; $i++) {
            $num = str_pad($i, 5, '0', STR_PAD_LEFT); // e.g., 00001, 00002
            $ucn = 'SHB' . $num;

            $record = $base;
            $record['ucn'] = $ucn;
            // $record['betch_id'] = $ucn;

            $data[] = $record;

            if (count($data) === $batchSize) {
                InventoryForBottle::insert($data);
                $this->info("Inserted batch of $batchSize, up to #$i");
                $data = [];
            }
        }

        // Insert remaining
        if (!empty($data)) {
            InventoryForBottle::insert($data);
            $this->info('Inserted final batch.');
        }

        $this->info('✅ All 3000 inventory records inserted.');
        return 0;
    }
}
