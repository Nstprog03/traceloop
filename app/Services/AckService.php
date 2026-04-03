<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class AckService
{
    public static function record(
        string $patientId,
        string $policyTag,
        string $event,       // 'ACK' | 'OVERRIDE'
        string $userId,
        string $source = 'dashboard',
    ): void {
        DB::table('ack_events')->insert([
            'patient_id'  => $patientId,
            'policy_tag'  => $policyTag,
            'event'       => $event,
            'user_id'     => $userId,
            'occurred_at' => now(),
            'source'      => $source,
        ]);
    }
}
