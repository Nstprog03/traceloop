<?php
// app/Http/Livewire/ConflictBanner.php
namespace App\Http\Livewire;

use Livewire\Component;
use App\Services\AckService;
use Illuminate\Support\Facades\Gate;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use App\Models\Conflicts; // keep as-is

class ConflictBanner extends Component
{
    public string $loopId = '';
    public string $policyTag = '';
    public string $recommendation = '';
    public bool   $requiresAck = false;
    public bool   $acknowledged = false;
    public bool   $saving = false;
    public ?int   $conflictId = null;

    protected $listeners = ['conflictRaised' => 'hydrateBanner'];

    // Remove validation from mount; we set values after fetching.
    public function mount(): void
    {
        $this->loadLatestConflict();
    }

    public function loadLatestConflict(): void
    {
        // Latest unresolved conflict (status = 0). Adjust filters as needed.
        $conflict = Conflicts::query()
            ->where('status', 0)          // open
            ->latest('id')                // newest by id
            ->first();

        if (!$conflict) {
            // nothing to show
            $this->loopId = '';
            $this->policyTag = '';
            $this->recommendation = '';
            $this->requiresAck = false;
            $this->conflictId = null;
            return;
        }

        $this->conflictId = $conflict->id;

        // Map columns → banner fields
        $sev = strtolower((string) $conflict->severity);

        $this->loopId         = (string)($conflict->scope ?? $conflict->sensor_reading_id ?? '');
        $this->policyTag      = (string)($conflict->kind ?? '');
        $this->recommendation = $this->pickRecommendation($conflict->reason, $conflict->orders);
        $this->requiresAck    = in_array($sev, ['high','critical'], true);
    }

    // 🔹 Added: matches your $listeners. If a scope is provided, load by it; else fallback to latest.
    public function hydrateBanner(?string $loopOrScope = null): void
    {
        $query = Conflicts::query()->where('status', 0);

        if ($loopOrScope !== null && $loopOrScope !== '') {
            $query->where('scope', $loopOrScope);
        }

        $conflict = $query->latest('id')->first();

        if (!$conflict) {
            $this->loopId = '';
            $this->policyTag = '';
            $this->recommendation = '';
            $this->requiresAck = false;
            $this->conflictId = null;
            $this->acknowledged = false;
            return;
        }

        $this->conflictId = $conflict->id;

        $sev = strtolower((string) $conflict->severity);

        $this->loopId         = (string)($conflict->scope ?? $conflict->sensor_reading_id ?? '');
        $this->policyTag      = (string)($conflict->kind ?? '');
        $this->recommendation = $this->pickRecommendation($conflict->reason, $conflict->orders);
        $this->requiresAck    = in_array($sev, ['high','critical'], true);

        // reset UI state for a new banner
        $this->acknowledged = false;
        $this->resetErrorBag();
    }

    private function pickRecommendation(?string $reason, $orders): string
    {
        $reason = trim((string)($reason ?? ''));
        if ($reason !== '') return $reason;

        // fallback: first rule name in orders JSON
        if (is_array($orders) && isset($orders[0]['rule']) && $orders[0]['rule']) {
            return (string)$orders[0]['rule'];
        }
        // if orders is still JSON string (no Eloquent cast), try decode:
        if (is_string($orders)) {
            $arr = json_decode($orders, true);
            if (json_last_error() === JSON_ERROR_NONE && isset($arr[0]['rule'])) {
                return (string)$arr[0]['rule'];
            }
        }
        return 'Conflict detected';
    }

    public function acknowledge(AckService $acks): void
    {
        if (!$this->requiresAck || $this->acknowledged || $this->saving) {
            return;
        }

        $this->saving = true;
        $this->resetErrorBag();

        try {
            // fetch active patient id
            $patientId = \DB::table('patients')->where('is_active', 1)->value('id');
            if (!$patientId) {
                $this->addError('ack', 'No active patient found.');
                return;
            }

            $acks->record(
                patientId  : (string) $patientId,
                loopId     : $this->loopId,
                policyTag  : $this->policyTag,
                event      : 'ACK',
                userId     : auth()->user()?->badge ?? 'CLI',
                conflictId : $this->conflictId,
            );

            $this->acknowledged = true;

            // Notify other Livewire components:
            $this->emit('ackNow', $this->loopId, $this->policyTag);

            // Fire a browser event for JS (Alpine/vanilla listeners):
            $this->dispatchBrowserEvent('ack-now', [
                'loopId'    => $this->loopId,
                'policyTag' => $this->policyTag,
            ]);
        } catch (\Throwable $e) {
            $this->addError('ack', 'Could not record acknowledgement. Please try again.');
            report($e);
        } finally {
            // 🔹 ensure the button re-enables even on failure
            $this->saving = false;
        }
    }

    public function render()
    {
        return view('livewire.conflict-banner');
    }
}
