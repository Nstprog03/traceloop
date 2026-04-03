<?php
return [
   'stages' => [
// ─────────────────── S1 – buffer makeup ───────────────────
       's1' => [
           'sensor_keys' => ['ph', 'cond', 'etoh_vv'],
           'dose_keys'   => ['buf_a_ml', 'buf_b_ml', 'etoh_spike_ml'],
       ],
// ─────────────────── S2 – precipitation ───────────────────
       's2' => [
           'sensor_keys' => ['precip_percent', 'ph'],
           'dose_keys'   => ['etoh_mlh'],           // bulk EtOH pump
       ],
// ─────────────────── S3 – cartridge micro-dosing ──────────
       's3' => [
           'sensor_keys' => ['qcmd_df_hz', 'endotoxin_eu'],
// 21 VirClr channels + manifold reagents
           'dose_keys'   => array_merge(
               array_map(fn ($i) => "dose_virclr_" . str_pad($i, 2, '0', STR_PAD_LEFT) . "_ml", range(1, 21)),
               ['dose_endo_ml', 'dose_sds_ml']
           ),
       ],
// ─────────────────── S4 – UF / DF ─────────────────────────
       's4' => [
           'sensor_keys' => ['tmp_bar', 'perm_flow_lh'],
           'dose_keys'   => ['buf_diaf_ml'],
       ],
   ],
];