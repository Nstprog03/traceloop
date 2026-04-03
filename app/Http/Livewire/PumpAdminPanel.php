<?php

namespace App\Http\Livewire;

use App\Models\IngestSetting;
use Illuminate\Support\Facades\Http;
use Livewire\Component;

class PumpAdminPanel extends Component
{
    public $host, $port, $site, $firmware;
    public $frames = [];           // editable saved mock frames
    public $receivedFrames = [];   // live feed log
    public $streamMode = true;

    public $maxReceived = 50;

    protected $rules = [
        'host'     => 'required|ip',
        'port'     => 'required|integer|min:1',
        'site'     => 'required|string',
        'firmware' => 'required|string',
        'streamMode' => 'boolean',
    ];

    protected $listeners = [
        'frameReceived' => 'onFrameReceived',
    ];

    protected function settingsRow(): IngestSetting
    {
        return IngestSetting::query()->orderBy('id')->first()
            ?? IngestSetting::create([
                'mock_frames' => [],
                'stream_mode' => true,
            ]);
    }

    public function mount()
    {
        $settings = $this->settingsRow();

        $this->host       = $settings->host;
        $this->port       = $settings->port;
        $this->site       = $settings->site;
        $this->firmware   = $settings->firmware;
        $this->streamMode = (bool) $settings->stream_mode;
        $this->frames     = $settings->mock_frames ?? [];

        if ($this->streamMode) {
            $this->dispatchBrowserEvent('start-event-source', [
                'url' => url('/api/ingest/frame-stream'),
            ]);
        }
    }

    public function onFrameReceived($frame)
    {
        array_unshift($this->receivedFrames, $frame);
        $this->receivedFrames = array_slice($this->receivedFrames, 0, $this->maxReceived);

        // Tell JS so it can update the chart instantly
        $this->dispatchBrowserEvent('rx-frame', [
            'ts' => now()->valueOf(), // ms timestamp
        ]);
    }

    public function saveConfig()
    {
        $data = $this->validate();

        $settings = $this->settingsRow();
        $settings->update([
            'host'        => $data['host'],
            'port'        => $data['port'],
            'site'        => $data['site'],
            'firmware'    => $data['firmware'],
            'stream_mode' => (bool) $this->streamMode,
        ]);

        session()->flash('cfg_saved', 'Ingest configuration saved.');
    }

    public function addFrame()
    {
        $this->frames[] = '1573…… NEWFRAME ………';
    }

    public function removeFrame($index)
    {
        unset($this->frames[$index]);
        $this->frames = array_values($this->frames);
    }

    public function saveFrames()
    {
        $settings = $this->settingsRow();
        $settings->update([
            'mock_frames' => $this->frames,
        ]);

        session()->flash('frames_saved', 'Mock frames saved.');
    }

    public function sendTest($index)
    {
        if (!isset($this->frames[$index])) return;

        // IMPORTANT: don’t append into $frames here (prevents “clone”)
        Http::post(url('/api/ingest/send-test'), [
            'frame' => $this->frames[$index],
        ]);

        session()->flash('test_sent', 'Test frame sent.');
    }

    public function render()
    {
        return view('livewire.pump-admin-panel');
    }
}
