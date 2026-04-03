@extends('layouts.app')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <!-- ICU Dashboard viewer -->
    <div>
        <h2 class="text-xl font-bold mb-4">ICU Dashboard</h2>
		<livewire:conflict-hierarchy :decision-id="$selectedDecisionId" x-data x-init="window.conflictsCmpId = $wire.id()"  {{-- capture the component id --}}/>
    </div>
</div>
@endsection
