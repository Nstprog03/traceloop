<?php
namespace App\Http\Controllers;

use App\Models\IngestSetting;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Support\Facades\Cache;

class IngestSimController extends Controller
{
    private string $idxKey = 'sim_frame_idx';

    public function stream(): StreamedResponse
    {
        $rate = (int) env('PUMP_SIM_RATE_MS', 750);

        return response()->stream(function () use ($rate) {
            @set_time_limit(0);
            @ignore_user_abort(true);

            while (ob_get_level() > 0) { @ob_end_flush(); }
            @ini_set('output_buffering', 'off');
            @ini_set('zlib.output_compression', '0');

            echo "retry: 1000\n\n";
            @ob_flush(); @flush();

            while (env('PUMP_SIM_ENABLE', true)) {
                $frame = $this->nextFrame();

                // IMPORTANT: SSE event data should be on one line.
                // Your frames include "\n" at the end; strip it.
                $frame = rtrim($frame, "\r\n");

                echo "data: {$frame}\n\n";
                @ob_flush(); @flush();

                usleep($rate * 1000);
            }
        }, 200, [
            'Content-Type'      => 'text/event-stream',
            'Cache-Control'     => 'no-cache, no-transform',
            'Connection'        => 'keep-alive',
            'X-Accel-Buffering' => 'no',
        ]);
    }

    public function next(): Response
    {
        if (!env('PUMP_SIM_ENABLE', true)) {
            return response()->json(['error' => 'Simulation disabled'], 404);
        }

        return response($this->nextFrame(), 200)
            ->header('Content-Type', 'text/plain');
    }

    private function getFrames(): array
    {
        $default = [
            "1573,INF,1,HEPARIN,10000 UNIT/L,12.0,UNIT/HR,VTBI 150.0,ml\n",
            "1573,SRQ,1,AIR IN LINE,CHANNEL A,---,---,---\n",
        ];

        $settings = IngestSetting::query()->orderBy('id')->first();
        $frames = $settings?->mock_frames; // relies on Model cast to array

        if (is_array($frames) && count($frames) > 0) {
            return $frames;
        }

        return $default;
    }

    private function nextFrame(): string
    {
        $frames = $this->getFrames();
        $i = Cache::increment($this->idxKey) - 1;

        return $frames[$i % count($frames)];
    }
}
