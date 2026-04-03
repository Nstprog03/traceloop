@php
	use Illuminate\Support\Str;

	// Normalizer: lower-case, squish spaces, normalize " / " and "/" to single "/"
	$norm = fn ($s) => Str::of($s)->lower()->squish()
		->replace(' / ', '/')->replace(' /', '/')->replace('/ ', '/')
		->toString();

	// Build normalized copies (keys only) so lookups are consistent
	$domainSensorsN = collect($domainSensors ?? [])->mapWithKeys(
		fn ($v, $k) => [$norm($k) => collect($v)]
	);
	$domainColorsN = collect($domainColors ?? [])->mapWithKeys(
		fn ($v, $k) => [$norm($k) => $v]
	);
	@endphp

<div wire:ignore class="row justify-content-center mt-5">
  @foreach ($domainColorsN as $labelKey => [$rBase, $gBase, $bBase])
    @php
      // Nicer label from original map if available via normalizer
      $displayLabel = collect($domainColors)->keys()->first(fn ($k) => $norm($k) === $labelKey) ?? $labelKey;

      if ($displayLabel === 'Cardiovascular') {
          $rBase = 95;
          $gBase = 177;
          $bBase = 255;
      }

      // Get sensors (cap to 6)
      $sensors = $domainSensorsN->get($labelKey, collect())->take(6);
      $count   = $sensors->count();

      // Header color from average intensity
      $avgI = $count ? max(min($sensors->avg('intensity'), 1), 0) : 0;
      $fH   = 0.3 + ($avgI * 0.7);
      $rH = $rBase;
	  $gH = $gBase;
	  $bH = $bBase;
      $lum  = 0.2126*$rH + 0.7152*$gH + 0.0722*$bH;
      $headerText = $lum > 160 ? '#111' : '#fff';
    @endphp

    <div class="col-md-2 col-sm-4 col-6 mb-3">
      <section class="panel" aria-label="{{ $displayLabel }}">
        <div class="panel__header" style="background:rgb({{ $rH }},{{ $gH }},{{ $bH }});color:{{ $headerText }};">
          {{ $displayLabel }}
        </div>

        <div class="panel__body">
          <div class="bar-left" style="background:rgb({{ $rH }},{{ $gH }},{{ $bH }});"></div>

          <div class="grid-wrap">
            <div class="grid">
              @foreach ($sensors as $sensor)
                @php
                $intensity = is_array($sensor) ? ($sensor['intensity'] ?? 0) : ($sensor->intensity ?? 0);
                $name = is_array($sensor) ? ($sensor['name'] ?? 0) : ($sensor->name ?? 0);
                $value = is_array($sensor) ? ($sensor['value'] ?? 0) : ($sensor->value ?? 0);
                  $f = 0.6 + ($intensity * 0.4);
                  $r = intval($rBase * $f);
                  $g = intval($gBase * $f);
                  $b = intval($bBase * $f);
                  $strongBorder = "2px solid rgba($r,$g,$b,0.55)";
                  $lightBorder  = "1px solid rgba($r,$g,$b,0.25)";
                @endphp
                <div
                  class="sq"
                  id="sensor-{{ $name }}"
                  title="{{ $name }}: {{ round($value, 2) }} (i={{ round($intensity, 2) }})"
                  style="background:rgb({{ $r }},{{ $g }},{{ $b }});border: {{ $intensity >= $threshold ? $strongBorder : $lightBorder }};"
                ></div>
              @endforeach

              {{-- Pad to exactly 6 boxes, tinted by domain color and visibly “No data” --}}
              @for ($i = $count; $i < 6; $i++)
                <div
                  class="sq sq--empty"
                  title="No data"
                  style="
                    background: rgba({{ $rBase }}, {{ $gBase }}, {{ $bBase }}, 0.12);
                    border: 1px dashed rgba({{ $rBase }}, {{ $gBase }}, {{ $bBase }}, 0.35);
                  "
                >
                  <span class="sq__nodata" title="No data"></span>
                </div>
              @endfor
            </div>
          </div>

          <div class="bar-right" style="background:rgb({{ $rH }},{{ $gH }},{{ $bH }});"></div>
        </div>
      </section>
    </div>
  @endforeach
</div>
<div wire:ignore class="relative w-full bg-white rounded-xl shadow overflow-x-auto p-4">
    <div class="min-w-[1200px] h-96">
        <canvas id="icuChart" height="500px"></canvas>
    </div>
</div>
<div class="flex gap-2 mt-4">
  <button id="btn-toggle-conflicts"
          class="px-4 py-1 bg-gray-500 text-white rounded"
          title="Show only conflict points on sensor lines">
    Conflicts
  </button>
</div>
<div class="flex justify-center items-center gap-4 mt-4">
    <button id="btn-up" class="px-3 py-1 bg-gray-200 rounded" style="width: 12%;">Up ↑</button>
</div>
<div class="flex justify-center items-center gap-4 mt-4" style="width: 19%;">
    <button id="btn-prev" class="px-3 py-1 bg-gray-200 rounded">← Prev</button>
    <button id="btn-next" class="px-3 py-1 bg-gray-200 rounded">Next →</button>
    <button id="btn-reset" class="px-3 py-1 bg-gray-100 rounded">Show All</button>
</div>
<div class="flex justify-center items-center gap-4 mt-4">
    <button id="btn-down" class="px-3 py-1 bg-gray-200 rounded" style="width: 12%;">Down ↓</button>
</div>

<div class="flex gap-2 mt-4">
    <button id="btn-normalized" class="px-4 py-1 bg-blue-500 text-white rounded">Normalized Dose (%)</button>
    <button id="btn-absolute" class="px-4 py-1 bg-gray-500 text-white rounded">Absolute Dose</button>
</div>

<div class="flex gap-2 mt-4">
  <button id="btn-sensor-abs"
          class="px-4 py-1 bg-gray-500 text-white rounded">Sensor Absolute</button>
  <button id="btn-sensor-pct"
          class="px-4 py-1 bg-blue-500 text-white rounded">Sensor % Ref</button>
</div>

<!-- Conflict Modal (Bootstrap 4) -->
<div class="modal fade" id="conflictModal" tabindex="-1" role="dialog" aria-labelledby="conflictModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title" id="conflictModalLabel">Conflict</h5>
        <button type="button" class="close" id="conflictModalClose" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-4 text-muted">ID</div>
            <div class="col-8 font-weight-medium" id="cf_id">—</div>
          </div>

          <div class="row mb-2">
            <div class="col-4 text-muted">Kind</div>
            <div class="col-8" id="cf_kind">—</div>
          </div>

          <div class="row mb-2">
            <div class="col-4 text-muted">Severity</div>
            <div class="col-8" id="cf_sev">—</div>
          </div>
          <div class="row mb-2">
            <div class="col-4 text-muted">Scope</div>
            <div class="col-8 font-weight-medium" id="cf_scope">—</div>
          </div>

          <div class="row mb-2">
            <div class="col-4 text-muted">Reason</div>
            <div class="col-8" id="cf_reason" style="white-space: pre-wrap;">—</div>
          </div>

          <div class="row mb-2">
            <div class="col-4 text-muted">Resolution</div>
            <div class="col-8" id="cf_resolution" style="white-space: pre-wrap;">—</div>
          </div>

          <div class="row mb-2">
            <div class="col-4 text-muted">Sensor</div>
            <div class="col-8" id="cf_sensor">—</div>
          </div>

          <div class="row mb-2">
            <div class="col-4 text-muted">When</div>
            <div class="col-8" id="cf_time">—</div>
          </div>

          <div class="row mt-3 d-none" id="cf_orders_wrap">
            <div class="col-12 text-muted">Orders</div>
            <div class="col-12">
              <pre id="cf_orders" class="border rounded p-2" style="max-height: 12rem; overflow:auto;"></pre>
            </div>
          </div>
        </div>
      </div>

      <div class="modal-footer">
        <button id="conflictModalClose2" type="button" class="btn btn-light" data-dismiss="modal">Close</button>
      </div>

    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-adapter-date-fns"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-annotation@3"></script>

<script>
       window.therapyMax = JSON.parse(@json($therapyMaxJson));
       window.sensorRanges = @json($ranges ?? []);
       window.pairingMap = @json($combination);
        let clickHandlerAttached = false;
    const colors = {
        // ... (keep your existing colors)
        Insulin: 'rgba(54, 162, 235, 1)',
        Heparin: 'rgba(255, 99, 132, 1)',
        Norepi: 'rgba(255, 206, 86, 1)',
        KCl: 'rgba(75, 192, 192, 1)',
        Protamine: 'rgba(153, 102, 255, 1)',
        CRRT: 'rgba(255, 159, 64, 1)',
        Tocilizumab: 'rgba(100, 100, 100, 1)',
        ABX: 'rgba(0, 0, 0, 1)',
        HTS: 'rgba(200, 0, 200, 1)',
        
        // Color for the secondary metric (MAP)
        MAP: 'rgba(0, 0, 255, 0.7)', // Blue
        K:            'rgba(255, 165, 0, 0.9)',    // Orange — potassium
        Na:           'rgba(30, 144, 255, 0.9)',   // Dodger blue — sodium
        IL6:          'rgba(255, 0, 255, 0.9)',    // Magenta — cytokine marker
        Pct:          'rgba(255, 69, 0, 0.9)',     // Red-orange — sepsis marker
        Glucose:      'rgba(0, 128, 0, 0.9)',      // Green — metabolic
        pH:           'rgba(148, 0, 211, 0.9)',    // Violet — acid/base
        antiXa:       'rgba(139, 0, 0, 0.9)',      // Dark red — anticoagulation
        SerumLactate: 'rgba(255, 140, 0, 0.9)',    // Deep orange — perfusion
        Creatinine:   'rgba(139, 69, 19, 0.9)',    // Brown — renal
        Platelets:    'rgba(199, 21, 133, 0.9)',   // Pink — hematology
        INR:          'rgba(220, 20, 60, 0.9)',    // Crimson — coagulation
        PaO2_FiO2:    'rgba(0, 191, 255, 0.9)',    // Cyan — oxygenation
        Temp:         'rgba(255, 215, 0, 0.9)',    // Gold — temperature
    };
    // const hiDoseDrugs = ['Heparin'];
    const dedicatedAxis = {
        Heparin: 'y-heparin',
        CRRT: 'y-crrt',
        Norepi: 'y-lowdose',
        ABX: 'y-lowdose',
        KCl: 'y-lowdose',
    };

    const desiredLegendOrder = [
        'Glucose (Sensor)',
        'Insulin Dose',
        'antiXa (Sensor)' ,
        'INR  (Sensor)',
        'Platelets  (Sensor)',
        'Heparin Dose',
        'Protamine Dose',
        'IL6 (Sensor)',
        'Pct (Sensor)',
        'Tocilizumab Dose',
        'ABX Dose',
        'K (Sensor)',
        'KCl Dose',
        'Na (Sensor)',
        'HTS Dose',
        'MAP (Sensor)',
        'SerumLactate (Sensor)',
        'Norepi Dose',
        'Creatinine (Sensor)',
        'CRRT Dose',
        'PaO2_FiO2 (Sensor)',
        'PH (Sensor)',
        'Temp (Sensor)',
        // add the rest as you like
    ];
    document.addEventListener("DOMContentLoaded", () => {
        let pctSeries = @json($chartSeries);
        let triggerMetrics = @json($triggerMetricSeries ?? []); // MAP data
        const maxRates = @json($maxRates ?? []);
        const units = @json($units ?? []);
        let selectedWindowMinutes = 1;
        let showConflicts = false; 
        

        // Define generic safety zones for the normalized Y-axis (Dose)
        const safetyBands = {
            'low_risk_pct': 30, // Dose up to 30% is generally low risk/routine
            'high_risk_pct': 60, // Dose above 60% is high risk/caution
        };
        
        // Define target and range for the plotted metric (MAP)
        const mapRange = {
            target: 65,
            high_limit: 75,
            low_limit: 60,
        };

        let showUnits = false; // toggle between normalized/absolute
        let sensorMode = 'pct'; 
        
        function toUnit(drug, pct) {
            const m = maxRates[drug] ?? 1;
            return +(pct / 100 * m).toFixed(3);
        }

        function toPct(name, value) {
            const r = (window.sensorRanges && window.sensorRanges[name]) ? window.sensorRanges[name] : null;
            if (!r || typeof r.lo !== 'number' || typeof r.hi !== 'number') return value;
            const span = Math.max(1e-6, r.hi - r.lo);
            return ((value - r.lo) / span) * 100;
        }

        function rankLegend(text) {
            // normalize " Insulin Dose " -> "Insulin Dose"
            const t = String(text).trim();
            const i = desiredLegendOrder.indexOf(t);
            return i === -1 ? Number.MAX_SAFE_INTEGER : i;
        }
        // function buildDatasets() {

        //       let datasets = Object.entries(pctSeries).map(([drug, series]) => {
        //          if (!series.length) return null;
 
        //          const data = series.map(p => ({
        //              x: p.x,
        //              y: showUnits ? toUnit(drug, +p.y) : +p.y
        //          }));

        //         return {
        //             label: `${drug} Dose`,
        //             data,
        //             yAxisID: 'y-dose',
        //             stepped: false,
        //             isSensor: false, 
        //             borderWidth: 2,
        //             borderDash: [6, 6],
        //             tension: 0.3,
        //             fill: false,
        //             borderColor: colors[drug] || 'rgba(0,0,0,0.3)',
        //             segment: {
        //                 // Removed complex segment coloring to simplify for the single chart
        //             },
        //             pointRadius: 0
        //         };
        //     }).filter(Boolean);

        //     // 2) Sensor datasets (right axis)
        //     for (const [metricName, dataPoints] of Object.entries(triggerMetrics)) {
        //         if (!dataPoints.length) continue;

        //         const mapped = dataPoints.map(p => {
        //             const native = Number(p.y);
        //             // prefer DB percentage when available, else fallback to JS calc
        //             const pctVal = (typeof p.pct === 'number') ? p.pct : toPct(metricName, native);
        //             const y = (sensorMode === 'pct') ? pctVal : native;
        //             return {
        //                 id: p.id,
        //                 x: p.x,
        //                 y,
        //                 nativeVal: native,
        //                 pctVal,
        //                 conflictId: p.conflict_id ?? p.conflictId ?? null // accept either key casing
        //             };
        //         });
        //         const isOn = showConflicts;
        //         const pointRadiusArr = mapped.map(p => {
        //             return isOn ? (p.conflictId ? 5 : 0) : 1;
        //         });

        //         const pointStyleArr = mapped.map(p =>
        //         isOn && p.conflictId ? 'triangle' : 'circle'
        //         );

        //         const pointBorderColorArr = mapped.map(p =>
        //         isOn && p.conflictId
        //             ? 'rgba(220,53,69,1)' // red outline only when ON
        //             : (colors[metricName] || 'rgba(0,0,0,0.7)')
        //         );

        //         const pointBackgroundColorArr = mapped.map(p =>
        //         isOn && p.conflictId
        //             ? 'rgba(220,53,69,0.15)' // faint fill only when ON
        //             : 'transparent'
        //         );


        //         datasets.push({
        //             label: `${metricName} (Sensor)`,
        //             data: mapped,
        //             yAxisID: 'y-metric',
        //             isSensor: true,
        //             borderColor: colors[metricName] || 'rgba(0,0,0,0.3)',
        //             backgroundColor: 'transparent',
        //             borderWidth: 2,
        //             pointRadius: pointRadiusArr,
        //             pointStyle: pointStyleArr,
        //             pointBorderColor: pointBorderColorArr,
        //             pointBackgroundColor: pointBackgroundColorArr,
        //             tension: 0.2,
        //             // dim the whole line a bit when conflicts-only view is on (optional)
        //             borderDash: showConflicts ? [] : [],
        //             borderColorOpacity: 1
        //         });
        //     }

            
        //     return datasets;
        // }
        function buildDatasets() {
  // 1) therapy dose datasets (unchanged)
            let datasets = Object.entries(pctSeries).map(([drug, series]) => {
                if (!series.length) return null;
                const data = series.map(p => ({
                x: p.x,
                y: showUnits ? toUnit(drug, +p.y) : +p.y
                }));
                return {
                label: `${drug} Dose`,
                data,
                yAxisID: 'y-dose',
                stepped: false,
                isSensor: false,
                borderWidth: 2,
                borderDash: [6, 6],
                tension: 0.3,
                fill: false,
                borderColor: colors[drug] || 'rgba(0,0,0,0.3)',
                pointRadius: 0
                };
            }).filter(Boolean);

            // 2) sensor datasets + (optional) conflicts overlay
            for (const [metricName, dataPoints] of Object.entries(triggerMetrics)) {
                if (!dataPoints.length) continue;

                const mapped = dataPoints.map(p => {
                const native = Number(p.y);
                const pctVal = (typeof p.pct === 'number') ? p.pct : toPct(metricName, native);
                const y = (sensorMode === 'pct') ? pctVal : native;
                return {
                    id: p.id,
                    x: p.x,
                    y,
                    nativeVal: native,
                    pctVal,
                    conflictId: p.conflict_id ?? p.conflictId ?? null
                };
                });

                const isOn = showConflicts;

                // markers for the main sensor line
                const pointRadiusArr = mapped.map(p => isOn ? (p.conflictId ? 0 : 0) : 1);
                const pointStyleArr  = mapped.map(p => 'circle');
                const pointBorderColorArr = mapped.map(p =>
                colors[metricName] || 'rgba(0,0,0,0.7)'
                );
                const pointBackgroundColorArr = mapped.map(() => 'transparent');

                // IMPORTANT: keep hit radius so normal mode clicks work
                const pointHitRadiusArr = mapped.map(p => isOn ? 0 : 3);

                // main sensor line
                datasets.push({
                label: `${metricName} (Sensor)`,
                data: mapped,
                yAxisID: 'y-metric',
                isSensor: true,
                type: 'line',
                borderColor: colors[metricName] || 'rgba(0,0,0,0.3)',
                backgroundColor: 'transparent',
                borderWidth: 2,
                pointRadius: pointRadiusArr,
                pointHitRadius: pointHitRadiusArr,
                pointStyle: pointStyleArr,
                pointBorderColor: pointBorderColorArr,
                pointBackgroundColor: pointBackgroundColorArr,
                tension: 0.2
                });

                // 👉 conflicts overlay (points-only) shown ONLY when toggle is ON
                if (isOn) {
                const conflictPoints = mapped
                    .filter(p => !!p.conflictId)
                    .map(p => ({
                    x: p.x,
                    y: p.y,
                    id: p.conflictId,   // conflict id (for click)
                    metric: metricName
                    }));

                if (conflictPoints.length) {
                    datasets.push({
                    label: `${metricName} Conflicts`,
                    data: conflictPoints,
                    yAxisID: 'y-metric',
                    isConflict: true,          // <-- used by click handler
                    type: 'scatter',
                    showLine: false,
                    pointRadius: 6,
                    pointHitRadius: 10,
                    pointStyle: 'triangle',
                    pointBorderColor: 'rgba(220,53,69,1)',
                    pointBackgroundColor: 'rgba(220,53,69,0.15)',
                    order: 9999               // render on top
                    });
                }
                }
            }

            return datasets;
        }


        function buildConflictAnnotationsFromDatasets(datasets) {
        if (!showConflicts) return {};
        const anns = {};
        for (const ds of datasets) {
            if (!ds?.isSensor) continue;
            for (const p of ds.data) {
            if (!p?.conflictId) continue;
            const key = `cf_${p.conflictId}_${ds.label}`;
            anns[key] = {
                type: 'line',
                xMin: p.x, xMax: p.x,
                borderDash: [2, 2],
                borderWidth: 2,
                borderColor: 'rgba(220,53,69,0.9)',
                label: {
                enabled: true,
                position: 'start',
                content: `⚑ conflict #${p.conflictId}`,
                rotation: -90,
                backgroundColor: 'rgba(255,255,255,0.75)',
                color: '#000',
                font: { size: 10, weight: 'bold' }
                }
            };
            }
        }
        return anns;
        }
        
        function buildAnnotations() {
            const annotations = {};

            // Strategy 2: SAFETY BANDS for Primary Dose Axis (Normalized)
            if (!showUnits) {
                // High Risk Zone (Red) - Dose > 60%
                annotations.highRisk = {
                    type: 'box',
                    yMin: safetyBands.high_risk_pct,
                    yMax: 100, // Max of the normalized scale
                    backgroundColor: 'rgba(255, 99, 132, 0.15)', // Light Red
                    yScaleID: 'y-dose',
                    label: { content: 'High Risk Zone', enabled: true, position: 'end' }
                };
                // Low Risk Zone (Green) - Dose 0-30%
                annotations.lowRisk = {
                    type: 'box',
                    yMin: 0,
                    yMax: safetyBands.low_risk_pct,
                    backgroundColor: 'rgba(75, 192, 192, 0.15)', // Light Green
                    yScaleID: 'y-dose',
                };
            }
            
            // Strategy 3: TARGET LINES for Secondary Metric Axis (MAP)
            if (triggerMetrics.MAP && triggerMetrics.MAP.length > 0) {
                // MAP Target Line
                annotations.mapTarget = {
                    type: 'line',
                    yMin: mapRange.target,
                    yMax: mapRange.target,
                    borderColor: colors.MAP,
                    borderWidth: 2,
                    borderDash: [6, 6],
                    yScaleID: 'y-metric',
                    label: {
                        content: sensorMode === 'pct'
                          ? `MAP Target ${mapRange.target} (${Math.round(toPct('MAP', mapRange.target))}%)`
                          : `MAP Target ${mapRange.target}`,
                        enabled: true, position: 'start'
                    }
                };
            }
            
            return annotations;
        }

        function computeYmax(datasets, axisID) {
            const relevantData = datasets.flatMap(d => {
                // Filter data only for the requested axis
                  if (d.yAxisID === axisID) {
                     return d.data.map(p => Number.isFinite(p.y) ? p.y : 0);
                 }
                return [];
            });

            const maxVal = relevantData.length ? Math.max(...relevantData) : 0;
            return Math.ceil((maxVal || 1) * 1.05);
        }

        const ctx = document.getElementById('icuChart').getContext('2d');
        let chart;

        function drawChart() {
            const datasets = buildDatasets();
            const baseAnnotations = buildAnnotations();
            const annotations = !showConflicts
                ? { ...baseAnnotations, ...buildConflictAnnotationsFromDatasets(datasets) }
                : baseAnnotations;
            
            // Calculate maxes for both axes separately
            const yDoseMax = showUnits ? computeYmax(datasets, 'y-dose') : 100; // Normalized is max 100
             const yHeparinMax = showUnits ? computeYmax(datasets, 'y-heparin') : 1;
            const yCrrtMax    = showUnits ? computeYmax(datasets, 'y-crrt') : 1;         // hidden, no impact
            const yMetricMax = computeYmax(datasets, 'y-metric');
            const yLowdoseMax = 10; 

            if (chart) {
                // console.log(datasets);
                chart.data.datasets = datasets;
                chart.options.scales['y-dose'].max = yDoseMax;
                chart.options.scales['y-dose'].title.text = showUnits ? "Dose (Absolute Units)" : "Dose (% of max)";
                chart.options.scales['y-dose'].title.text = showUnits ? "Dose (Absolute Units)" : "Dose (% of max)";
                chart.options.scales['y-metric'].beginAtZero = (sensorMode === 'pct');
                chart.options.scales['y-metric'].max = yMetricMax;
                chart.options.scales['y-metric'].title.text =
                    sensorMode === 'pct' ? "Sensor (% of reference)" : "Sensor (native units)";
                chart.options.plugins.annotation.annotations = annotations;
                applyRunningWindow(chart, selectedWindowMinutes);
            } else {
                chart = new Chart(ctx, {
                    type: 'line',
                    data: { datasets },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        animation: false,
                        parsing: { xAxisKey: 'x', yAxisKey: 'y' },
                        spanGaps: true,
                        scales: {
                            x: {
                            type: 'time',
                            bounds: 'data',         // ← IMPORTANT: clamp to data, not “nice” ticks
                            offset: false,          // ← no extra padding
                            ticks: { source: 'auto', autoSkip: true, maxTicksLimit: 20 },
                            time:  {
                                unit: 'second',                // ← seconds on the axis
                                stepSize: 5,                   // tick every 5 seconds
                                displayFormats: {
                                    second: 'HH:mm:ss'          // tick label format
                                },
                                tooltipFormat: 'HH:mm:ss'      // tooltip format
                                }
                            },
                            'y-dose': { // Primary Y-Axis (Dose) - Y1
                                position: 'left',
                                beginAtZero: true,
                                max: yDoseMax,
                                title: { display: true, text: 'Dose (% of max)' }
                            },
                            'y-metric': { // Secondary Y-Axis (Metric) - Y2
                                position: 'right',
                                beginAtZero: false,
                                max: yMetricMax,
                                title: { display: true, text: 'MAP (mmHg)' },
                                grid: { drawOnChartArea: false } // Only grid lines for primary dose axis
                            },
                        },
                        plugins: {
                            legend: { 
                                position: 'bottom',
                                align: 'start', 
                                labels: {
                                    sort: (a, b) => rankLegend(a.text) - rankLegend(b.text),
                                     font: {
                                            size: 18,                // << bigger
                                            weight: '700',           // << bold
                                            family: 'inherit'        // optional: match page font
                                    },
                                    // 2) Make markers squarish (see next section for two options)
                                    // Option A: classic colored squares
                                    boxWidth: 14,
                                    boxHeight: 14,
                                     generateLabels: function(chart) {
                                        const labels = Chart.defaults.plugins.legend.labels.generateLabels(chart);
                                        return labels.map(label => {
                                            const ds = chart.data.datasets[label.datasetIndex];
                                            if (ds.borderDash && ds.borderDash.length) {
                                                label.lineDash = ds.borderDash; // shows dotted legend line
                                            }
                                            return label;
                                        });
                                    }

                                    // Option B (alternative): use point styles (requires dataset.pointStyle)
                                    // usePointStyle: true,              // uncomment if using Option B
                                    // pointStyleWidth: 14,              // Chart.js v4 uses 'pointStyleWidth'
                                    // padding: 12,
                                }, 
                            },
                            // legendIndent: { left: 24 }, // custom plugin below
                            tooltip: {
                                titleFont:  { size: 20, weight: '700', family: 'inherit' },
                                bodyFont:   { size: 20, weight: '500', family: 'inherit' },
                                footerFont: { size: 20, weight: '500', family: 'inherit' },  // space between color box and te
                                intersect: false,
                                mode: 'nearest',
                                callbacks: {
                                    label: (ctx) => {
                                        const ds = ctx.dataset;
                                        if (ds.isSensor) {
                                            const raw = ctx.raw?.nativeVal ?? ctx.parsed.y;
                                            const pct = ctx.raw?.pctVal;
                                            if (sensorMode === 'pct') {
                                                return (typeof pct === 'number')
                                                ? `${ds.label}: ${raw.toFixed(2)} (${pct.toFixed(1)}%)`
                                                : `${ds.label}: ${raw.toFixed(2)} (${ctx.parsed.y.toFixed(1)}%)`;
                                            }
                                            return `${ds.label}: ${raw.toFixed(2)}`;
                                        }
                                        // doses
                                        return showUnits
                                        ? `${ds.label}: ${ctx.parsed.y.toFixed(3)}`
                                        : `${ds.label}: ${ctx.parsed.y.toFixed(1)}%`;
                                    }
                                }
                            },
                            annotation: { annotations }
                        },
                        elements: {
                            line: { tension: 0 },
                            point: { radius: 0 }
                        }
                    }
                });
                applyRunningWindow(chart, selectedWindowMinutes);
                 attachCanvasClickHandler();
            }
        }

         const tfButtons = {
            1:  document.getElementById('btn-1'),
            5:  document.getElementById('btn-5'),
            15:  document.getElementById('btn-15'),
            30: document.getElementById('btn-30'),
        };

        function setActiveTfButton(active) {
        [1,5, 15, 30].forEach(mins => {
            tfButtons[mins]?.classList.toggle('bg-blue-500', mins === active);
            tfButtons[mins]?.classList.toggle('bg-gray-500', mins !== active);
        });
        }
        function changeWindow(minutes) {
            selectedWindowMinutes = minutes;
            setActiveTfButton(minutes);
            drawChart();
            // call the public method
            Livewire.find(document.querySelector('[wire\\:id]').getAttribute('wire:id'))
                    .call('setWindowMinutes', minutes);
        }

        tfButtons[1]?.addEventListener('click', () => changeWindow(1));
        tfButtons[5]?.addEventListener('click', () => changeWindow(5));
        tfButtons[15]?.addEventListener('click', () => changeWindow(15));
        tfButtons[30]?.addEventListener('click', () => changeWindow(30));

        // Initial state for timeframe buttons
            setActiveTfButton(selectedWindowMinutes);

         function zoomYAxis(therapyKey) {
            if (!chart) return;

            const axisID = 'y-dose';
            const yAxis  = chart.options.scales[axisID];
            if (!yAxis)  return;

            // ② compute max value in that series
            // const seriesMax = Math.max(...ds.data);
            const defaultMax = showUnits
                ? computeYmax(chart.data.datasets, axisID)
                : (axisID === 'y-dose' ? 100 : computeYmax(chart.data.datasets, axisID));

            const max = window.therapyMax?.[therapyKey] ?? defaultMax;
            // const max = seriesMax || 1;                // avoid 0-division

            // ③ adjust axis
            yAxis.min            = 0;
            yAxis.max            = max * 1.10;         // 10 % head-room
            yAxis.ticks.stepSize = niceStep(max);      // helper below

             chart.data.datasets.forEach(ds => {
                //  console.log('Highlight dataset', ds);
                if (normalise(ds.label) === therapyKey) {
                    ds.borderWidth = 10;                // highlight this line
                } else {
                    ds.borderWidth = 1;                 // reset others
                }
            });

            chart.update('active');
        }

        function applyRunningWindow(chart, windowMinutes = 1) {
            if (!chart || !chart.data?.datasets?.length) return;

            const windowMs = windowMinutes * 60 * 1000;
            const times = [];

            // collect ALL timestamps
            for (const ds of chart.data.datasets) {
                if (!ds || !Array.isArray(ds.data)) continue;
                for (const p of ds.data) {
                const t = typeof p?.x === 'number' ? p.x : Date.parse(p?.x);
                if (Number.isFinite(t)) times.push(t);
                }
            }
            if (!times.length) return;

            const lastX = Math.max(...times);
            const minX  = lastX - windowMs;

            // ✅ Trim both sides: keep only [minX, lastX]
            chart.data.datasets.forEach(ds => {
                ds.data = ds.data.filter(p => {
                const t = typeof p?.x === 'number' ? p.x : Date.parse(p?.x);
                return Number.isFinite(t) && t >= minX && t <= lastX;
                });
            });

            // ✅ Hard clamp with numbers (ms), not Date objects
            chart.options.scales.x.min = minX;
            chart.options.scales.x.max = lastX;
            chart.options.scales.x.suggestedMin = undefined;
            chart.options.scales.x.suggestedMax = undefined;

            // ✅ Make ticks play nice with a short window
            const timeCfg = chart.options.scales.x.time || (chart.options.scales.x.time = {});
            timeCfg.unit = 'minute';
            timeCfg.stepSize = windowMinutes >= 5 ? 5 : 1; // 1-min ticks for 1-min window

            chart.update('none');
        }


        // simple “nice” tick distance (≈5 grid lines)
        function niceStep(max) {
        const raw = max / 5;
        const exp = Math.pow(10, Math.floor(Math.log10(raw)));
        return Math.ceil(raw / exp) * exp;
        }

        // first draw
        drawChart();

        function normalise(label) {
        // “Insulin Dose” → “Insulin”
            return label.replace(/\s*dose$/i, '').trim();
        }

        // toggle buttons
        document.getElementById('btn-normalized').addEventListener('click', () => {
            showUnits = false;
            document.getElementById('btn-normalized').classList.replace('bg-gray-500', 'bg-blue-500');
            document.getElementById('btn-absolute').classList.replace('bg-blue-500', 'bg-gray-500');
            drawChart();
        });

        document.getElementById('btn-absolute').addEventListener('click', () => {
            showUnits = true;
            document.getElementById('btn-absolute').classList.replace('bg-gray-500', 'bg-blue-500');
            document.getElementById('btn-normalized').classList.replace('bg-blue-500', 'bg-gray-500');
            drawChart();
        });

          document.getElementById('btn-sensor-pct').addEventListener('click', () => {
            sensorMode = 'pct';
            document.getElementById('btn-sensor-pct').classList.replace('bg-gray-500', 'bg-blue-500');
            document.getElementById('btn-sensor-abs').classList.replace('bg-blue-500', 'bg-gray-500');
            drawChart();
        });
        document.getElementById('btn-sensor-abs').addEventListener('click', () => {
            sensorMode = 'abs';
            document.getElementById('btn-sensor-abs').classList.replace('bg-gray-500', 'bg-blue-500');
            document.getElementById('btn-sensor-pct').classList.replace('bg-blue-500', 'bg-gray-500');
            drawChart();
        });

        
        // Initial button state
        document.getElementById('btn-normalized').click();
        document.getElementById('btn-sensor-pct').click(); // sensors as % of ref

        let __pollTimer;
        function schedulePoll() {
            clearTimeout(__pollTimer);
            const ms = 1000;
            __pollTimer = setTimeout(() => {
                // Livewire.emit('refreshChart'); // server returns fresh data window
                Livewire.find(document.querySelector('[wire\\:id]').getAttribute('wire:id'))
                    .call('pollNewData');
                    schedulePoll();
                }, ms);
        }
        schedulePoll();


        function attachCanvasClickHandler() {
            if (clickHandlerAttached || !chart) return;
            clickHandlerAttached = true;

            chart.canvas.addEventListener('click', async (event) => {
                if (showConflicts) {
                    const hits = chart.getElementsAtEventForMode(
                        event, 'nearest', { intersect: true }, true
                    );
                    if (hits.length) {
                        const el = hits[0];
                        const ds = chart.data.datasets[el.datasetIndex];
                       if (ds?.isConflict) {
                        const pt = ds.data[el.index];
                        const conflictId = pt?.id;
                        if (conflictId) {
                            try {
                            const res = await fetch(`/admin/conflict/${conflictId}`, {
                                headers: { 'Accept': 'application/json' }
                            });
                            if (!res.ok) throw new Error(`HTTP ${res.status}`);
                            const data = await res.json();
                            openConflictModal(data);   // ← use the modal helper
                            } catch (e) {
                            console.error(e);
                            alert('Failed to load conflict details.');
                            }
                        }
                        return; // don’t trigger zoom
                        }
                    }
                }

                const points = chart.getElementsAtEventForMode(
                    event, 'nearest', { intersect: false }, false
                );
                if (!points.length) return;
                const datasetIndex = points[0].datasetIndex;
                const dataset = chart.data.datasets[datasetIndex];
                if (!dataset || !dataset.label) return;
                const therapyKey = normalise(dataset.label);
                zoomYAxis(therapyKey);
            });
        }
        window.addEventListener('icu-data', (e) => {
            pctSeries = e.detail.chartSeries || {};
            triggerMetrics = e.detail.triggerMetricSeries || {};

            drawChart();
        });
        window.addEventListener('icu-delta', (e) => {
            const { chartDelta, metricDelta, windowMinutes } = e.detail;

            // merge therapy data
            for (const [therapy, points] of Object.entries(chartDelta)) {
                if (!pctSeries[therapy]) pctSeries[therapy] = [];
                pctSeries[therapy].push(...points);
            }

            // merge metric data
            for (const [metric, points] of Object.entries(metricDelta)) {
                if (!triggerMetrics[metric]) triggerMetrics[metric] = [];
                triggerMetrics[metric].push(...points);
            }

            // prune anything older than the current window
            const cutoff = Date.now() - windowMinutes * 60 * 1000;
            for (const obj of [pctSeries, triggerMetrics]) {
                for (const key in obj) {
                obj[key] = obj[key].filter(p => Date.parse(p.x) >= cutoff);
                }
            }

            drawChart();

            // const { heatmap } = e.detail || {};
            // if (!heatmap?.domainSensors) return;

            // for (const [domain, sensors] of Object.entries(heatmap.domainSensors)) {
            //     sensors.forEach(sensor => {
            //     const el = document.getElementById(`sensor-${sensor.name}`);
            //     // console.log("sensor-${sensor.name}");
            //     if (!el) return;
                
            //     const [rBase, gBase, bBase] = (heatmap.domainColors?.[domain] || [128,128,128]);
            //     const f = 0.3 + (sensor.intensity * 0.7);
            //     const r = Math.floor(rBase * f);
            //     const g = Math.floor(gBase * f);
            //     const b = Math.floor(bBase * f);
                
            //     // ✅ only update if the new color actually differs
            //     console.log('Update sensor', sensor.name, 'intensity', sensor.intensity, 'color', el.style.background);
            //         el.style.background = `rgb(${r},${g},${b})`;
            //         el.title = `${sensor.name}: ${sensor.value?.toFixed?.(2) ?? '—'} (i=${sensor.intensity?.toFixed?.(2) ?? 0})`;
            //     });
            // }
        });

        let keys = Object.keys(window.pairingMap);
        let currentIndex = -1; // -1 = show all

        function showPair(index, full = false) {
            const label = keys[index];
            const sensors = full ? window.pairingMap[label] : [window.pairingMap[label][0]];
            // console.log('sensors', window.pairingMap);
            const show = new Set([label, ...sensors]);

            chart.data.datasets.forEach(ds => {
                // console.log('Dataset', ds.label, show);
                ds.hidden = !show.has(ds.label);
            });
            chart.update('none');
        }

        function showAll() {
            chart.data.datasets.forEach(ds => ds.hidden = false);
            chart.update('none');
            currentIndex = -1;
        }

        // ── Buttons ───────────────────────────────────────────────
        document.getElementById('btn-next').onclick = () => {
            currentIndex = (currentIndex + 1) % keys.length;
            showPair(currentIndex, false); // tier-1
        };

        document.getElementById('btn-prev').onclick = () => {
            currentIndex = (currentIndex - 1 + keys.length) % keys.length;
            showPair(currentIndex, false);
        };

        document.getElementById('btn-up').onclick = () => {
            currentIndex = (currentIndex + 1) % keys.length;
            showPair(currentIndex, true); // tier-1
        };

        document.getElementById('btn-down').onclick = () => {
            currentIndex = (currentIndex - 1 + keys.length) % keys.length;
            showPair(currentIndex, true);
        };

        document.getElementById('btn-reset').onclick = showAll;

        // ── Optional: keyboard arrows ─────────────────────────────
        // document.addEventListener('keydown', e => {
        //     if (e.key === 'ArrowRight') document.getElementById('btn-next').click();
        //     if (e.key === 'ArrowLeft')  document.getElementById('btn-prev').click();
        //     if (e.key === 'ArrowUp') document.getElementById('btn-Up').click();
        //     if (e.key === 'ArrowDown')  document.getElementById('btn-Down').click();
        // });

        document.addEventListener('keydown', e => {
            console.log('Keydown', e.key, e.ctrlKey);
            if (e.key === 'ArrowRight') document.getElementById('btn-next').click();
            if (e.key === 'ArrowLeft')  document.getElementById('btn-prev').click();
            if (e.key.toLowerCase() === 'n') document.getElementById('btn-up').click();
            if (e.key.toLowerCase() === 'm') document.getElementById('btn-down').click();
        });
        const btnConflicts = document.getElementById('btn-toggle-conflicts');
        btnConflicts.addEventListener('click', () => {
        showConflicts = !showConflicts;
        btnConflicts.classList.toggle('bg-blue-500', showConflicts);
        btnConflicts.classList.toggle('bg-gray-500', !showConflicts);
            drawChart();
        });

        function openConflictModal(payload) {
            var s = payload.sensor || {};

            document.getElementById('cf_id').textContent         = payload.id || '—';
            document.getElementById('cf_scope').textContent         = payload.scope || '—';
            document.getElementById('cf_kind').textContent       = payload.kind || '—';
            document.getElementById('cf_sev').textContent        = payload.severity || '—';
            document.getElementById('cf_reason').textContent     = payload.reason || '—';
            document.getElementById('cf_resolution').textContent = payload.resolution || '—';
            document.getElementById('cf_sensor').textContent     = s.name
                ? s.name + ' = ' + s.value + (s.pct_of_ref != null ? (' (' + Number(s.pct_of_ref).toFixed(1) + '%)') : '')
                : '—';
            document.getElementById('cf_time').textContent       = s.measured_at || payload.created_at || '—';

            var wrap = document.getElementById('cf_orders_wrap');
            var ordersEl = document.getElementById('cf_orders');
            if (Array.isArray(payload.orders) && payload.orders.length) {
                wrap.classList.remove('d-none');
                ordersEl.textContent = JSON.stringify(payload.orders, null, 2);
            } else {
                wrap.classList.add('d-none');
                ordersEl.textContent = '';
            }

            $('#conflictModal').modal('show');
        }

            // Optional explicit close hooks (Close buttons already have data-dismiss)
        document.getElementById('conflictModalClose')?.addEventListener('click', function(){ $('#conflictModal').modal('hide'); });
        document.getElementById('conflictModalClose2')?.addEventListener('click', function(){ $('#conflictModal').modal('hide'); });
        document.getElementById('conflictModalBackdrop')?.addEventListener('click', closeConflictModal);

        // listen to Livewire response with details
        window.addEventListener('conflict-detail', (e) => {
        if (e.detail?.error) {
            alert(e.detail.error);
            return;
        }
        openConflictModal(e.detail || {});
        });

    });
</script>