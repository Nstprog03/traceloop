@extends('layouts.app') <!-- or your base layout -->

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <!-- Real-time dosing viewer -->
    <div>
     <h2 class="text-xl font-bold mb-4">Stage Duration Editor</h2>
        @livewire('admin.stage-duration-editor')
    </div>

    <!-- Admin editor -->
    <div>
        <!-- <h2 class="text-xl font-bold mb-4">Dosing Settings Editor</h2> -->
    </div>
</div>
@endsection