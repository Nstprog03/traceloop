<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Symfony\Component\Process\Process;

class MockChartController extends Controller
{
    public function sample()
    {
        $workdir = '/var/www/html/blood_donation_traceloop/sentinal-ui';
        $tsNode  = $workdir . '/node_modules/.bin/ts-node';

        // Run for 2 seconds, then stop (because the script is infinite)
        $cmd = ['/usr/bin/timeout', '10s', $tsNode, 'plumAplus-lantronix-ingest.ts', '--mock', '--dry-run'];

        $p = new Process($cmd, $workdir);
        $p->setTimeout(20);
        $p->run();

        $stdout = $p->getOutput();
        $stderr = $p->getErrorOutput();

        $lines = preg_split("/\r\n|\n|\r/", $stdout);
        $points = [];
        $raw_bad_lines = [];

        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '') continue;

            // Ignore the banner line "Mock mode: ..."
            if ($line[0] !== '{') {
                $raw_bad_lines[] = $line;
                continue;
            }

            $obj = json_decode($line, true);
            if (!is_array($obj)) {
                $raw_bad_lines[] = $line;
                continue;
            }

            $data = $obj['data'] ?? [];

            // Your timestamp is: data.ts (ms epoch)
            $ts = $data['ts'] ?? null;
            if (!$ts) continue;

            $rate = $data['rate'] ?? null;

            $points[] = [
                'ts'         => (int)$ts,
                'pumpSerial' => $obj['pumpSerial'] ?? null,
                'channel'    => $data['channel'] ?? null,
                'mode'       => $data['mode'] ?? null,
                'drugCode'   => $data['drugCode'] ?? null,
                'alarmCode'  => $data['alarmCode'] ?? null,
                'rate'       => $data['rate'] ?? null,
                'vtbi'       => $data['vtbi'] ?? null,
                'source'     => $obj['source'] ?? null,
                'rate' => is_numeric($rate) ? (float)$rate : null,
            ];
        }

        return response()->json([
            'ok' => true,
            'points' => $points,
            'stderr' => $stderr,
            'ignored_lines' => array_slice($raw_bad_lines, -5), // last few ignored lines for debugging
        ]);
    }
}
