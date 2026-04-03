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
<div class="container-fluid justify-content-center d-flex align-items-center">
<div class="therapy-commands mb-5" style="width: 94.5%;" id="therapy-commands">
  <div class="tc-header">Therapy Commands</div>

  <div class="tc-list">
    
  </div>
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
		<button id="btn-1"  class="px-6 py-1 mb-3 bg-gray-100 rounded min-buttons" title="Last 1 minutes">1m</button>
		<button id="btn-5"  class="px-6 py-1 mb-3 bg-gray-100 rounded min-buttons" title="Last 5 minutes">5m</button>
		<button id="btn-15"  class="px-6 py-1 mb-3 bg-gray-100 rounded min-buttons" title="Last 15 minutes">15m</button>
		<button id="btn-30" class="px-6 py-1 mb-3 bg-gray-100 rounded min-buttons" title="Last 30 minutes">30m</button>
		<button id="btn-720" class="px-6 py-1 mb-3 bg-gray-100 rounded min-buttons" title="Last 12 hours">12h</button>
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
  <div class="container-fluid mb-4">
        <div id="lab-badge" class="trend-badge"></div>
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
				<div class="col-4">Lab</div>
				<div class="col-8" id="cf_sensor">—</div>
			  </div>

			  <div class="row mb-2">
				<div class="col-4">When</div>
				<div class="col-8" id="cf_time">—</div>
			  </div>
		  </div>

      <div id="auditTrail" class="audit hidden">
        <h4>Recent Triggers</h4>
        <ul id="eventList" class="trail"></ul>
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
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/jquery-ui-dist@1.13.2/jquery-ui.min.css">
<script src="https://cdn.jsdelivr.net/npm/jquery-ui-dist@1.13.2/jquery-ui.min.js"></script>

<script>
document.addEventListener("DOMContentLoaded", () => {
  const triggerMetrics = @json($triggerMetricSeries ?? []);

  function safeMs(x) {
    const t = Date.parse(x);
    return Number.isFinite(t) ? t : NaN;
  }

  const datasets = Object.entries(triggerMetrics).map(([name, points]) => {
    const clean = (points || [])
      .filter(p => !p.is_aging)                 // ✅ drop aging rows
      .filter(p => Number.isFinite(safeMs(p.x)))// ✅ drop invalid dates
      .map(p => ({ x: p.x, y: Number(p.y) }));

    return {
      label: name,
      data: clean,
      borderWidth: 2,
      pointRadius: 0,
      tension: 0.2,
    };
  });

  console.log(datasets);

  const ctx = document.getElementById("icuChart").getContext("2d");

  new Chart(ctx, {
    type: "line",
    data: { datasets },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      animation: false,
      parsing: false,
      scales: {
        x: {
          type: "time",
          bounds: "data",
          time: { unit: "minute", displayFormats: { minute: "HH:mm" } },
          ticks: { autoSkip: true, maxTicksLimit: 12 }
        },
        y: { beginAtZero: true }
      },
      plugins: {
        legend: { position: "bottom" },
        tooltip: { mode: "nearest", intersect: false }
      }
    }
  });
});
</script>
