<?php

return [
    // Conflicts below this are dropped from the UI
    'risk_cutoff' => (float) env('TRACELOOP_RISK_CUTOFF', 0.30),

    // How to combine severity and scope into a 0..1 risk
    'risk_weights' => [
        'severity' => 0.7,  // dominant signal
        'scope'    => 0.3,
    ],

    // Map common text severities to numbers (0..1)
    'severity_map' => [
        'none'     => 0.00,
        'low'      => 0.25,
        'medium'   => 0.50,
        'high'     => 0.75,
        'critical' => 1.00,
        'blocker'  => 1.00,
        'warning'  => 0.40,
        'info'     => 0.10,
    ],

    // Scope impact multiplier (0..1). Tune to your domain.
    'scope_map' => [
        'local'   => 0.25,
        'user'    => 0.40,
        'session' => 0.50,
        'tenant'  => 0.70,
        'org'     => 0.80,
        'global'  => 1.00,
    ],
    'icd10_omega' => [
        // ───────── Cardiopulmonary ─────────
        'I27.0' => 0.40,   // Primary pulmonary hypertension – fluids strongly down-weighted
        'I50.1' => 0.60,   // Left-sided heart failure – moderate fluid penalty
        'I10.3' => 1.00,   // Essential HTN – neutral
        'I21.4' => 0.75,   // Acute STEMI – tighten MAP target
        'J96.0' => 0.70,   // Acute respiratory failure – bias toward lower PEEP fluids

        // ───────── Renal / Nephro-toxicity ─────────
        'N17.9' => 0.65,   // Acute kidney injury
        'N18.3' => 0.70,   // CKD stage 3
        'N18.5' => 0.75,   // CKD stage 5 (pre-dialysis)
        'N18.6' => 0.80,   // ESRD on dialysis
        'T38.6X5A' => 0.55, // Drug-induced nephrotoxicity

        // ───────── Endocrine / Glucose ─────────
        'E10.9' => 1.10,   // Type 1 DM – tighten glucose
        'E11.9' => 1.00,   // Type 2 DM – neutral
        'E16.2' => 1.20,   // Hypoglycaemia – insulin down-weight
        'E66.9' => 0.80,   // Obesity – modest fluid penalty

        // ───────── Electrolyte & Acid-Base ─────────
        'E87.1' => 1.20,   // Hyponatraemia – prioritise Na-correction loop
        'E87.5' => 1.15,   // Hyperkalaemia – prioritise K⁺ loop
        'E87.2' => 0.85,   // Acidosis – favour bicarbonate/dialysis
        'E83.42'=> 0.90,   // Hypomagnesaemia – up-weight Mg loop

        // ───────── Haem / Coag ─────────
        'Z79.01'=> 0.70,   // Long-term anticoagulant therapy – bleed guard-rails ↑
        'D68.32'=> 0.60,   // Coagulation defect (liver) – strong bleed penalty

        // ───────── Infection / Sepsis ─────────
        'A41.9' => 1.30,   // Sepsis – antimicrobials & MAP ↑
        'R65.21'=> 1.35,   // Septic shock – pressor & fluid loops prioritised
        'U07.1' => 0.80,   // COVID-19 – cytokine & RV strain bias

        // ───────── Oncology / Immuno-mod ─────────
        'C90.00'=> 0.85,   // Multiple myeloma – adjust Ca/Phos handling
        'D89.83'=> 1.25,   // Cytokine release syndrome – tocilizumab ↑

        // ───────── Lifestyle & Misc ─────────
        'F17.210'=> 0.60,   // Nicotine dependence – vasculopathy fluid penalty
        'Z95.1' => 0.75,   // Presence of aortocoronary bypass graft – MAP bias
    ],
];
