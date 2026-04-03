{{-- S-4 PEG/Caprylate stage – line + heat-map --}}
<div>
    {{-- timeframe presets --}}
    <div class="flex space-x-2 mb-3">
        @foreach ([10=>'10 min',30=>'30 min',60=>'1 hr',120=>'2 hr'] as $m=>$lbl)
            <button onclick="loadStageChart({{ $m }})"
                    class="px-3 py-1 border rounded bg-gray-200 hover:bg-gray-300">
                {{ $lbl }}
            </button>
        @endforeach
    </div>

    {{-- main trend lines --}}
    <div class="w-full overflow-x-auto">
        <div style="min-width:1200px">
            <canvas id="s4Chart" height="350"></canvas>
        </div>
    </div>

    {{-- lane-by-lane PEG-colour heat-map --}}
    <div style="min-width:1400px">
        <canvas id="s4DoseMap" height="170"></canvas>
        <div id="heatmapLegend" style="display: flex; align-items: center; margin-top: 8px;">
    </div>

    {{-- nav buttons --}}
    <div class="flex justify-between my-4">
        <button onclick="loadStageChart(null,'previous')" class="px-3 py-1 border rounded">
            ← Previous
        </button>
        <button onclick="loadStageChart(null,'next')"     class="px-3 py-1 border rounded">
            Next →
        </button>
    </div>

    {{-- optional legend for 21 lanes --}}
    <!-- <ul id="laneLegend" class="flex flex-wrap text-xs"></ul> -->

    {{-- shared JS helper (just passes IDs & endpoint) --}}
    @include('partials.heatmap-script',[
        'chartId'  => 's4Chart',
        'mapId'    => 's4DoseMap',
        'endpoint' => '/admin/s4-chart-data',
        'legendId' => 'laneLegend'
    ])
</div>
