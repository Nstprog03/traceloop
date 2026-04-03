@extends('layouts.app')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <!-- ICU Dashboard viewer -->
    <div>
        <h2 class="text-xl font-bold mb-4">ICU Dashboard</h2>
        <!-- <div class="flex gap-2 mt-4">
            <button id="btn-1"  class="px-4 py-1 bg-gray-500 text-white rounded" title="Last 1 minutes">1m</button>
            <button id="btn-30"  class="px-4 py-1 bg-gray-500 text-white rounded" title="Last 30 minutes">30m</button>
            <button id="btn-60"  class="px-4 py-1 bg-blue-500 text-white rounded" title="Last 1 hour">1h</button>
            <button id="btn-360" class="px-4 py-1 bg-gray-500 text-white rounded" title="Last 6 hours">6h</button>
        </div> -->
        @livewire('icu-dashboard-live')
    </div>

    <!-- Admin editor -->
    <div>
        <!-- <h2 class="text-xl font-bold mb-4">Dosing Settings Editor</h2> -->
        {{-- Future editor content goes here --}}
    </div>
</div>
@endsection
