<?php
namespace App\Http\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Cache;

class PhenotypeChips extends Component
{
    public string $patientId;
    public array  $conditions = [];   // [code=>ω,…]
    public ?array $drawer     = null; // clicked condition

    protected $listeners = ['phenotypeUpdated'=>'load'];

    public function mount(string $patientId) { $this->patientId=$patientId; $this->load(); }

    public function load(): void
    {
        $this->conditions = Cache::get("icd10:{$this->patientId}", []);
    }

    public function open(string $code): void
    {
        $raw = Cache::get("icd10:{$this->patientId}")[$code] ?? 1.0;
        $this->drawer = ['code'=>$code,'omega'=>$raw];
    }

    public function close(): void { $this->drawer=null; }

    public function snooze(string $code): void
    {
        Cache::put("icd10_override:{$this->patientId}:$code", 1.0, now()->addHours(2));
        $this->close();
        $this->load();
    }

    public function render() { return view('livewire.phenotype-chips'); }
}
