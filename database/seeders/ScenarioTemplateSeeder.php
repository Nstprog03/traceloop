<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Scenario;

/**
 * Seeds 10 ICU scenarios matching the pre-loaded sensor/dose templates.
 * Run with: php artisan db:seed --class=ScenarioTemplateSeeder
 */
class ScenarioTemplateSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            [
                'name' => 'Insulin Overdose – DKA / Steroid Pulse',
                'description' => 'Closed-loop guard for insulin drip; pauses if BG < 80 mg/dL or K⁺ < 3.5 mmol/L.',
                'parameters' => [
                    'dose_channel' => 'Insulin',
                    'sensor'       => 'Glucose',
                    'bg_floor_mgdl'=> 80,
                    'k_floor_mmol' => 3.5,
                ],
                'icd10_codes' => [
                    'E10.9' => 'Type 1 diabetes mellitus',
                    'E11.9' => 'Type 2 diabetes mellitus',
                ],
            ],
            [
                'name' => 'Heparin Anti-Xa Control',
                'description' => 'Titrates heparin to anti-Xa 0.3–0.7 IU; auto-doses protamine when >0.7 IU.',
                'parameters' => [ 'dose_channel'=>'Heparin', 'sensor'=>'antiXa', 'protamine'=>true ],
                'icd10_codes'=> [ 'I82.409' => 'Acute DVT', 'Z79.01' => 'Long-term anticoagulant therapy' ],
            ],
            [
                'name' => 'KCl Repletion Guard',
                'description' => 'Caps KCl piggyback ≤10 mEq/h; suspends at K⁺ ≥4.5 mmol/L or arrhythmia.',
                'parameters' => [ 'dose_channel'=>'KCl', 'sensor'=>'K' ],
                'icd10_codes'=> [ 'E87.6' => 'Hypokalemia' ],
            ],
            [
                'name' => 'Hypertonic Saline Na-Rate',
                'description' => 'Auto-throttles 3 % NaCl to ≤8 mmol/L rise per 24 h.',
                'parameters' => [ 'dose_channel'=>'HTS', 'sensor'=>'Na' ],
                'icd10_codes'=> [ 'E87.1' => 'Hyponatremia' ],
            ],
            [
                'name' => 'Shock Lactate Trend',
                'description' => 'Adjusts norepinephrine vs fluid when lactate slope ≥0.5 mmol/L h⁻¹.',
                'parameters' => [ 'dose_channel'=>'Norepi', 'sensor'=>'SerumLactate' ],
                'icd10_codes'=> [ 'R65.21' => 'Septic shock' ],
            ],
            [
                'name' => 'IL-6 Cytokine Storm',
                'description' => 'Triggers tocilizumab at IL-6 ≥40 pg/mL; down-tapers pressors as IL-6 halves.',
                'parameters' => [ 'dose_channel'=>'Tocilizumab', 'sensor'=>'IL6' ],
                'icd10_codes'=> [ 'U07.1'=>'COVID-19', 'D89.83'=>'Cytokine release syndrome' ],
            ],
            [
                'name' => 'Nephrotoxin AKI Guard',
                'description' => 'Monitors Cr rise >0.3 mg/dL/48 h; throttles ABX & flags CRRT consult.',
                'parameters' => [ 'dose_channel'=>'ABX', 'sensor'=>'Creatinine' ],
                'icd10_codes'=> [ 'N17.9' => 'Acute kidney failure' ],
            ],
            [
                'name' => 'CRRT Citrate Ca-Drop',
                'description' => 'Alerts when bicarbonate ↓ & cardiac output ↓ during citrate CRRT.',
                'parameters' => [ 'dose_channel'=>'CRRT', 'sensor'=>'Bicarbonate' ],
                'icd10_codes'=> [ 'N18.6' => 'ESRD on dialysis' ],
            ],
            [
                'name' => 'Protamine Reversal Logic',
                'description' => 'Protamine bolus if anti-Xa <0.3 IU; resumes heparin when anti-Xa stable.',
                'parameters' => [ 'dose_channel'=>'Protamine', 'sensor'=>'antiXa' ],
                'icd10_codes'=> [ 'I26.99' => 'Pulmonary embolism, unspecified' ],
            ],
            [
                'name' => 'Early Sepsis ABX Bundle',
                'description' => 'Starts broad-spectrum ABX within 60 min of lactate >2 & CRP/PCT rise.',
                'parameters' => [ 'dose_channel'=>'ABX', 'sensor'=>'SerumLactate' ],
                'icd10_codes'=> [ 'A41.9' => 'Sepsis, unspecified organism' ],
            ],
        ];

        foreach ($rows as $row) {
            Scenario::updateOrCreate(['name'=>$row['name']], $row);
        }
    }
}

