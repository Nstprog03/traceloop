@extends('layouts.app')

@section('content')
<div class="max-w-screen-xl mx-auto p-4">

  <!-- Time-range buttons -->
  <div class="flex gap-2 mb-4">
    @foreach ([10=>'10 min',30=>'30 min',60=>'1 hr',120=>'2 hr', 360 => '6 hr', 1440 => '24 hr'] as $m=>$lbl)
      <button onclick="loadChart({{ $m }})"
              class="{{ $m }}-time px-3 py-1 time-label bg-gray-200 border rounded"
              data-min="{{ $m }}">{{ $lbl }}</button>
    @endforeach
  </div>

  <div class="w-full overflow-x-auto"><div style="min-width:1400px">
      <canvas id="s3Chart" height="400"></canvas>
  </div></div>

  <div style="width:88%"><canvas id="doseMap" height="100"></canvas></div>
  <!-- <ul id="laneLegend" class="flex flex-wrap text-xs mt-1"> -->
    <!-- JS will fill this -->
  <!-- </ul> -->
  <!-- Nav buttons -->
  <div class="flex justify-between my-4">
    <button onclick="loadChart(null,'previous')" class="px-3 py-1 border rounded">← Previous</button>
    <button onclick="loadChart(null,'next')"     class="px-3 py-1 border rounded">Next →</button>
  </div>


</div>

{{-- ─── libs ────────────────────────────────────────────────────────── --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-annotation@latest"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-zoom@latest"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-chart-matrix@latest"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-adapter-date-fns"></script>
<script>
   Chart.register(
    window['chartjs-chart-matrix'],      // matrix element
    window['chartjs-plugin-annotation'], // annotations
    window['chartjs-plugin-zoom']        // zoom & pan
  );
</script>

{{-- ─── heat-map & trend JS ─────────────────────────────────────────── --}}
@include('partials.s3-heatmap-script')
@endsection
