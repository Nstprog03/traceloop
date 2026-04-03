<div class="container-fluid justify-content-center d-flex align-items-center">
	<div wire:ignore class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-5 g-3 text-center mb-5 w-100" style="max-width:93.5%;">

    @foreach ($latest as $sensor)
      @php
        $name = $sensor->name ?? $sensor['name'];
        $value = $sensor->value ?? $sensor['value'];
        $id = strtolower(preg_replace('/[^\w]+/', '_', $name));
      @endphp

      <div class="col">
        <div class="metric-card h-100 d-flex flex-column">
          <div class="metric-header bg-il6">{{ $name }}</div>

          <div class="metric-value">{{ $value }}</div>

          {{-- Chart area gets a fixed height; Chart.js will fill it responsively --}}
          <div class="chart-wrap flex-grow-1">
            <canvas id="chart_{{ $id }}"></canvas>
          </div>

          <div class="row g-2 align-items-center p-3">
            <div class="col-3">
              <div id="{{ $id }}_icon" class="alert-icon">&#9888;</div>
            </div>
            <div class="col-9">
              <div class="mini-chart-wrap">
                <canvas id="chart_{{ $id }}_small" class="mini-chart"></canvas>
              </div>
            </div>
          </div>
        </div>
      </div>
    @endforeach
  </div>
</div>
<div class="container-fluid d-flex justify-content-center align-items-center px-3">
  <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-5 g-3 justify-content-center text-center w-100" style="max-width:93.5%;">

    @foreach ($heatmapViewData as $domain)
      <div class="col px-0">
        <section class="panel h-100 d-flex flex-column">
          <div class="panel__header" style="background:{{ $domain['headerColor'] }}; color:{{ $domain['headerText'] }};">
            {{ $domain['label'] }}
          </div>

          <div class="panel__body flex-grow-1">
            <div class="grid">
              @foreach ($domain['sensors'] as $sensor)
                @php
                  $sid = preg_replace('/[^\w-]+/','_', $sensor['name']);
                @endphp
                <div
                  class="sq"
                  data-sensor="{{ $sensor['name'] }}"
                  id="sensor-{{ $sid }}"
                  title="{{ $sensor['name'] }}: {{ $sensor['value'] }} (i={{ $sensor['intensity'] }})"
                  style="background:{{ $sensor['color'] }}; border:{{ $sensor['border'] }};">
                </div>
              @endforeach
            </div>
          </div>
        </section>
      </div>
    @endforeach

  </div>
</div>

<div class="container-fluid">
	<div style="padding-left:49px;">
		<h2 class="font-bold mb-4 mt-4" id="heat_map_title" style="font-size:25px;"></h2>
	</div>
</div>
<div wire:ignore>
    <div class="min-w-[1200px] h-96">
        <canvas id="icuChart" height="500px"></canvas>
    </div>
	<div class="container-fluid buttons_list mt-5 mb-5">
		<button id="btn-1"  class="px-6 py-1 mb-3 bg-gray-100 rounded" title="Last 1 minutes">1m</button>
		<button id="btn-5"  class="px-6 py-1 mb-3 bg-gray-100 rounded" title="Last 5 minutes">5m</button>
		<button id="btn-15"  class="px-6 py-1 mb-3 bg-gray-100 rounded" title="Last 15 minutes">15m</button>
		<button id="btn-30" class="px-6 py-1 mb-3 bg-gray-100 rounded" title="Last 30 minutes">30m</button>
		<button id="btn-720" class="px-6 py-1 mb-3 bg-gray-100 rounded" title="Last 30 minutes">12h</button>
		<button id="btn-up" class="px-3 py-1 bg-gray-100 rounded">Up ↑</button>
		<button id="btn-down" class="px-3 py-1 bg-gray-100 rounded">Down ↓</button>
		<button id="btn-prev" class="px-3 py-1 bg-gray-100 rounded">← Prev</button>
		<button id="btn-next" class="px-3 py-1 bg-gray-100 rounded">Next →</button>
		<button id="btn-reset" class="px-3 py-1 bg-gray-100 rounded">Show All</button>
		<button id="btn-normalized" class="px-6 py-1 mb-3 bg-gray-100 rounded">Normalized Dose (%)</button>
		<button id="btn-absolute" class="px-6 py-1 mb-3 bg-gray-100 rounded">Absolute Dose</button>
		<button id="btn-sensor-abs" class="px-6 py-1 mb-3 bg-gray-100 rounded">Sensor Absolute</button>
		<button id="btn-sensor-pct" class="px-6 py-1 mb-3 bg-gray-100 rounded">Sensor % Ref</button>
		<button id="resetBtn" class="px-6 py-1 mb-3 bg-gray-100 rounded" title="Reset Zoom of the chart" type="button">Reset</button>
		<button id="btn-toggle-conflicts" class="px-6 py-1 mb-3 bg-gray-100 rounded" title="Show only conflict points on sensor lines">Conflicts</button>
	</div>
</div>

<!-- LIVE LOGS TABLE (auto-updates + hover sync) -->
<div class="bg-white rounded-lg shadow mt-0 container-fluid p-2">
  <h3 class="text-lg font-semibold mb-4" style="font-size:22px;">All Sensor Logs (Live)</h3>
  <div id="sensor-log-wrap" class="overflow-x-auto">
    <div style="max-height: 400px; overflow-y: auto;">
      <table id="sensor-log-table" class="min-w-full text-sm divide-y divide-gray-200">
        <thead class="bg-gray-50 sticky top-0 z-10">
          <tr id="sensor-log-head">
            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Metric</th>
            <!-- time headers injected by JS -->
          </tr>
        </thead>
        <tbody id="sensor-log-body" class="bg-white divide-y divide-gray-200">
          <tr><td colspan="99" class="px-4 py-2 text-center text-gray-400">Loading…</td></tr>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Conflict Modal (Bootstrap 4) -->
<div class="modal fade" id="conflictModal" tabindex="-1" role="dialog" aria-labelledby="conflictModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content">

      <div class="modal-header">
        <h1 class="modal-title" style="font-weight:bolder;font-size:30px;padding-left:40px;" id="conflictModalLabel">Conflict</h1>
        <div class="ml-auto d-flex align-items-center" style="margin-left:-180px;">
          <div class="btn-group btn-group-sm" role="group" aria-label="Navigate conflicts">
            <button type="button" class="btn btn-secondary bg-white border-0" style="font-size:20px !important;" id="prevConflict" aria-label="Previous conflict">
            &larr; Prev
            </button>
            <button type="button" class="btn btn-secondary bg-white border-0" style="font-size:20px !important;" id="nextConflict" aria-label="Next conflict">
            Next &rarr;
            </button>
          </div>
		  </div>

		  <a class="close ml-2 text-muted" id="conflictModalClose" data-dismiss="modal" aria-label="Close" style="margin-top: -50px;margin-right: -10px;">
			  <span aria-hidden="true" style="font-size:30px;">&times;</span>
      </a>
      </div>

      <div class="modal-body" style="font-size: 1.15rem !important;">
        <div class="container-fluid">
			<div class="px-5">
			  <div class="row mb-2">
				<div class="col-4">ID</div>
				<div class="col-8 font-weight-medium" id="cf_id">—</div>
			  </div>

			  <div class="row mb-2">
				<div class="col-4">Kind</div>
				<div class="col-8" id="cf_kind">—</div>
			  </div>

			  <div class="row mb-2">
				<div class="col-4">Severity</div>
				<div class="col-8" id="cf_sev">—</div>
			  </div>
			  <div class="row mb-2">
				<div class="col-4">Scope</div>
				<div class="col-8 font-weight-medium" id="cf_scope">—</div>
			  </div>

			  <div class="row mb-2">
				<div class="col-4">Reason</div>
				<div class="col-8" id="cf_reason" style="white-space: pre-wrap;">—</div>
			  </div>

			  <div class="row mb-2">
				<div class="col-4">Resolution</div>
				<div class="col-8" id="cf_resolution" style="white-space: pre-wrap;">—</div>
			  </div>

			  <div class="row mb-2">
				<div class="col-4">Sensor</div>
				<div class="col-8" id="cf_sensor">—</div>
			  </div>

			  <div class="row mb-2">
				<div class="col-4">When</div>
				<div class="col-8" id="cf_time">—</div>
			  </div>
			  
			  <div class="row mb-2">
				<div class="col-4">When</div>
				<div class="col-8">Orders</div>
			  </div>
		  </div>

          <!-- <div class="row mt-3 d-none" id="cf_orders_wrap">
            <div class="col-12 text-muted">Orders</div>
            <div class="col-12">
              <pre id="cf_orders" class="border rounded p-2" style="max-height: 12rem; overflow:auto;"></pre>
            </div>
          </div> -->
          <div class="row mt-3 d-none" id="cf_orders_wrap">
            <div class="col-12">
              <table id="hide_if_empty" class="bg-white table table-sm table-bordered align-middle mb-0 mt-5">
                <thead>
                  <tr>
                    <th style="padding:20px;">Therapy</th>
                    <th style="padding:20px;">Command</th>
                  </tr>
                </thead>
                <tbody id="cf_orders"></tbody>
              </table>
            </div>
          </div>
          <div class="row mt-4" id="cf_hierarchy_wrap" >
            <h1 class="col-12 mb-1 fw-bolder" style="padding-left: 32px;">Hierarchy</h1>
            <div class="col-12 border rounded p-2" id="cf_hierarchy">
            <div class="text-center text-muted py-2">Loading…</div>
            </div>
          </div>
        </div>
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
        const __logStyles = document.createElement('style');
        const USE_DOT_AND_LINE = true;
        const STYLE = {
          dots: { radius: 8, hover: 10 },   // ← bump these up (was 6/8)
          line:  { width: 1, dash: undefined }
        };
        __logStyles.textContent = `
          .rotate-header {
            writing-mode: vertical-rl;
            transform: rotate(180deg);
            white-space: nowrap;
          }
          #sensor-log-table th.active-col,
          #sensor-log-table td.active-col {
            background: #fffbeb; /* amber-50 */
          }
        `;
        document.head.appendChild(__logStyles);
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
        // ── New therapies
        VasoDose: 'rgba(0, 0, 128, 1)',      // Navy — generic vasopressor
        UF_Rate:  'rgba(210, 105, 30, 1)',   // Chocolate — ultrafiltration

        // ── Additional sensors
        HR:           'rgba(255, 105, 97, 0.9)',   // Salmon — heart rate
        CVP:          'rgba(72, 61, 139, 0.9)',    // DarkSlateBlue — preload
        CO:           'rgba(0, 250, 154, 0.9)',    // MediumSpringGreen — cardiac output
        Bicarbonate:  'rgba(123, 104, 238, 0.9)',  // MediumSlateBlue — buffer base
        BUN:          'rgba(160, 82, 45, 0.9)',    // Sienna — nitrogen waste
        Potassium:  'rgba(95, 158, 160, 0.9)',   // CadetBlue — output
        Magnesium:          'rgba(255, 99, 71, 0.9)',    // Tomato — inflammation
        Calcium:     'rgba(184, 134, 11, 0.9)',   // DarkGoldenRod — iron stores
        Sodium:      'rgba(0, 139, 139, 0.9)',    // DarkCyan — coag cascade
        Lactate:           'rgba(178, 34, 34, 0.9)',    // FireBrick — hemoglobin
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

    // // 1) Helpers: detect heatmap presence (either in DOM or payload)
    // function hasHeatmapInDOM() {
    //   return !!document.querySelector('.panel .grid .sq');
    // }
    // function hasHeatmapInPayload(hm) {
    //   if (!hm) return false;
    //   const groups = Object.values(hm.domainSensors || {});
    //   return groups.flat().length > 0;
    // }
    // // Prefer payload if provided; otherwise fall back to DOM.
    // function heatmapExistsNow(hm) {
    //   if (hm !== undefined && hm !== null) return hasHeatmapInPayload(hm);
    //   return hasHeatmapInDOM();
    // }

    // let SKIP_CHART_UPDATES = false;

    // // Wrap drawChart so it no-ops while skipping
    // const __drawChart = typeof drawChart === 'function' ? drawChart : null;
    // function drawChartGuarded() {
    //   if (SKIP_CHART_UPDATES) return;
    //   if (typeof __drawChart === 'function') __drawChart();
    // }

    document.addEventListener("DOMContentLoaded", () => {

        // SKIP_CHART_UPDATES = !heatmapExistsNow(undefined);
        // drawChartGuarded();

        let pctSeries = @json($chartSeries);
        let triggerMetrics = @json($triggerMetricSeries ?? []); // MAP data
        const maxRates = @json($maxRates ?? []);
        const units = @json($units ?? []);
        let selectedWindowMinutes = 720;
        let showConflicts = false; 
        const VIEW = {
            mode: 'all',          // 'all' | 'pair'
            pairIndex: -1,        // which key in pairingMap (when mode='pair')
            pairFull: false,      // tier-1 vs full
            hiddenByLabel: {},    // label -> boolean (true = hidden)
            zoomKey: null,        // therapy key last zoomed (e.g., 'Insulin')
            };
        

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
        let __timestampIndex = [];          // sorted ms timestamps for columns
        let __tsToCol = new Map();          // ms -> column index (1-based; 0 is "Metric")
        // Registry for the per-sensor charts
        const __sensorCharts = {
          main:  new Map(),   // id -> Chart instance
          small: new Map(),   // id -> Chart instance
        };
        const logHeadEl = document.getElementById('sensor-log-head');
        const logBodyEl = document.getElementById('sensor-log-body');
        const logWrapEl = document.getElementById('sensor-log-wrap');
        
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
         
        //     let datasets = Object.entries(pctSeries).map(([drug, series]) => {
        //         if (!series.length) return null;

        //         const data = series.map(p => ({
        //           x: p.x,
        //           y: showUnits ? toUnit(drug, +p.y) : +p.y
        //         }));
        //         const dash = dashForLine(data.length);
        //         return {
        //         label: `${drug} Dose`,
        //         data,
        //         yAxisID: 'y-dose',
        //         stepped: false,
        //         isSensor: false,
        //         borderWidth: 2,
        //         borderDash: dash,
        //         borderCapStyle:'round',
        //         tension: 0.3,
        //         fill: false,
        //         borderColor: colors[drug] || 'rgba(0,0,0,0.3)',
				//         backgroundColor: colors[drug] || 'rgba(0,0,0,0.3)',
        //         pointRadius: 0
        //         };
        //     }).filter(Boolean);

        //     for (const [metricName, dataPoints] of Object.entries(triggerMetrics)) {
        //         if (!dataPoints.length) continue;

        //         const mapped = dataPoints.map(p => {
        //         const native = Number(p.y);
        //         const pctVal = (typeof p.pct === 'number') ? p.pct : toPct(metricName, native);
        //         const y = (sensorMode === 'pct') ? pctVal : native;
        //         return {
        //             id: p.id,
        //             x: p.x,
        //             y,
        //             nativeVal: native,
        //             pctVal,
        //             conflictId: p.conflict_id ?? p.conflictId ?? null
        //         };
        //         });

        //         const isOn = showConflicts;

        //         // markers for the main sensor line
        //         const pointRadiusArr = mapped.map(p => isOn ? (p.conflictId ? 0 : 0) : 1);
        //         const pointStyleArr  = mapped.map(p => 'circle');
        //         const pointBorderColorArr = mapped.map(p =>
        //         colors[metricName] || 'rgba(0,0,0,0.7)'
        //         );
        //         const pointBackgroundColorArr = mapped.map(() => 'transparent');

        //         // IMPORTANT: keep hit radius so normal mode clicks work
        //         const pointHitRadiusArr = mapped.map(p => isOn ? 0 : 3);
        //         const isGlucoseSensor = /^glucose$/i.test(metricName);
        //         datasets.push({
        //           id: `${metricName}-sensor`,
        //           label: `${metricName} (Sensor)`,
        //           data: mapped,
        //           yAxisID: 'y-metric',
        //           isSensor: true,
        //           type: 'line',
        //           borderColor: colors[metricName] || 'rgba(0,0,0,0.3)',
        //           backgroundColor: colors[metricName] || 'rgba(0,0,0,0.3)',
        //           borderWidth: 2,
        //           // 👇 dotted line with very few dots, adaptive to frequency
        //           borderDash: isGlucoseSensor ? undefined : dashForSensor(mapped),
        //           borderCapStyle: isGlucoseSensor ? 'butt' : 'round',
        //           pointRadius: pointRadiusArr,
        //           pointHitRadius: pointHitRadiusArr,
        //           pointStyle: pointStyleArr,
        //           pointBorderColor: pointBorderColorArr,
        //           pointBackgroundColor: pointBackgroundColorArr,
        //           tension: 0.2
        //         });
        //         // 👉 conflicts overlay (points-only) shown ONLY when toggle is ON
        //         if (isOn) {
        //         const conflictPoints = mapped
        //             .filter(p => !!p.conflictId)
        //             .map(p => ({
        //             x: p.x,
        //             y: p.y,
        //             id: p.conflictId,   // conflict id (for click)
        //             metric: metricName
        //             }));

        //         if (conflictPoints.length) {
        //             datasets.push({
				// 	          id: `${metricName}-conflicts`,
        //             label: `${metricName} Conflicts`,
        //             data: conflictPoints,
        //             yAxisID: 'y-metric',
        //             isConflict: true,          // <-- used by click handler
        //             type: 'scatter',
        //             showLine: false,
        //             pointRadius: 18,
        //             pointHoverRadius: 18,
        //             pointHitRadius: 18,
        //             pointStyle: 'triangle',
        //             pointBorderWidth: 2,
        //             pointBorderColor: 'rgba(220,53,69,1)',
        //             pointBackgroundColor: 'rgba(220,53,69,1)',
        //             order: 9999
        //             });
        //         }
        //         }
        //     }
        //     return datasets;
        // }

        // function buildDatasets() {
        //   const datasets = [];

        //   // --- DOSES
        //   for (const [drug, series] of Object.entries(pctSeries)) {
        //     if (!series.length) continue;

        //     const data = series.map(p => ({
        //       x: p.x,
        //       y: showUnits ? toUnit(drug, +p.y) : +p.y
        //     }));
        //     const dash = dashForLine(data.length);

        //     // Base (kept for fallback)
        //     const baseDose = {
        //       label: `${drug} Dose`,
        //       data,
        //       yAxisID: 'y-dose',
        //       stepped: false,
        //       isSensor: false,
        //       borderWidth: 2,
        //       borderDash: dash,
        //       borderCapStyle: 'round',
        //       tension: 0.3,
        //       fill: false,
        //       borderColor: colors[drug] || 'rgba(0,0,0,0.3)',
        //       backgroundColor: colors[drug] || 'rgba(0,0,0,0.3)',
        //       pointRadius: 0
        //     };

        //     if (USE_DOT_AND_LINE) {
        //       // thin connector (solid by default unless STYLE.line.dash is set)
        //       datasets.push({
        //         ...baseDose,
        //         id: `${drug}-dose-line`,
        //         borderWidth: STYLE.line.width,
        //         borderDash: STYLE.line.dash ?? undefined, // override to solid
        //         pointRadius: 0
        //       });
        //       // big dots (no legend entry)
        //       datasets.push({
        //         ...baseDose,
        //         id: `${drug}-dose-dots`,
        //         label: undefined,         // prevents a second legend item
        //         type: 'scatter',
        //         showLine: false,
        //         borderWidth: 0,
        //         pointRadius: STYLE.dots.radius,
        //         pointHoverRadius: STYLE.dots.hover,
        //         pointHitRadius: Math.max(10, STYLE.dots.hover)
        //       });
        //     } else {
        //       datasets.push(baseDose);
        //     }
        //   }

        //   // --- SENSORS
        //   for (const [metricName, dataPoints] of Object.entries(triggerMetrics)) {
        //     if (!dataPoints.length) continue;

        //     const mapped = dataPoints.map(p => {
        //       const native = Number(p.y);
        //       const pctVal = (typeof p.pct === 'number') ? p.pct : toPct(metricName, native);
        //       const y = (sensorMode === 'pct') ? pctVal : native;
        //       return {
        //         id: p.id,
        //         x: p.x,
        //         y,
        //         nativeVal: native,
        //         pctVal,
        //         conflictId: p.conflict_id ?? p.conflictId ?? null
        //       };
        //     });

        //     const isOn = showConflicts;
        //     const pointRadiusArr = mapped.map(() => isOn ? 0 : 1);
        //     const pointHitRadiusArr = mapped.map(() => isOn ? 0 : 3);
        //     const pointStyleArr = mapped.map(() => 'circle');
        //     const pointBorderColorArr = mapped.map(() => colors[metricName] || 'rgba(0,0,0,0.7)');
        //     const pointBackgroundColorArr = mapped.map(() => 'transparent');
        //     const isGlucoseSensor = /^glucose$/i.test(metricName);
        //     const sensorDash = isGlucoseSensor ? undefined : dashForSensor(mapped);

        //     // Base sensor line (fallback)
        //     const baseSensor = {
        //       id: `${metricName}-sensor`,
        //       label: `${metricName} (Sensor)`,
        //       data: mapped,
        //       yAxisID: 'y-metric',
        //       isSensor: true,
        //       type: 'line',
        //       borderColor: colors[metricName] || 'rgba(0,0,0,0.3)',
        //       backgroundColor: colors[metricName] || 'rgba(0,0,0,0.3)',
        //       borderWidth: 2,
        //       borderDash: sensorDash,
        //       borderCapStyle: isGlucoseSensor ? 'butt' : 'round',
        //       pointRadius: pointRadiusArr,
        //       pointHitRadius: pointHitRadiusArr,
        //       pointStyle: pointStyleArr,
        //       pointBorderColor: pointBorderColorArr,
        //       pointBackgroundColor: pointBackgroundColorArr,
        //       tension: 0.2
        //     };

        //     if (USE_DOT_AND_LINE && !isGlucoseSensor) {
        //       // thin connector (keep your dotted cadence unless overridden globally)
        //       datasets.push({
        //         ...baseSensor,
        //         id: `${metricName}-sensor-line`,
        //         borderWidth: STYLE.line.width,
        //         borderDash: STYLE.line.dash ?? sensorDash,
        //         pointRadius: 0,                     // connector only
        //         pointHitRadius: 0
        //       });
        //       // big dots (respect conflict toggle by hiding dots when conflicts view is on)
        //       datasets.push({
        //         ...baseSensor,
        //         id: `${metricName}-sensor-dots`,
        //         label: undefined,                   // no duplicate legend
        //         type: 'scatter',
        //         showLine: false,
        //         borderWidth: 0,
        //         pointRadius: isOn ? 0 : STYLE.dots.radius,
        //         pointHoverRadius: isOn ? 0 : STYLE.dots.hover,
        //         pointHitRadius: isOn ? 0 : Math.max(10, STYLE.dots.hover),
        //       });
        //     } else {
        //       // Glucose stays as your original single line (solid)
        //       datasets.push(baseSensor);
        //     }

        //     // Conflicts overlay (unchanged)
        //     if (isOn) {
        //       const conflictPoints = mapped
        //         .filter(p => !!p.conflictId)
        //         .map(p => ({ x: p.x, y: p.y, id: p.conflictId, metric: metricName }));

        //       if (conflictPoints.length) {
        //         datasets.push({
        //           id: `${metricName}-conflicts`,
        //           label: `${metricName} Conflicts`,
        //           data: conflictPoints,
        //           yAxisID: 'y-metric',
        //           isConflict: true,
        //           type: 'scatter',
        //           showLine: false,
        //           pointRadius: 18,
        //           pointHoverRadius: 18,
        //           pointHitRadius: 18,
        //           pointStyle: 'triangle',
        //           pointBorderWidth: 2,
        //           pointBorderColor: 'rgba(220,53,69,1)',
        //           pointBackgroundColor: 'rgba(220,53,69,1)',
        //           order: 9999
        //         });
        //       }
        //     }
        //   }

        //   return datasets;
        // }
        function buildDatasets() {
  const datasets = [];

  // --- DOSES (unchanged from your last version)
  for (const [drug, series] of Object.entries(pctSeries)) {
    if (!series.length) continue;

    const data = series.map(p => ({
      x: p.x,
      y: showUnits ? toUnit(drug, +p.y) : +p.y
    }));
    const dash = dashForLine(data.length);

    const baseDose = {
      label: `${drug} Dose`,
      data,
      yAxisID: 'y-dose',
      stepped: false,
      isSensor: false,
      borderWidth: 2,
      borderDash: dash,
      borderCapStyle: 'round',
      tension: 0.3,
      fill: false,
      borderColor: colors[drug] || 'rgba(0,0,0,0.3)',
      backgroundColor: colors[drug] || 'rgba(0,0,0,0.3)',
      pointRadius: 0
    };

    if (USE_DOT_AND_LINE) {
      // thin connector (override to solid unless STYLE.line.dash is set)
      datasets.push({
        ...baseDose,
        id: `${drug}-dose-line`,
        borderWidth: STYLE.line.width,
        borderDash: STYLE.line.dash ?? undefined,
        pointRadius: 0
      });
      // big dots (no legend entry)
      datasets.push({
        ...baseDose,
        id: `${drug}-dose-dots`,
        label: `${drug} Dose Dots`,
        type: 'scatter',
        showLine: false,
        borderWidth: 0,
        pointRadius: STYLE.dots.radius,
        pointHoverRadius: STYLE.dots.hover,
        pointHitRadius: Math.max(10, STYLE.dots.hover),
          skipTooltip: true,  
      });
    } else {
      datasets.push(baseDose);
    }
  }

  // --- SENSORS (now mirrors doses; Glucose stays single solid line)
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
    const isGlucoseSensor = /^glucose$/i.test(metricName);
    const sensorDash = isGlucoseSensor ? undefined : dashForLine(mapped.length);

    // shared point styles for the single-dataset fallback
    const pointRadiusArr = mapped.map(() => isOn ? 0 : 1);
    const pointHitRadiusArr = mapped.map(() => isOn ? 0 : 3);
    const pointStyleArr = mapped.map(() => 'circle');
    const pointBorderColorArr = mapped.map(() => colors[metricName] || 'rgba(0,0,0,0.7)');
    const pointBackgroundColorArr = mapped.map(() => 'transparent');

    const baseSensor = {
      id: `${metricName}-sensor`,
      label: `${metricName} (Sensor)`,
      data: mapped,
      yAxisID: 'y-metric',
      isSensor: true,
      type: 'line',
      borderColor: colors[metricName] || 'rgba(0,0,0,0.3)',
      backgroundColor: colors[metricName] || 'rgba(0,0,0,0.3)',
      borderWidth: 2,
      borderDash: sensorDash,
      borderCapStyle: isGlucoseSensor ? 'butt' : 'round',
      pointRadius: pointRadiusArr,
      pointHitRadius: pointHitRadiusArr,
      pointStyle: pointStyleArr,
      pointBorderColor: pointBorderColorArr,
      pointBackgroundColor: pointBackgroundColorArr,
      tension: 0.2
    };

    if (USE_DOT_AND_LINE) {
      // thin connector (solid unless STYLE.line.dash overrides)
      if(!isGlucoseSensor){

        datasets.push({
          ...baseSensor,
          id: `${metricName}-sensor-line`,
          borderWidth: STYLE.line.width,
          borderDash: STYLE.line.dash ?? undefined,
          // connector only; dots come from the scatter layer below
          pointRadius: 0,
          pointHitRadius: 0
        });
      }else{
        datasets.push(baseSensor);
      }

      // big dots (no legend item; hide when conflicts-only mode is on)
      datasets.push({
        // ...baseSensor,
        // id: `${metricName}-sensor-dots`,
        // label: undefined,
        // type: 'scatter',
        // showLine: false,
        // borderWidth: 0,
        // // use uniform dot sizes for clarity (we don’t need per-point arrays here)
        // pointRadius: isOn ? 0 : STYLE.dots.radius,
        // pointHoverRadius: isOn ? 0 : STYLE.dots.hover,
        // pointHitRadius: isOn ? 0 : Math.max(10, STYLE.dots.hover)
            ...baseSensor,
            id: `${metricName}-sensor-dots`,
            label:`${metricName} (Sensor) Dots`,
            type: 'scatter',
            showLine: false,
            // ensure the dots are actually visible:
            borderWidth: 1,
            borderColor: colors[metricName] || 'rgba(0,0,0,0.7)',
            pointBackgroundColor: colors[metricName] || 'rgba(0,0,0,0.7)',  // ← was transparent via baseSensor arrays
            pointBorderColor: colors[metricName] || 'rgba(0,0,0,0.7)',
            pointStyle: 'circle',
            // big + interactive
            pointRadius: isOn ? 0 : STYLE.dots.radius,       // e.g., 8
            pointHoverRadius: isOn ? 0 : STYLE.dots.hover,   // e.g., 10
            pointHitRadius: isOn ? 0 : Math.max(10, STYLE.dots.hover),
            skipTooltip: true,  
            // draw above the thin connector
            order: (baseSensor.order ?? 0) + 1
      });
    } else {
      // Glucose (or when the feature is off) stays as the single line
      datasets.push(baseSensor);
    }

    // conflicts overlay (unchanged)
    if (isOn) {
      const conflictPoints = mapped
        .filter(p => !!p.conflictId)
        .map(p => ({ x: p.x, y: p.y, id: p.conflictId, metric: metricName }));

      if (conflictPoints.length) {
        datasets.push({
          id: `${metricName}-conflicts`,
          label: `${metricName} Conflicts`,
          data: conflictPoints,
          yAxisID: 'y-metric',
          isConflict: true,
          type: 'scatter',
          showLine: false,
          pointRadius: 18,
          pointHoverRadius: 18,
          pointHitRadius: 18,
          pointStyle: 'triangle',
          pointBorderWidth: 2,
          pointBorderColor: 'rgba(220,53,69,1)',
          pointBackgroundColor: 'rgba(220,53,69,1)',
          order: 9999
        });
      }
    }
  }

  return datasets;
}

        function dashForSensor(mapped) {
          const n = (mapped && mapped.length) ? mapped.length : 1;
          // Fewer, bigger gaps as n grows — keeps dots "very very few"
          if (n <= 20)  return [2, 24];   // sparse
          if (n <= 60)  return [2, 48];   // sparser
          if (n <= 180) return [2, 96];   // very sparse
          return [2, 140];                // extremely sparse
        }
        function dashForLine(n) {
          n = n || 1;
          if (n <= 20)  return [2, 24];   // sparse
          if (n <= 60)  return [2, 48];   // sparser
          if (n <= 180) return [2, 96];   // very sparse
          return [2, 140];                // extremely sparse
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
                  yScaleID: 'y-dose',
                  yMin: ctx => 0.60 * ctx.chart.scales['y-dose'].max, // 60%
                  yMax: ctx => ctx.chart.scales['y-dose'].max,         // 100%
                  backgroundColor: 'rgba(255, 99, 132, 0.15)',
                };
                annotations.lowRisk = {
                  type: 'box',
                  yScaleID: 'y-dose',
                  yMin: 0,
                  yMax: ctx => 0.30 * ctx.chart.scales['y-dose'].max,  // 30%
                  backgroundColor: 'rgba(75, 192, 192, 0.15)',
                };
            }
            
            // Strategy 3: TARGET LINES for Secondary Metric Axis (MAP)
            // if (triggerMetrics.MAP && triggerMetrics.MAP.length > 0) {
            //     // MAP Target Line
            //     annotations.mapTarget = {
            //         type: 'line',
            //         yMin: 0,
            //         yMax: mapRange.target,
            //         borderColor: colors.MAP,
            //         borderWidth: 2,
            //         borderDash: [6, 6],
            //         yScaleID: 'y-metric',
            //         label: {
            //             content: sensorMode === 'pct'
            //               ? `MAP Target ${mapRange.target} (${Math.round(toPct('MAP', mapRange.target))}%)`
            //               : `MAP Target ${mapRange.target}`,
            //             enabled: true, position: 'start'
            //         }
            //     };
            // }
            
            return annotations;
        }

        function computeYmax(datasets, axisID) {
		  const relevantData = datasets.flatMap(d => {
			// Filter only datasets for the given axis
			if (d.yAxisID === axisID) {
			  return d.data.map(p => Number.isFinite(p.y) ? p.y : 0);
			}
			return [];
		  });

		  const maxVal = relevantData.length ? Math.max(...relevantData) : 0;

		  // ✅ Clamp normalized axes to 100 exactly
		  if (!showUnits && axisID === 'y-dose') return 100;
		  if (sensorMode === 'pct' && axisID === 'y-metric') return 100;

		  // ✅ Only add headroom for absolute/auto-scaled axes
		  return Math.ceil((maxVal || 1) * 1.05);
		}


        const ctx = document.getElementById('icuChart').getContext('2d');
        let chart;

        function drawChart() {
            const datasets = buildDatasets();
            const baseAnnotations = buildAnnotations();
            const annotations = showConflicts
              ? { ...baseAnnotations, ...buildConflictAnnotationsFromDatasets(datasets) }
              : baseAnnotations;
            
            // Calculate maxes for both axes separately
            const yDoseMax = showUnits ? computeYmax(datasets, 'y-dose') : 100; // Normalized is max 100
             const yHeparinMax = showUnits ? computeYmax(datasets, 'y-heparin') : 1;
            const yCrrtMax    = showUnits ? computeYmax(datasets, 'y-crrt') : 1;         // hidden, no impact
            const yMetricMax = computeYmax(datasets, 'y-metric');
            const yLowdoseMax = 10; 
            datasets.map(ds => ({
              label: ds.label,
              yAxisID: ds.yAxisID,
              length: ds.data?.length,
              sample: ds.data?.slice(0, 2)
            }));
            if (chart) {
                saveVisibility();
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
                renderLogTableFromChart();
                restoreVisibility();       // legend toggles (only in 'all' mode)
                applyPairIfActive();       // keep pair filter strict even for new lines
                reapplyZoomIfAny(); 
                chart.update('none');
            } else {
                chart = new Chart(ctx, {
                    type: 'line',
                    data: { datasets },
                    options: {
                        datasetIdKey: 'id', 
                        responsive: true,
                        onHover: (evt) => handleChartHover(evt),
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
                                },
								ticks: {
									font: {
									  size: 16,
									}
								  },
                            },
                            'y-dose': { // Primary Y-Axis (Dose) - Y1
                                position: 'left',
                                beginAtZero: true,
                                max: yDoseMax,
                                title: { display: true, text: 'Dose (% of max)', font: {
									  size: 16,
									} },
								ticks: {
									font: {
									  size: 16,       // ← enlarge Y-axis (left) numbers
									}
								}
                            },
                            'y-metric': {
                              position: 'right',
                              beginAtZero: true,
                              min: 0,
                              max: (sensorMode === 'pct') ? 100 : yMetricMax,
                              title: {
                                display: true,
                                text: sensorMode === 'pct' ? "Sensor (% of reference)" : "Sensor (native units)", font: {
									  size: 16,
									}
                              },
							  ticks: {
								font: {
								  size: 22,
								  weight: 'bold'
								}
							  },
                              grid: { drawOnChartArea: false } // Only grid lines for primary dose axis
                            },
                        },
                        plugins: {
                            legend: { 
                                position: 'bottom',
                                align: 'center',
                                labels: {
                                    sort: (a, b) => rankLegend(a.text) - rankLegend(b.text),
                                     font: {
										size: 22,
										weight: 'bold'
                                    },
                                    // 2) Make markers squarish (see next section for two options)
                                    // Option A: classic colored squares
                                    boxWidth: 14,
                                    boxHeight: 14,
                                     generateLabels: function(chart) {
                                        const labels = Chart.defaults.plugins.legend.labels.generateLabels(chart);
                                        const filtered = labels.filter(l => {
                                          const ds = chart.data.datasets[l.datasetIndex];
                                          return !!(ds && typeof ds.label === 'string' && ds.label.trim().length);
                                        });
                                        return filtered.map(label => {
                                            const ds = chart.data.datasets[label.datasetIndex];
                                                                  const color = Array.isArray(ds?.borderColor) ? ds.borderColor[0] : (ds?.borderColor || '#999');

                                            // force filled squares
                                            label.fillStyle = color;
                                            label.strokeStyle = color;
                                            label.lineWidth = 1;

                                            // keep your dashed preview for line samples if you like
                                            if (ds?.borderDash && ds.borderDash.length) {
                                              label.lineDash = ds.borderDash;
                                            }
                                            return label;
                                        });
                                    },

                                    // Option B (alternative): use point styles (requires dataset.pointStyle)
                                    // usePointStyle: true,              // uncomment if using Option B
                                    // pointStyleWidth: 14,              // Chart.js v4 uses 'pointStyleWidth'
                                    //padding: 0,
                                }, 
                            },
                            // legendIndent: { left: 24 }, // custom plugin below
                            tooltip: {
                                titleFont: {
								  size: 22,        // 👈 increase title font (the time at top)
								  weight: 'bold',
								  family: 'inherit'
								},
								bodyFont: {
								  size: 18,        // text font below (the label/value)
								  weight: '500',
								  family: 'inherit'
								},
								footerFont: {
								  size: 16
								},
                                intersect: false,
                                mode: 'nearest',
								filter: (tooltipItem, data) => {
								  // Keep only first item per label+time to avoid duplicates
								  const label = tooltipItem.dataset.label;
								  const ts = tooltipItem.parsed.x;
								  const seenKey = `${label}_${ts}`;
								  if (!window.__seenTooltips) window.__seenTooltips = new Set();
                  console.log('Tooltip seenKey:', seenKey);
                  console.log('Tooltip seenKeys:',window.__seenTooltips);
								  if (window.__seenTooltips.has(seenKey)) return false;
								  window.__seenTooltips.add(seenKey);
								  return true;
								},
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
                 renderLogTableFromChart();
                reapplyZoomIfAny();
                applyPairIfActive();
            }
        }

         const tfButtons = {
            1:  document.getElementById('btn-1'),
            5:  document.getElementById('btn-5'),
            15:  document.getElementById('btn-15'),
            30: document.getElementById('btn-30'),
            720: document.getElementById('btn-720'),
        };

        function setActiveTfButton(active) {
        [1,5, 15, 30,720].forEach(mins => {
            tfButtons[mins]?.classList.toggle('button-white', mins === active);
            tfButtons[mins]?.classList.toggle('button-white', mins !== active);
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
        tfButtons[720]?.addEventListener('click', () => changeWindow(720));

        // Initial state for timeframe buttons
            setActiveTfButton(selectedWindowMinutes);

        //  function zoomYAxis(therapyKey) {
        //     const ignoreKeys = [
        //         'HR', 'VasoDose', 'CVP', 'CO', 'Bicarbonate', 
        //         'UF_Rate', 'BUN', 'UrineOutput', 'Ferritin',
        //         'D_Dimer', 'Hb'
        //     ];
        //     // console.log('Zooming Y-axis to', therapyKey);
        //     if (ignoreKeys.includes(therapyKey)) {
        //     // Ignore this therapyKey
        //         return; // or continue, depending on context
        //     }
        //     if (!chart) return;
        //     VIEW.zoomKey = therapyKey; 
        //     const axisID = 'y-dose';
        //     const yAxis  = chart.options.scales[axisID];
        //     if (!yAxis)  return;

        //     // ② compute max value in that series
        //     // const seriesMax = Math.max(...ds.data);
        //     const defaultMax = showUnits
        //         ? computeYmax(chart.data.datasets, axisID)
        //         : (axisID === 'y-dose' ? 100 : computeYmax(chart.data.datasets, axisID));
        //         const max = defaultMax;
        //         console.log('Default max for', therapyKey, 'is', max);
        //     // const max = seriesMax || 1;                // avoid 0-division

        //     // ③ adjust axis
        //     yAxis.min            = 0;
        //     yAxis.max            = Math.round(max * 0.80);         // 10 % head-room
        //     yAxis.ticks.stepSize = niceStep(max);      // helper below

        //      chart.data.datasets.forEach(ds => {
        //         //  console.log('Highlight dataset', ds);
        //         if (normalise(ds.label) === therapyKey) {
        //             ds.borderWidth = 10;                // highlight this line
        //         } else {
        //             ds.borderWidth = 1;                 // reset others
        //         }
        //     });

        //     chart.update('active');
        // }

        // function zoomYAxis(therapyKey) {
		// 	const ignoreKeys = [
		// 		'HR', 'VasoDose', 'CVP', 'CO', 'Bicarbonate',
		// 		'UF_Rate', 'BUN', 'UrineOutput', 'Ferritin',
		// 		'D_Dimer', 'Hb'
		// 	];
		// 	if (ignoreKeys.includes(therapyKey)) return;
		// 	if (!chart) return;

		// 	VIEW.zoomKey = therapyKey;

		// 	// 🔍 Find the dataset and determine its type
		// 	const dsForKey = chart.data.datasets.find(ds =>
		// 		normalise(ds.label) === therapyKey
		// 	);
		// 	if (!dsForKey) return;

		// 	const isSensor = !!dsForKey.isSensor;
		// 	const axisID = isSensor ? 'y-metric' : 'y-dose';
		// 	const yAxis = chart.options?.scales?.[axisID];
		// 	if (!yAxis) return;

		// 	// 🧮 Compute series max
		// 	const seriesMax = Math.max(
		// 		...((dsForKey.data || [])
		// 			.map(v => typeof v === 'number'
		// 				? v
		// 				: (v && typeof v.y === 'number' ? v.y : Number.NEGATIVE_INFINITY)
		// 			)
		// 			.filter(v => Number.isFinite(v)))
		// 	);

		// 	const fallbackMax = computeYmax(chart.data.datasets, axisID) || 1;
		// 	const baseMax = Number.isFinite(seriesMax) ? seriesMax : fallbackMax;
		// 	const finalMax = Math.ceil(baseMax * 1.5);

		// 	// 🧩 Apply zoom limits
		// 	if (isSensor) {
		// 		if (sensorMode === 'pct') {
		// 			yAxis.min = 0;
		// 			yAxis.max = 100;
		// 			yAxis.beginAtZero = true;
		// 		} else {
		// 			yAxis.min = 0;
		// 			yAxis.max = finalMax;
		// 		}
		// 	} else {
		// 		if (!showUnits) {
		// 			yAxis.min = 0;
		// 			yAxis.max = 100;
		// 		} else {
		// 			yAxis.min = 0;
		// 			yAxis.max = finalMax;
		// 		}
		// 	}

		// 	yAxis.ticks.stepSize = niceStep(yAxis.max);

		// 	// 🔦 Highlight dataset
		// 	chart.data.datasets.forEach(ds => {
		// 		ds.borderWidth = (normalise(ds.label) === therapyKey) ? 10 : 1;
		// 	});

		// 	// 🎨 Highlight the active axis title
		// 	const allAxes = ['y-dose', 'y-metric'];
		// 	allAxes.forEach(aid => {
		// 		const axis = chart.options.scales[aid];
		// 		if (!axis?.title) return;
		// 		if (aid === axisID) {
		// 			axis.title.font = { weight: 'bold', size: 18 };
		// 			axis.title.color = '#007bff'; // blue highlight
		// 		} else {
		// 			axis.title.font = { weight: 'normal', size: 14 };
		// 			axis.title.color = '#000'; // reset others
		// 		}
		// 	});

		// 	chart.update('active');
		// }

        function zoomYAxis(therapyKey) {
        const ignoreKeys = [];

        // Ignore certain therapy keys
        if (ignoreKeys.includes(therapyKey)) return;
        if (!chart) return;

        VIEW.zoomKey = therapyKey;
        const dsForKey = chart.data.datasets.find(ds =>
            normalise(ds.label) === therapyKey
        );
        if (!dsForKey) return;
        // const axisID = 'y-dose';
        // const yAxis = chart.options?.scales?.[axisID];
        const isSensor = !!dsForKey.isSensor;
        const axisID = isSensor ? 'y-metric' : 'y-dose';
        const yAxis = chart.options?.scales?.[axisID];
        if (!yAxis) return;

        // Find the dataset that matches the clicked therapyKey (normalized label)
        // const dsForKey = chart.data.datasets.find(
        //     ds => normalise(ds.label) === therapyKey && (ds.yAxisID || axisID) === axisID
        // );

        // Compute the max value from that series safely
        const seriesMax = dsForKey
            ? Math.max(
                ...((dsForKey.data || [])
                .map(v =>
                    typeof v === 'number'
                    ? v
                    : v && typeof v.y === 'number'
                    ? v.y
                    : Number.NEGATIVE_INFINITY
                )
                .filter(v => Number.isFinite(v)))
            )
            : Number.NEGATIVE_INFINITY;

        // Fallback to global axis max if we couldn’t find a finite max
        const fallbackMax = computeYmax(chart.data.datasets, axisID) || 1;
        const baseMax = Number.isFinite(seriesMax) ? seriesMax : fallbackMax;

        // Final Y max: 1.5 × largest value of the selected series
        const finalMax = Math.ceil(baseMax * 1.5);

        // Adjust Y axis
        yAxis.min = 0;
        yAxis.max = finalMax;
        yAxis.ticks.stepSize = niceStep(finalMax);

        // Highlight the selected dataset
        chart.data.datasets.forEach(ds => {
            ds.borderWidth = normalise(ds.label) === therapyKey ? 10 : 1;
        });

        chart.update('active');
        }

        function highlightDataset(therapyKey){
          chart.data.datasets.forEach(ds=>{
            const match = normalise(ds.label)===therapyKey || ds.label===`${therapyKey} (Sensor)` || ds.label===`${therapyKey} Dose`;
            ds.borderWidth = match ? 10 : 1;
          });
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
            // return label.replace(/\s*dose$/i, '').trim();
             return String(label || '')
    .replace(/\s*\(sensor\)$/i, '')
    .replace(/\s*dose$/i, '')
    .trim();
        }

        // toggle buttons
        document.getElementById('btn-normalized').addEventListener('click', () => {
            showUnits = false;
            document.getElementById('btn-normalized').classList.replace('bg-gray-500', 'bg-blue-500');
            document.getElementById('btn-absolute').classList.replace('bg-blue-500', 'bg-gray-500');
            drawChart();
            const yDose = chart?.options?.scales?.['y-dose'];
            if (yDose){ yDose.min = 0; yDose.max = 100; }
            chart?.update('none');
        });

        function buildAnnotations(){
          const annotations = {};
          if (!showUnits){
            annotations.highRisk = {
              type:'box',
              yScaleID:'y-dose',
              yMin: ctx => 0.60 * ctx.chart.scales['y-dose'].max,
              yMax: ctx => ctx.chart.scales['y-dose'].max,
              backgroundColor:'rgba(255,99,132,0.15)',
              label:{content:'High Risk', enabled:true, position:'end'}
            };
            annotations.lowRisk = {
              type:'box',
              yScaleID:'y-dose',
              yMin: 0,
              yMax: ctx => 0.30 * ctx.chart.scales['y-dose'].max,
              backgroundColor:'rgba(75,192,192,0.15)'
            };
          }
          return annotations;
        }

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
			updateSensorScaleLimits();
        });
        document.getElementById('btn-sensor-abs').addEventListener('click', () => {
            sensorMode = 'abs';
            document.getElementById('btn-sensor-abs').classList.replace('bg-gray-500', 'bg-blue-500');
            document.getElementById('btn-sensor-pct').classList.replace('bg-blue-500', 'bg-gray-500');
            drawChart();
			updateSensorScaleLimits();
        });

        // hide the title initially
		$('#heat_map_title').hide();

		$('.sq').on('click', function(e) {
		  e.stopPropagation(); // prevent this click from triggering the document click below

		  const rawId   = $(this).attr('id') || '';          // e.g. "sensor-Na"
		  const rawName = $(this).attr('data-sensor') || ''; // e.g. "Na"

		  // prefer rawName if present; otherwise strip "sensor-" from id
		  const base = rawName || rawId.replace(/^sensor-/, '');

		  // make it pretty: "PaO2_FiO2" -> "PaO2 FiO2", "serum-lactate" -> "Serum Lactate"
		  const pretty = base
			.toString()
			.replace(/[_-]+/g, ' ')
			.trim()
			.replace(/\b\w/g, m => m.toUpperCase());

		  // update and show heading
		  $('#heat_map_title').text(pretty).fadeIn(150);

		  // your existing function
      showAll();
		  zoomYAxis(rawName || rawId);
		});

		// hide the title when clicking anywhere else
		$(document).on('click', function(e) {
		  // if click target is NOT inside a .sq element
		  if (!$(e.target).closest('.sq').length) {
			$('#heat_map_title').fadeOut(150);
		  }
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
        // schedulePoll();


        function attachCanvasClickHandler() {
		  if (clickHandlerAttached || !chart) return;
		  clickHandlerAttached = true;

		  chart.canvas.addEventListener('click', async (event) => {
			if (showConflicts) {
			  const hits = chart.getElementsAtEventForMode(event, 'nearest', { intersect: true }, true);
			  if (hits.length) {
				const el = hits[0];
				const ds = chart.data.datasets[el.datasetIndex];
				if (ds?.isConflict) {
				  const pt = ds.data[el.index];
				  const conflictId = pt?.id;
				  if (conflictId) {
					await fetchConflictById(conflictId, 0); // open clicked
				  }
				  return; // don’t trigger zoom
				}
			  }
			}

			const points = chart.getElementsAtEventForMode(event, 'nearest', { intersect: false }, false);
			if (!points.length) return;
			const datasetIndex = points[0].datasetIndex;
			const dataset = chart.data.datasets[datasetIndex];
			if (!dataset || !dataset.label) return true; // ← fix typo
			const therapyKey = normalise(dataset.label);
			zoomYAxis(therapyKey);
			console.log('Zoom Y-axis to', therapyKey);
		  });
		}
		
		// Guard to avoid double-requests
		window.__conflictLoading = false;

		async function fetchConflictById(conflictId, delta = 0) {
		  if (!conflictId || window.__conflictLoading) return;

		  window.__conflictLoading = true;
		  try {
			// If your loader takes only a boolean, the 2nd arg will be ignored safely
			loaderShow();

			let url = `/admin/conflict/${conflictId}`;
			if (delta) url += `?offset=${delta}`;

			const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
			if (!res.ok) throw new Error(`HTTP ${res.status}`);

			const data = await res.json();
			openConflictModal(data);

			const ts = Date.parse(data?.sensor?.measured_at || data?.created_at || '');
			if (Number.isFinite(ts)) focusLogColumn(ts, { smooth: true });
		  } catch (e) {
			console.error(e);
			alert('Failed to load conflict details.');
		  } finally {
			loaderShow(1);
			window.__conflictLoading = false;
		  }
		}
		
		function currentConflictIdFromModal() {
		  return (document.getElementById('cf_id')?.textContent || '').trim();
		}

		document.getElementById('prevConflict')?.addEventListener('click', async () => {
		  const curId = currentConflictIdFromModal();
		  if (!curId) return;
		  try {
			await fetchConflictById(curId, -1);
		  } catch (e) {
			console.error(e);
			alert('Failed to load previous conflict.');
		  }
		});

		document.getElementById('nextConflict')?.addEventListener('click', async () => {
		  const curId = currentConflictIdFromModal();
		  if (!curId) return;
		  try {
			await fetchConflictById(curId, +1);
		  } catch (e) {
			console.error(e);
			alert('Failed to load next conflict.');
		  }
		});
    const sensorsInitial = @json($latest);
    upsertSensorChartsFromLatest(sensorsInitial);
        window.addEventListener('icu-data', (e) => {
          const { chartSeries, triggerMetricSeries, heatmapViewData, latest } = e.detail || {};
          pctSeries      = chartSeries || {};
          triggerMetrics = triggerMetricSeries || {};
          drawChart();
          renderHeatmap(heatmapViewData);         // ← repaint tiles
          if (Array.isArray(latest)) upsertSensorChartsFromLatest(latest);
        });
        window.addEventListener('icu-delta', (e) => {
            const { chartDelta, metricDelta, windowMinutes, heatmapViewData, latest } = e.detail;
            // const exists = heatmapExistsNow(heatmap);
            // SKIP_CHART_UPDATES = !exists;

            // if (!exists) {
            //   if (Array.isArray(latest)) upsertSensorChartsFromLatest(latest);
            //   // guard: chart may be undefined on first load
            //   if (window.chart && typeof chart.update === 'function') chart.update('none');
            //   return; // ⛔ stop here
            // }

            // merge therapy data
            for (const [therapy, points] of Object.entries(chartDelta || {})) {
              if (!pctSeries[therapy]) pctSeries[therapy] = [];
              pctSeries[therapy].push(...points);
            }
            for (const [metric, points] of Object.entries(metricDelta || {})) {
              if (!triggerMetrics[metric]) triggerMetrics[metric] = [];
              triggerMetrics[metric].push(...points);
            }

            const cutoff = Date.now() - (windowMinutes || 1) * 60 * 1000;
            for (const obj of [pctSeries, triggerMetrics]) {
              for (const key in obj) {
                obj[key] = obj[key].filter(p => Date.parse(p.x) >= cutoff);
              }
            }

            renderHeatmap(heatmapViewData);         // ← repaint tiles
            drawChart();
            if (Array.isArray(latest)) upsertSensorChartsFromLatest(latest);
        });

        let keys = Object.keys(window.pairingMap);
        let currentIndex = -1; // -1 = show all

        function showPair(index, full = false) {
              VIEW.mode = 'pair';
                VIEW.pairIndex = index;
                VIEW.pairFull = full;
            const label = keys[index];
            const sensors = full ? window.pairingMap[label] : [window.pairingMap[label][0]];
            // console.log('sensors', window.pairingMap);
            const show = new Set([label, ...sensors]);

            chart.data.datasets.forEach(ds => {
                console.log('Dataset',show, ds.label);
                ds.hidden = !show.has(ds.label);
                // ds.hidden = !show.has(ds.label+' Dots');
            });
            chart.update('none');
        }

        function showAll() {

              VIEW.mode = 'all';
                VIEW.pairIndex = -1;
                VIEW.pairFull = false;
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
            ordersEl.innerHTML = '';

    if (Array.isArray(payload.orders) && payload.orders.length) {
        wrap.classList.remove('d-none');

        payload.orders.forEach(function(o) {
            // Determine badge color class
            var color =
                o.intent === 'halt' ? 'danger' :
                o.intent === 'wean' ? 'warning' :
                o.intent === 'set'  ? 'info' :
                'secondary';

            var tr = document.createElement('tr');
            const el = document.getElementById('hide_if_empty');

            if (!o.therapy || o.therapy.trim() === '') {
              el.style.display = 'none';
            } else {
              el.style.display = ''; // or 'block' / 'table-row' depending on your layout
            }

            tr.innerHTML = `
              <td style="padding:20px;">
                ${o.therapy ? o.therapy : '—'}
                ${o.layer && o.layer.trim() && o.layer.toLowerCase() !== 'unknown'
                ? `<small>(${o.layer})</small>`
                : ''}
              </td>
              <td style="padding:20px;">
                ${o.command
                ? `<span class="badge bg-${color}" style="font-size:20px;">${o.command}</span>`
                : ''}
                ${o.rule && o.rule.trim()
                ? `<br><small>${o.rule}</small>`
                : ''}
              </td>
            `;
			
            // Load hierarchy HTML into the placeholder
            (function loadHierarchy(){
              const id = payload.id;
              const wrap = document.getElementById('cf_hierarchy_wrap');
              const box  = document.getElementById('cf_hierarchy');
              wrap.setAttribute('data-id', id);
              if (!wrap || !box) return;

              box.innerHTML = '<div class="text-center text-muted py-2">Loading…</div>';

              fetch(`/admin/conflict/${id}/hierarchy`, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
              .then(res => res.ok ? res.text() : Promise.reject(res))
              .then(html => { box.innerHTML = html; })
              .catch(() => { box.innerHTML = '<div class="text-danger">Failed to load hierarchy.</div>'; });
            })();

            ordersEl.appendChild(tr);
          });
          } else {
              wrap.classList.add('d-none');
          }

          $('#conflictModal').modal('show');
        }

            // Optional explicit close hooks (Close buttons already have data-dismiss)
            document.getElementById('conflictModalClose')?.addEventListener('click', function(){ $('#conflictModal').modal('hide'); });
            document.getElementById('conflictModalClose2')?.addEventListener('click', function(){ $('#conflictModal').modal('hide'); });
            document.getElementById('conflictModalBackdrop')?.addEventListener('click', closeConflictModal);

        // listen to Livewire response with details
        window.addEventListener('conflict-detail', async (e) => {
		  if (e.detail?.error) { alert(e.detail.error); return; }
		  openConflictModal(e.detail || {});
		  const ts = Date.parse(e.detail?.sensor?.measured_at || e.detail?.created_at || '');
		  if (Number.isFinite(ts)) focusLogColumn(ts, { smooth: true });
		});
        function saveVisibility() {
        if (!chart) return;
        VIEW.hiddenByLabel = {};
        chart.data.datasets.forEach(ds => {
            VIEW.hiddenByLabel[ds.label] = !!ds.hidden;
        });
        }

        function restoreVisibility() {
        if (!chart) return;
        // Only restore in 'all' mode. In 'pair' mode we enforce pair filter.
        if (VIEW.mode !== 'all') return;
        chart.data.datasets.forEach(ds => {
            if (VIEW.hiddenByLabel.hasOwnProperty(ds.label)) {
            ds.hidden = VIEW.hiddenByLabel[ds.label];
            }
        });
        }

        function applyPairIfActive() {
        if (VIEW.mode !== 'pair') return;
        const label = keys[VIEW.pairIndex];
        if (!label) return;

        const sensors = VIEW.pairFull ? window.pairingMap[label] : [window.pairingMap[label][0]];
        const show = new Set([label, ...sensors]);

        // also show conflict overlays for included sensors
        sensors.forEach(s => show.add(`${s} Conflicts`));

        chart.data.datasets.forEach(ds => {
            ds.hidden = !show.has(ds.label);
        });
        }

        function reapplyZoomIfAny() {
        if (VIEW.zoomKey) zoomYAxis(VIEW.zoomKey);
        }

        // add this near your other globals
        document.getElementById('resetBtn')?.addEventListener('click', resetChartView);
		let __isResetting = false;
		function resetChartView() {
		  if (!chart || __isResetting) return;
		  __isResetting = true;
		  try {
			// 1) Clear the "zoomed" key & highlighting
			VIEW.zoomKey = null;
			chart.data.datasets.forEach(ds => { ds.borderWidth = 1; });
			
			['y-dose', 'y-metric'].forEach(axisID => {
				const yAxis = chart.options.scales[axisID];
				if (!yAxis) return;
				delete yAxis.min;
				delete yAxis.max;
				yAxis.suggestedMin = 0;
				yAxis.suggestedMax = 100;
				if (yAxis.ticks) delete yAxis.ticks.stepSize;
			});

			// 2) Target the single y-axis you use
			const axisID = 'y-dose';
			const yAxis  = chart.options?.scales?.[axisID];
			if (!yAxis) return;

			// 3) Make sure it's a numeric axis
			const isNumeric =
			  yAxis.type === 'linear' ||
			  yAxis.type === 'logarithmic' ||
			  yAxis.type === 'timeSeries' ||
			  axisID.startsWith('y');
			if (!isNumeric) return;

			// 4) Restore defaults WITHOUT creating scriptable loops
			//    Prefer suggested* so Chart.js picks nice ticks.
			//    Clear hard min/max to let autoscale work again.
			delete yAxis.min;
			delete yAxis.max;

			// If you want a default cap for y-dose, keep it "suggested"
			const defaultCap = 100; // your previous fallback
			yAxis.suggestedMin = 0;
			yAxis.suggestedMax = defaultCap;

			// Do NOT replace ticks object; just clear stepSize if it was set
			if (!yAxis.ticks) yAxis.ticks = {};
			delete yAxis.ticks.stepSize;   // let Chart.js compute
			// If you had scriptable tick callbacks that read chart state and call
			// update(), ensure they DO NOT call update().

			// 5) If using chartjs-plugin-zoom, reset safely
			if (typeof chart.resetZoom === 'function') {
			  chart.resetZoom();
			}

			// 6) Defer the update to avoid synchronous re-entry from plugins
			requestAnimationFrame(() => {
			  if (chart) chart.update('none'); // no animation to keep it simple
			});
		  } finally {
			// Allow future resets on the next tick
			setTimeout(() => { __isResetting = false; }, 0);
		  }
		}
		
		function updateSensorScaleLimits() {
			if (!chart) return;
			const yMetric = chart.options.scales['y-metric'];
			if (!yMetric) return;

			// Clamp to [0, 100] when normalized (%)
			if (sensorMode === 'pct') {
				yMetric.min = 0;
				yMetric.max = 100;
				yMetric.beginAtZero = true;
			} else {
				// Let absolute mode auto-scale
				yMetric.min = undefined;
				yMetric.max = computeYmax(chart.data.datasets, 'y-metric');
				yMetric.beginAtZero = false;
			}

			chart.update('none'); // lightweight re-render, no full rebuild
		}
    
    function getSourceDatasetsForLogs(datasets) {
      return (datasets || []).filter(ds => !ds.isConflict);
    }

    function renderLogTableFromChart() {
  if (!chart || !logHeadEl || !logBodyEl) return;

  const datasets = getSourceDatasetsForLogs(chart.data.datasets);

  // 1) Collect timestamps visible in the current window
  const tset = new Set();
  datasets.forEach(ds => (ds.data || []).forEach(p => {
    const t = typeof p?.x === 'number' ? p.x : Date.parse(p?.x);
    if (Number.isFinite(t)) tset.add(t);
  }));
  __timestampIndex = Array.from(tset).sort((a, b) => a - b);
  __tsToCol = new Map(__timestampIndex.map((ts, i) => [ts, i + 1])); // +1 for metric col

  // 2) Header row
  const heads = __timestampIndex.map(ts => {
    const label = new Date(ts).toLocaleTimeString([], {
      hour: '2-digit',
      minute: '2-digit',
      second: '2-digit'
    });
    return `<th data-ts="${ts}" class="px-2 py-2 text-left text-[10px] text-gray-500 uppercase rotate-header">${label}</th>`;
  }).join('');
  logHeadEl.innerHTML = `<th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Metric</th>${heads}`;

  // 3) Classify datasets by type
  const doseRows = [];
  const sensorRows = [];
  const otherRows = [];

  datasets.forEach(ds => {
     const rawLabel = ds.label || '';                 // <— guard
    let name = rawLabel.replace(/_/g, ' ');
    let type = 'Other';

    if (name.toLowerCase().includes('dose')) type = 'Dose';
    else if (name.toLowerCase().includes('sensor')) type = 'Sensor';

    // Clean display name
    name = name.replace(/\(Sensor\)/gi, '').replace(/Dose/gi, '').trim();

    // Build cell values
    const values = __timestampIndex.map(ts => {
      const v = valueAt(ds, ts);
      return `<td data-ts="${ts}" class="px-2 py-1 text-gray-700" style="text-align:right !important">${formatCell(ds, v)}</td>`;
    }).join('');

    const rowHTML = `<tr data-type="${type}">
      <td class="px-4 py-2 font-medium text-gray-700">${name}</td>
      ${values}
    </tr>`;

    if (type === 'Dose') doseRows.push(rowHTML);
    else if (type === 'Sensor') sensorRows.push(rowHTML);
    // else otherRows.push(rowHTML);
  });

  // 4) Combine rows with section headers
  const finalRows = [];

  if (doseRows.length) {
    finalRows.push(`
      <tr class="bg-gray-100">
        <td colspan="${__timestampIndex.length + 1}" class="px-4 py-2 text-gray-800 uppercase" style="font-wieight:bold !important;text-decoration:underline !important;">Doses</td>
      </tr>
    `);
    finalRows.push(...doseRows);
  }

  if (sensorRows.length) {
    finalRows.push(`
      <tr class="bg-gray-100">
        <td colspan="${__timestampIndex.length + 1}" class="px-4 py-2 text-gray-800 uppercase" style="font-wieight:bold;text-decoration:underline !important;">Sensors</td>
      </tr>
    `);
    finalRows.push(...sensorRows);
  }

  if (otherRows.length) {
    finalRows.push(`
      <tr class="bg-gray-100">
        <td colspan="${__timestampIndex.length + 1}" class="px-4 py-2 text-gray-800 uppercase" style="font-wieight:bold;text-decoration:underline !important;">Other</td>
      </tr>
    `);
    finalRows.push(...otherRows);
  }

  // 5) Render table body
  logBodyEl.innerHTML = finalRows.join('') ||
    `<tr><td colspan="99" class="px-4 py-2 text-center text-gray-400">No data</td></tr>`;
}


// const sensors = @json($latest);

//   sensors.forEach(sensor => {
//     const id = sensor.name.toLowerCase().replace(/[^\w]+/g, '_');
//     const history = sensor.history && sensor.history.length ? sensor.history : [sensor.value];
//     const mainCanvas = document.getElementById(`chart_${id}`);
//     const smallCanvas = document.getElementById(`chart_${id}_small`);

//     if (!mainCanvas || !smallCanvas) {
//       console.warn(`Canvas not found for ${sensor.name}`);
//       return;
//     }

//     // MAIN chart with real data
//     new Chart(mainCanvas.getContext('2d'), {
//       type: 'line',
//       data: {
//         labels: history.map((_, i) => i + 1),
//         datasets: [{
//           data: history,
//           borderColor: '#36527a',
//           borderWidth: 2,
//           fill: false,
//           tension: 0.4,
//           pointRadius: 0
//         }]
//       },
//       options: {
//         responsive: true,
//         maintainAspectRatio: false,
//         scales: { x: { display: false }, y: { display: false } },
//         plugins: { legend: { display: false }, tooltip: { enabled: false } }
//       }
//     });

//     // SMALL chart (show last 5)
//     new Chart(smallCanvas.getContext('2d'), {
//       type: 'line',
//       data: {
//         labels: history.slice(-5).map((_, i) => i + 1),
//         datasets: [{
//           data: history.slice(-5),
//           borderColor: '#8ecae6',
//           borderWidth: 1.5,
//           fill: false,
//           tension: 0.4,
//           pointRadius: 0
//         }]
//       },
//       options: {
//         responsive: true,
//         maintainAspectRatio: false,
//         scales: { x: { display: false }, y: { display: false } },
//         plugins: { legend: { display: false }, tooltip: { enabled: false } }
//       }
//     });
//   });

    function valueAt(ds, ts) {
        // build one-time map for fast lookup
      if (!ds.__vmap) {
          const m = new Map();
          (ds.data || []).forEach(p => {
          const t = typeof p?.x === 'number' ? p.x : Date.parse(p?.x);
          if (Number.isFinite(t)) m.set(t, p.y ?? p);
          });
          ds.__vmap = m;
      }
      if (ds.__vmap.has(ts)) return ds.__vmap.get(ts);

      // tolerate slight ms differences (±1s)
      const nearest = nearestTimestamp(ts, __timestampIndex, 1000);
      return nearest != null ? (ds.__vmap.get(nearest) ?? '') : '';
    }

    function nearestTimestamp(ts, sorted, tolMs = 1000) {
      if (!sorted.length) return null;
      let lo = 0, hi = sorted.length - 1, best = null, bestd = Infinity;
      while (lo <= hi) {
          const mid = (lo + hi) >> 1;
          const v = sorted[mid];
          const d = Math.abs(v - ts);
          if (d < bestd) { best = v; bestd = d; }
          if (v < ts) lo = mid + 1; else hi = mid - 1;
      }
      return bestd <= tolMs ? best : null;
    }

    function formatCell(ds, v) {
      if (v == null || v === '') return '';
      if (typeof v === 'object') v = v.y ?? v.nativeVal ?? '';
      if (v === '' || !Number.isFinite(+v)) return '';

      const isSensor = !!ds.isSensor;
      if (isSensor && sensorMode === 'pct') return (+v).toFixed(2);
      if (!isSensor && !showUnits) return (+v).toFixed(2);
      return (+v).toFixed(2);
    }

        // highlight + scroll to column matching hovered chart point
    function focusLogColumn(ts,{ tolerance = 2000, center = true, padding = 80, smooth = false, container = null } = {}) {
		  if (!Array.isArray(__timestampIndex) || !__timestampIndex.length) return;

		  // 1) pick nearest timestamp (fallback to DOM if needed)
		  let nearest = nearestTimestamp(ts, __timestampIndex, tolerance);

		  const pickDomNearest = () => {
			const nodes = Array.from(
			  document.querySelectorAll('#sensor-log-head [data-ts], #sensor-log-table [data-ts]')
			);
			if (!nodes.length) return null;
			const domTs = nodes
			  .map(n => Number(n.getAttribute('data-ts')))
			  .filter(Number.isFinite);
			if (!domTs.length) return null;
			return domTs.reduce((best, v) =>
			  Math.abs(v - ts) < Math.abs(best - ts) ? v : best
			, domTs[0]);
		  };

		  const queryByTs = (val) =>
			document.querySelector(
			  `#sensor-log-table [data-ts="${val}"], #sensor-log-head [data-ts="${val}"]`
			);

		  if (nearest == null || !queryByTs(nearest)) {
			  const domNearest = pickDomNearest();
			if (domNearest == null) return;
			  nearest = domNearest;
		  }

		  // 2) highlight
		  clearActiveCol();
		  document.querySelectorAll(
			  `#sensor-log-table [data-ts="${nearest}"], #sensor-log-head [data-ts="${nearest}"]`
			).forEach(el => el.classList.add('active-col'));

		  // 3) find a horizontal scroller and scroll only left/right
		  const targetEl = queryByTs(nearest);
		  if (!targetEl) return;

		  const scroller = container || findHorizontalScroller(targetEl) || (typeof logWrapEl !== 'undefined' ? logWrapEl : null);
		  if (!scroller) return;

		  const elRect = targetEl.getBoundingClientRect();
		  const scRect = scroller.getBoundingClientRect();
		  const elLeftInScroller = (elRect.left - scRect.left) + scroller.scrollLeft;

		  let targetLeft = center
			? elLeftInScroller - (scroller.clientWidth - targetEl.offsetWidth) / 2
			: elLeftInScroller - padding;

		  // clamp within scrollable range
		  const maxLeft = Math.max(0, scroller.scrollWidth - scroller.clientWidth);
		  targetLeft = Math.max(0, Math.min(targetLeft, maxLeft));

		  if (smooth && 'scrollTo' in scroller) {
			  scroller.scrollTo({ left: targetLeft, behavior: 'smooth' });
		  } else {
			  scroller.scrollLeft = targetLeft;
		  }

		  // Optional: keep keyboard focus without vertical jump
		  // if (!targetEl.hasAttribute('tabindex')) targetEl.setAttribute('tabindex', '-1');
		  // targetEl.focus({ preventScroll: true });
		}

		// Helper: find nearest ancestor that can scroll horizontally
		function findHorizontalScroller(el) {
		  let node = el;
		  while (node && node !== document.body) {
        const style = getComputedStyle(node);
        const overflowX = style.overflowX;
        const canScrollX =
          (overflowX === 'auto' || overflowX === 'scroll' || overflowX === 'overlay') &&
          node.scrollWidth > node.clientWidth;
        if (canScrollX) return node;
        node = node.parentElement;
		  }
		  return null;
		}

    function clearActiveCol() {
      document.querySelectorAll('#sensor-log-table th.active-col, #sensor-log-table td.active-col')
        .forEach(el => el.classList.remove('active-col'));
    }

    // Chart hover → logs focus
    function handleChartHover(evt) {
	  if (!chart) return;
	  const pts = chart.getElementsAtEventForMode(evt, 'nearest', {intersect: true}, false);
	  if (!pts.length) return;

	  const { datasetIndex, index } = pts[0];
	  const ds = chart.data.datasets[datasetIndex];
	  const pt = ds?.data?.[index];
	  const ts = typeof pt?.x === 'number' ? pt.x : Date.parse(pt?.x);
	  if (Number.isFinite(ts)) focusLogColumn(ts);
	}
    function sensorIdFromName(name) {
    return String(name).toLowerCase().replace(/[^\w]+/g, '_');
  }

  function buildMiniChartConfig(history, style = 'main') {
    const data = Array.isArray(history) && history.length ? history : [0];
    const labels = style === 'small' ? data.slice(-5).map((_, i) => i + 1) : data.map((_, i) => i + 1);
    const series = style === 'small' ? data.slice(-5) : data;
    const color  = style === 'small' ? '#8ecae6' : '#36527a';
    const width  = style === 'small' ? 1.5 : 2;

    return {
      type: 'line',
      data: {
        labels,
        datasets: [{
          data: series,
          borderColor: color,
          borderWidth: width,
          fill: false,
          tension: 0.4,
          pointRadius: 0,
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: { x: { display: false }, y: { display: false } },
        plugins: { legend: { display: false }, tooltip: { enabled: false } }
      }
    };
  }

  function upsertSensorChartsFromLatest(latestArray) {
    if (!Array.isArray(latestArray)) return;

    latestArray.forEach(sensor => {
      const id = sensorIdFromName(sensor.name);
      const history = Array.isArray(sensor.history) && sensor.history.length ? sensor.history : [sensor.value];

      // Update the numeric value text
      const valueEl = document.getElementById(`${id}_value`);
      const icon = document.getElementById(`${id}_icon`);
      if(sensor.severity === 'less_critical') {
        if(icon) icon.className = 'alert-icon warning';
      } else if(sensor.severity === 'critical') {
        if(icon) icon.className = 'alert-icon';
      } else {
        if(icon) icon.className = 'alert-icon white';
      }
      if (valueEl) valueEl.textContent = sensor.value;

      // MAIN chart
      const mainCanvas = document.getElementById(`chart_${id}`);
      if (mainCanvas) {
        const existMain = __sensorCharts.main.get(id);
        if (existMain) {
          // Update data
          existMain.data.labels = history.map((_, i) => i + 1);
          existMain.data.datasets[0].data = history;
          existMain.update('none');
        } else {
          const cfg = buildMiniChartConfig(history, 'main');
          __sensorCharts.main.set(id, new Chart(mainCanvas.getContext('2d'), cfg));
        }
      }

      // SMALL chart (last 5)
      const smallCanvas = document.getElementById(`chart_${id}_small`);
      if (smallCanvas) {
        const existSmall = __sensorCharts.small.get(id);
        if (existSmall) {
          const last5 = history.slice(-5);
          existSmall.data.labels = last5.map((_, i) => i + 1);
          existSmall.data.datasets[0].data = last5;
          existSmall.update('none');
        } else {
          const cfgSmall = buildMiniChartConfig(history, 'small');
          __sensorCharts.small.set(id, new Chart(smallCanvas.getContext('2d'), cfgSmall));
        }
      }
    });
  }

  function renderHeatmap(domains) {
    if (!Array.isArray(domains)) return;

    domains.forEach(domain => {
      (domain.sensors || []).forEach(s => {
        // Prefer ID if present, else fallback to data attribute
        // Keep both to be resilient
        const sid = `sensor-${s.name}`;
        const el = document.getElementById(sid)
              || document.querySelector(`.sq[data-sensor="${CSS.escape(s.name)}"]`);
        if (!el) return;

        el.style.background = s.color || '';
        el.style.border = s.border || '';
        el.title = `${s.name}: ${s.value} (i=${s.intensity})`;

        // If you also show the numeric value elsewhere, update it here similarly
      });
    });
  }
});
</script>
<script defer>
(function () {
  const containerSel = '#conflict-sections';

  function setCardState(collapseEl, open) {
    const card = collapseEl.closest('.card');
    if (!card) return;

    // toggle card classes
    card.classList.toggle('is-open', !!open);
    card.classList.toggle('is-closed', !open);

    // toggle header link classes (and keep Bootstrap's 'collapsed' in sync)
    const headerLink = card.querySelector('.card-header a[data-bs-toggle="collapse"]');
    if (headerLink) {
      headerLink.classList.toggle('is-open', !!open);
      headerLink.classList.toggle('collapsed', !open);
      headerLink.setAttribute('aria-expanded', String(!!open));
    }
  }

  function hideAll() {
    document.querySelectorAll(`${containerSel} .collapse`).forEach(el => {
      const inst = bootstrap.Collapse.getOrCreateInstance(el, { toggle: false });
      inst.hide();
      el.classList.remove('show');
      setCardState(el, false);
    });
  }

  function openOnly(target) {
    if (!target) return;

    // Close others
    document.querySelectorAll(`${containerSel} .collapse.show`).forEach(el => {
      if (el !== target) {
        bootstrap.Collapse.getOrCreateInstance(el, { toggle: false }).hide();
        setCardState(el, false);
      }
    });

    // Open target
    bootstrap.Collapse.getOrCreateInstance(target, { toggle: false }).show();
    setCardState(target, true);

    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
  }

  // Hide all on load
  document.addEventListener('DOMContentLoaded', hideAll);

  // Keep classes in sync even if Bootstrap toggles via data attributes
  document.addEventListener('show.bs.collapse', e => setCardState(e.target, true));
  document.addEventListener('hide.bs.collapse', e => setCardState(e.target, false));

  // Left pyramid triangles → open only that section
  document.addEventListener('click', function (e) {
    const tri = e.target.closest('.pyr-triangle[data-id]');
    if (!tri) return;
    const target = document.getElementById(tri.getAttribute('data-id'));
    openOnly(target);
  });

  // Right headers behave the same (open one, close others)
  document.addEventListener('click', function (e) {
    const headerLink = e.target.closest(
      `${containerSel} [data-bs-toggle="collapse"][href^="#"], ` +
      `${containerSel} [data-bs-toggle="collapse"][data-bs-target^="#"]`
    );
    if (!headerLink) return;

    e.preventDefault(); // we control the toggle to ensure "only one open"
    const id = headerLink.getAttribute('href') || headerLink.getAttribute('data-bs-target');
    const target = document.querySelector(id);
    openOnly(target);
  });
})();
</script>