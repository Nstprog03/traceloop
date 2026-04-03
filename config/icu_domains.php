<?php
/**
 * Domain ↔︎ channel mapping for the ICU dashboard.
 * ─────────────────────────────────────────────────
 * KEY   = clinical domain (row on the heat-map)
 * VALUE = array of channel keys exactly as they arrive
 *         from your historian / queue / API.
 *
 * Edit once → every Livewire instance picks it up.
 */
return [

    // ── Cardiovascular ───────────────────────────
    'Cardiovascular' => [
        'MAP',            // mean arterial pressure
        'HR',             // heart-rate
        'Norepi',         // Norepinephrine dose
        'VasoDose',       // generic vasopressor
        'CVP',            // central venous pressure
        'CO',             // cardiac output
    ],

    // ── Metabolic ────────────────────────────────
    'Metabolic' => [
        'Glucose',
        'Insulin',
        'Na', 'K',        // electrolytes
        'SerumLactate',
        'Bicarbonate',    // acid-base balance
    ],

    // ── Renal / CRRT ─────────────────────────────
    'Renal/CRRT' => [
        'Creatinine',
        'UF_Rate',        // ultrafiltration
        'Protamine',
        'KCl',
        'BUN',            // blood urea nitrogen
        'UrineOutput',    // renal perfusion
    ],

    // ── Inflammatory / Immune ────────────────────
    'Inflammatory' => [
        'IL6',
        'CRP',
        'Pct',
        'Tocilizumab',
        'Ferritin',
        'D_Dimer',
    ],

    // ── Support / “House-keeping” ────────────────
    'Support' => [
        'Temp',
        'pH',
        'PaO2_FiO2',
        'Platelets',
        'INR',
        'Hb',             // hemoglobin
    ],
];