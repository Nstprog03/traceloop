<?php
return [
    // regex (full-code match)  => weight
    'R65\.2[01]'            => 3.2,   // septic shock
    'I46\.[0-9]'            => 3.1,   // cardiac arrest
    'R57\.[01]'             => 3.0,   // cardiogenic / hypovolaemic shock
    'T79\.A[0-9]'           => 3.3,   // traumatic shock
    'G93\.41'               => 3.0,   // anoxic brain injury
    'J96\.[01]'             => 2.8,   // acute resp failure
    'I21\.[0-9]+'           => 3.0,   // acute MI
    'I63\.[0-9]+'           => 2.7,   // stroke
    'N17\.[0-9]'            => 2.6,   // AKI
    'E87\.5'                => 2.2,   // hyper-K⁺
    'E87\.1'                => 2.0,   // hypo-Na⁺
    'E16\.2'                => 2.3,   // hypo-glycaemia
    'I10'                   => 1.0,   // essential HTN
    'E11(\.[0-9]{1,2})?'    => 1.4,   // type-2 DM
    'Z99\.11'               => 1.1,   // ventilator dependence
    'Z99\.2'                => 1.1,   // dialysis dependence
    'Z[0-9]+'               => 0.0,   // admin / screening codes
];
