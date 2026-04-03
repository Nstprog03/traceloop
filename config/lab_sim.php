<?php

return [
    // how much randomness we allow beyond the reference range (as a safety bumper)
    'soft_min_buffer_pct' => 0.05, // 5%
    'soft_max_buffer_pct' => 0.05, // 5%

    // what to generate & how often
    'panels' => [
        // name must match what you store in LabReading->name
        [
            'name'         => 'Potassium',
            'unit'         => 'mmol/L',
            'interval_min' => 120,             // every 2h
            'ref_min'      => 3.5,
            'ref_max'      => 5.0,
            'precision'    => 1,               // 4.1, 3.8, ...
        ],
        [
            'name'         => 'Magnesium',
            'unit'         => 'mmol/L',
            'interval_min' => 240,
            'ref_min'      => 0.60,
            'ref_max'      => 1.00,
            'precision'    => 2,
        ],
        [
            'name'         => 'Calcium',
            'unit'         => 'mmol/L',
            'interval_min' => 240,
            'ref_min'      => 0.90,
            'ref_max'      => 1.32,
            'precision'    => 2,
        ],
        [
            'name'         => 'Sodium',
            'unit'         => 'mmol/L',
            'interval_min' => 240,
            'ref_min'      => 125,
            'ref_max'      => 185,
            'precision'    => 0,
        ],
        [
            'name'         => 'Lactate',
            'unit'         => 'mmol/L',
            'interval_min' => 360,
            'ref_min'      => 0.5,
            'ref_max'      => 3.0,
            'precision'    => 1,
        ],
    ],
];
