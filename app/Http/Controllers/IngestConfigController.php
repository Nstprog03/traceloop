<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use DB;

class IngestConfigController extends Controller
{
    /* ---------- CONFIG (host, port, site, fw) ---------------- */
    public function show()
    {
        return response()->json(
            Cache::get('ingest_config', [
                'host'     => '127.0.0.1',
                'port'     => 9000,
                'site'     => 'default',
                'firmware' => 'v1.0.0',
            ])
        );
    }

    public function update(Request $r)
    {
        $data = $r->validate([
            'host'     => 'required|ip',
            'port'     => 'required|integer|min:1|max:65535',
            'site'     => 'required|string|max:255',
            'firmware' => 'required|string|max:50',
        ]);

        Cache::put('ingest_config', $data);
        return response()->json(['status' => 'ok']);
    }

    /* ---------- MOCK-FRAMES ARRAY ---------------------------- */
    public function getMockFrames()
    {
        return response()->json(Cache::get('mock_frames', ['1573_AIR_IN_LINE']));
    }

    public function updateMockFrames(Request $r)
    {
        $frames = $r->validate(['*' => 'string']);
        Cache::put('mock_frames', $frames);
        Cache::forget($this->idxKey);          // start stream at frame 0
        return response()->json(['status' => 'ok']);
    }

    public function sendTest(Request $r)
    {
        $frame = trim($r->validate(['frame' => 'required|string'])['frame']);

        $point = $this->parsePlumFrameToInfusionPoint($frame);

        if (!$point) {
            return response()->json([
                'status' => 'ignored',
                'reason' => 'Unsupported frame format for DB insert',
                'frame'  => $frame,
            ], 422);
        }

        DB::table('infusion_points')->insert($point);

        return response()->json(['status' => 'stored', 'point' => $point]);
    }

    private function parsePlumFrameToInfusionPoint(string $frame): ?array
    {
        // Example frame:
        // 1573,INF,1,HEPARIN,10000 UNIT/L,12.0,UNIT/HR,VTBI 150.0,ml
        $parts = array_map('trim', explode(',', $frame));
        if (count($parts) < 2) return null;

        $pumpSerial = $parts[0] ?? null;
        $mode       = strtoupper($parts[1] ?? '');

        $channel = null;
        if (isset($parts[2]) && is_numeric($parts[2])) {
            $channel = (int)$parts[2];
        }

        $tsMs = (int) round(microtime(true) * 1000);

        $base = [
            'ts'          => $tsMs,
            'pump_serial' => $pumpSerial,
            'channel'     => $channel,
            'mode'        => $mode,
            'source'      => 'send-test',
            'drug_code'   => null,
            'alarm_code'  => null,
            'rate'        => null,
            'vtbi'        => null,
        ];

        if ($mode === 'INF') {
            $drug = $parts[3] ?? null;

            $rate = null;
            if (isset($parts[5]) && is_numeric($parts[5])) {
                $rate = (float)$parts[5];
            }

            $vtbi = null;
            if (isset($parts[7]) && preg_match('/VTBI\s*([0-9.]+)/i', $parts[7], $m)) {
                $vtbi = (float)$m[1];
            }

            return array_merge($base, [
                'drug_code' => $drug,
                'rate'      => $rate,
                'vtbi'      => $vtbi,
            ]);
        }

        if ($mode === 'SRQ') {
            // ex: 1573,SRQ,1,AIR IN LINE,...
            return array_merge($base, [
                'alarm_code' => $parts[3] ?? null,
            ]);
        }

        // IDN, etc. can be supported later
        return null;
    }
}
