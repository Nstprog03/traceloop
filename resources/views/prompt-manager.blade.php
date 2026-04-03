@extends('layouts.app')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <!-- ICU Dashboard viewer -->
    <div>
        <h2 class="text-xl font-bold mb-4">AI Prompts</h2>
        @livewire('prompt-manager')
    </div>

    <!-- Admin editor -->
    <div>
        <!-- <h2 class="text-xl font-bold mb-4">Dosing Settings Editor</h2> -->
        {{-- Future editor content goes here --}}
    </div>
</div>
@endsection
