<?php

namespace App\Services;

use Symfony\Component\Process\Process;
use DB;

class PumpIngestService
{
    public function fetchPointsAndStore(): array
    {
        $workdir = '/var/www/html/blood_donation_traceloop/sentinal-ui';
        $tsNode  = $workdir . '/node_modules/.bin/ts-node';

        // mock + dry-run => JSON lines to stdout
        $cmd = ['/usr/bin/timeout', '10s', $tsNode, 'plumAplus-lantronix-ingest.ts', '--mock', '--dry-run'];

        $p = new Process($cmd, $workdir);
        $p->setTimeout(20);
        $p->run();

        $stdout = $p->getOutput();
        $stderr = $p->getErrorOutput();

        $lines = preg_split("/\r\n|\n|\r/", $stdout);

        $rows = [];
        $raw_bad_lines = [];
        $parsed_count = 0;

        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '') continue;

            // ignore banners / non-json lines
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
            $ts = $data['ts'] ?? null; // ms epoch
            if (!$ts) continue;

            $rate = $data['rate'] ?? null;
            $vtbi = $data['vtbi'] ?? null;

            $parsed_count++;

            $rows[] = [
                'ts'          => (int) $ts,
                'pump_serial' => $obj['pumpSerial'] ?? null,
                'channel'     => $data['channel'] ?? null,
                'mode'        => $data['mode'] ?? null,
                'drug_code'   => $data['drugCode'] ?? null,
                'alarm_code'  => $data['alarmCode'] ?? null,
                'rate'        => is_numeric($rate) ? (string) $rate : null,
                'vtbi'        => (isset($vtbi) && is_numeric($vtbi)) ? (string) $vtbi : null,
                'source'      => $obj['source'] ?? null,
                'raw_envelope'=> json_encode($obj),
                'created_at'  => now(),
                'updated_at'  => now(),
            ];
        }

        // Store in DB (dedupe via unique index)
        $inserted_or_updated = 0;
        if (!empty($rows)) {
            // chunk to avoid huge single queries
            foreach (array_chunk($rows, 500) as $chunk) {
                DB::table('infusion_points')->upsert(
                    $chunk,
                    ['pump_serial', 'channel', 'ts'], // unique key
                    ['mode','drug_code','alarm_code','rate','vtbi','source','raw_envelope','updated_at']
                );
                $inserted_or_updated += count($chunk);
            }
        }

        return [
            'parsed' => $parsed_count,
            'stored_attempted' => $inserted_or_updated,
            'stderr' => $stderr,
            'ignored_lines' => array_slice($raw_bad_lines, -5),
        ];
    }

    public function fetchPoints(): array
    {
        $workdir = '/var/www/html/blood_donation_traceloop/sentinal-ui';
        $tsNode  = $workdir . '/node_modules/.bin/ts-node';

        // run for ~10s then stop (script is infinite)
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

            // ignore banners / non-json lines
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
            $ts = $data['ts'] ?? null; // ms epoch
            if (!$ts) continue;

            $rate = $data['rate'] ?? null;

            $points[] = [
                'ts'         => (int) $ts,
                'pumpSerial' => $obj['pumpSerial'] ?? null,
                'channel'    => $data['channel'] ?? null,
                'mode'       => $data['mode'] ?? null,
                'drugCode'   => $data['drugCode'] ?? null,
                'alarmCode'  => $data['alarmCode'] ?? null,
                'rate'       => is_numeric($rate) ? (float) $rate : null,
                'vtbi'       => isset($data['vtbi']) && is_numeric($data['vtbi']) ? (float) $data['vtbi'] : null,
                'source'     => $obj['source'] ?? null,
            ];
        }

        return [
            'points' => $points,
            'stderr' => $stderr,
            'ignored_lines' => array_slice($raw_bad_lines, -5),
        ];
    }
}
