<div x-data="{ show:true }" x-show="show" class="alert alert-warning d-flex justify-content-between align-items-center mb-2">
    <span>
        ⚠ <strong>{{ $policyTag }}</strong> — {{ $recommendation }}
    </span>

    @if($requiresAck && !$acknowledged)
        <button
            class="btn btn-sm btn-primary"
            wire:click="acknowledge"
        >✔ Acknowledge</button>
    @elseif($acknowledged)
        <span class="badge badge-success">Acknowledged</span>
    @endif
</div>
