/* -------------------------------------------------------------------------
| Blade View: resources/views/livewire/dose-decision.blade.php
|-------------------------------------------------------------------------- */
?>
<div class="space-y-4" wire:init="loadConflicts">
    @foreach($conflicts as $conflict)
        <article class="bg-white shadow rounded p-4">
            <header class="flex items-center">
                <!-- Pyramid status icon -->
                @include('livewire.partials.pyramid', ['layers' => $conflict->layers])

                <div class="ml-3 flex-1">
                    <h2 class="text-lg font-semibold">{{ $conflict->summary }}</h2>
                    <p class="text-xs text-gray-500">{{ $conflict->occurred_at->format('H:i:s') }}</p>
                </div>

                <button class="text-indigo-600 text-sm" wire:click="toggle({{ $conflict->id }})">
                    {{ $expanded[$conflict->id] ?? false ? 'Hide' : 'Explain' }}
                </button>
            </header>

            <!-- Decision tree explanation -->
            @if($expanded[$conflict->id] ?? false)
                <x-tree :nodes="$conflict->toDecisionTree()" />

                @if($conflict->requires_approval)
                    <button class="mt-3 px-4 py-2 bg-red-600 text-white rounded" wire:click="requestApproval({{ $conflict->id }})">
                        Approve Dose Change
                    </button>
                @endif
            @endif
        </article>
    @endforeach

    <!-- Approval modal -->
    <x-jet-dialog-modal wire:model="showApprovalModal" maxWidth="lg">
        <x-slot name="title">Dose Change Approval Required</x-slot>

        <x-slot name="content">
            @if($selectedConflict)
                <div class="mb-4 flex items-center space-x-3">
                    @include('livewire.partials.pyramid', ['layers' => $selectedConflict->layers])
                    <span>{{ $selectedConflict->approval_reason }}</span>
                </div>

                <x-tree :nodes="$selectedConflict->toDecisionTree()" />
            @endif
        </x-slot>

        <x-slot name="footer">
            <x-jet-secondary-button wire:click="$set('showApprovalModal', false)">Cancel</x-jet-secondary-button>
            <x-jet-button wire:click="approve">Approve</x-jet-button>
        </x-slot>
    </x-jet-dialog-modal>
</div>
