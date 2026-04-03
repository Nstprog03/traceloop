<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use App\Services\TherapyEngine;

/*
|--------------------------------------------------------------------------
| Console Routes
|--------------------------------------------------------------------------
|
| This file is where you may define all of your Closure based console
| commands. Each Closure is bound to a command instance allowing a
| simple approach to interacting with each command's IO methods.
|
*/

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/**
 *  artisan conflict:test
 *
 *  Forces the anti-Xa reversal logic to request Protamine
 *  while the CRRT anticoagulation rule simultaneously insists
 *  on a therapeutic Heparin rate → one pump, two incompatible rates.
 */
use Illuminate\Support\Facades\DB;
use App\Services\ConflictFinder;

Artisan::command('conflict:test-db', function (ConflictFinder $cf) {

    // 1️⃣  Query recent sensor readings (adjust your WHERE as needed)
    $readings = DB::table('sensor_readings')
        ->select('name', 'value', 'measured_at')
        ->where('measured_at', '>=', now()->subMinutes(5))
        ->orderBy('measured_at', 'desc')
        ->get();

    if ($readings->isEmpty()) {
        $this->warn('No recent sensor readings found.');
        return;
    }

    // 2️⃣  Convert rows into [name => value] pairs for the conflict engine
    $sensorData = $readings->pluck('value', 'name')->toArray();

    // 3️⃣  Optional: pull in current therapy pump data
    $therapyData = DB::table('therapy_readings')
        ->select('therapy', 'rate')
        ->where('measured_at', '>=', now()->subMinutes(5))
        ->pluck('therapy', 'rate')
        ->toArray();

    // 4️⃣  Merge both into one dataset (like the "dose array")
    $doseArray = array_merge($sensorData, $therapyData);

    // 5️⃣  Pass directly to ConflictFinder
    $conflicts = $cf->detect($doseArray);

    $this->info('=== Detected Conflicts ===');
    dump($conflicts);
});

// Cluster-Bomb: Heparin + Protamine + CRRT (citrate) + CaCl₂

Artisan::command('conflict:test-anticoag-bomb', function (TherapyEngine $e, ConflictFinder $cf) {
    $labs = [
        'antiXa'      => 1.3,  // high → triggers Protamine
        'ionized_Ca'  => 0.9,  // low Ca
        'Base_excess' => +7    // metabolic alkalosis
    ];
    $flags = [
        'CRRT_running' => true // triggers Heparin via citrate loop
    ];

    $doses = $e->computeDoses($labs, $flags);
    $conflicts = $cf->detect($doses);

    if (empty($conflicts)) {
        $this->error('❌ No conflict detected — check rule thresholds.');
    } else {
        $this->info("✅ Conflict(s) found:\n" . json_encode($conflicts, JSON_PRETTY_PRINT));
    }
});

Artisan::command('conflict:test-glycemia', function (TherapyEngine $e, ConflictFinder $cf) {
    $labs   = ['Glucose' => 55];
    $vitals = ['Glucose' => 380];

    $doses = $e->computeDoses($labs, $vitals);

    $inputs = [
        'orders' => $doses,
        'sensors' => [
            'Glucose' => [
                'value' => 380,      // or 55, depending on which you want to simulate
                'measured_at' => now(),
                'source' => 'test',
            ],
        ],
    ];

    dump($doses, $cf->detect($inputs));
});

Artisan::command('conflict:test-pressor-dilator', function (TherapyEngine $e, ConflictFinder $cf) {
    $vitals = ['MAP'=>58,  'SVRI'=>3200]; // shock ⇒ NE/EPI  | high SVR ⇒ nitroprusside
    $doses  = $e->computeDoses([], $vitals);
    dump($doses, $cf->detect($doses));
});

Artisan::command('conflict:test-volume-removal', function (TherapyEngine $e, ConflictFinder $cf) {
    $labs = ['Na'=>150];                    // hyper-Na → furosemide
    $flags= ['CRRT_running'=>true];         // UF loop ON
    $doses= $e->computeDoses($labs,$flags);
    dump($doses, $cf->detect($doses));
});

Artisan::command('conflict:test-metal', function ($e,$cf) {
    $labs = ['Lead'=>45, 'Zn'=>0.45];   // heavy-metal + low Zn
    $doses= $e->computeDoses($labs,[]);
    dump($doses, $cf->detect($doses));
});

Artisan::command('conflict:test-neuro', function ($e,$cf) {
    $flags=['Sedation_active'=>true,'Neuro_exam_due'=>true];
    $doses=$e->computeDoses([],$flags);
    dump($doses,$cf->detect($doses));
});

Artisan::command('conflict:test-ion', function ($e,$cf) {
    $labs=['Mg'=>1.9,'Ca'=>0.75];  // hypocalcemia → Ca bolus; pre-eclampsia → Mg drip
    $doses=$e->computeDoses($labs,[]);
    dump($doses,$cf->detect($doses));
});

Artisan::command('conflict:test-oncotic', function ($e,$cf) {
    $labs=['Albumin'=>2.4,'COP'=>9];   // low COP triggers both albumin & colloid
    $doses=$e->computeDoses($labs,[]);
    dump($doses,$cf->detect($doses));
});

Artisan::command('conflict:test-peep-pressor', function ($e,$cf) {
    $v=['PaO2_FiO2'=>100,'MAP'=>55];   // hypoxemia → PEEP ↑, hypotension → NE
    $d=$e->computeDoses([],$v);
    dump($d,$cf->detect($d));
});

Artisan::command('conflict:test-adh', function ($e,$cf) {
    $labs=['Na'=>151];                  // DI → DDAVP
    $vitals=['MAP'=>48];                // shock → vasopressin
    $d=$e->computeDoses($labs,$vitals);
    dump($d,$cf->detect($d));
});

Artisan::command('conflict:scan', function (ConflictFinder $cf) {
    $found = $cf->detect();
    dump("Conflicts found: " . count($found), $found);
});