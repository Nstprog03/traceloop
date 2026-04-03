@extends('layouts.app') <!-- or your base layout -->

@section('content')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
     <!-- <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> -->
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-annotation@1.4.0/dist/chartjs-plugin-annotation.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-adapter-date-fns"></script>
    <!-- <script src="https://cdn.jsdelivr.net/npm/luxon@3.4.3/build/global/luxon.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-adapter-luxon@1.3.1/dist/chartjs-adapter-luxon.umd.js"></script> -->


<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <!-- Real-time dosing viewer -->
    <div>
        <h2 class="text-xl font-bold mb-4">Live Dosing Monitor</h2>
        @livewire('dosing-manager')
   
        <?php //@livewire('sensor-graph') ?>
</br>
    <h2 class="text-xl font-bold mb-4">Fraction Chart</h2>
        @livewire('pf3-chart')
        </br>
    <!-- <h2 class="text-xl font-bold mb-4">Sensor Adjustment</h2> -->
        @livewire('dosing-settings-display')
    </div>

    <!-- Admin editor -->
    <div>
        <!-- <h2 class="text-xl font-bold mb-4">Dosing Settings Editor</h2> -->
    </div>
</div>
@endsection