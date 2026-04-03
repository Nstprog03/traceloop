<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\DB;

class PatientHeader extends Component
{
    public ?string $patientName = null;   // public must be scalar/array/bool/null
    public array $conflicts = [];         // arrays only

    // keep complex row private
    protected $patientRow = null;

    public function mount(): void
    {
        // Latest active patient for display only (no ID param)
        $this->patientRow = DB::table('patients')
            ->where('is_active', 1)
            ->orderByDesc(DB::raw('COALESCE(updated_at, created_at, id)'))
            ->first();

        $this->patientName = 'Emily Davis';

        $this->loadConflicts();
    }

    public function render()
    {
        return view('livewire.patient-header');
    }

    public function loadConflicts(): void
    {
        $rows = DB::table('conflicts')
            ->orderByDesc('risk_score')
            ->orderByDesc('created_at')
            ->where('status', 0)
            ->limit(4)
            ->get(['id','kind','severity','scope','risk_score','reason','orders','created_at']);

        $this->conflicts = $rows->map(function ($r) {
            $arr = (array) $r;
            $arr['orders'] = $this->decodeJsonSafe($arr['orders'] ?? null);
            return $arr;
        })->all();
    }

    public function approveConflict(int $id): void
    {
        DB::table('conflicts')->where('id', $id)->update([
            'status'      => 1,
            'updated_at'      => now(),
        ]);
        $this->loadConflicts();
        $this->dispatchBrowserEvent('toast', ['type' => 'success', 'message' => 'Conflict approved.']);
    }

    public function rejectConflict(int $id): void
    {
        DB::table('conflicts')->where('id', $id)->update([
            'status'      => 0,
            'updated_at'      => now(),
        ]);
        $this->loadConflicts();
        $this->dispatchBrowserEvent('toast', ['type' => 'info', 'message' => 'Conflict rejected.']);
    }

    protected function decodeJsonSafe($value)
    {
        if (is_array($value)) return $value;
        if (!is_string($value) || $value === '') return null;
        try {
            return json_decode($value, true, 512, JSON_THROW_ON_ERROR);
        } catch (\Throwable $e) {
            return null;
        }
    }
}
