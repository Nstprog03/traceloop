@extends('layouts.app')
@section('title')
    Heat Map Sensor Dashboard
@endsection
@section('content')

<style>
    /* Base metric card container */
	.metric-card {
	  border-radius: 12px;
	  box-shadow: 0 2px 6px rgba(0,0,0,0.1);
	  background-color: #fff;
	  margin-bottom: 20px;
	  height: 300px;
	  position: relative;
	  overflow: hidden;
	  padding-top: 50px; /* space for header strip */
	  text-align: center;
	  border:1px solid #36527a;
	}

	/* Header strip */
	.metric-header {
	  position: absolute;
	  top: 0;
	  left: 0;
	  width: 100%;
	  height: 50px;             /* header height */
	  display: flex;
	  align-items: center;
	  justify-content: center;
	  font-weight: 700;
	  font-size: 2.1rem;
	  color: #fff;
	  border-top-left-radius: 12px;
	  border-top-right-radius: 12px;
	}

	/* Individual header colors */
	.bg-il6 {
	  background-color: #36527a; /* teal tone */
	}
	.bg-lactate {
	  background-color: #36527a; /* blue */
	}
	.bg-map {
	  background-color: #36527a; /* dark navy */
	}
	.bg-glucose {
	  background-color: #36527a; /* warm orange */
	}
	.bg-inr {
	  background-color: #36527a; /* muted green-blue */
	}

    .metric-card h5 {
        font-weight: 600;
        color: #1d3557;
        margin-bottom: 5px;
    }

    .metric-value {
        font-size: 2rem;
        font-weight: 700;
        color: #1d3557;
		margin-bottom:15px;
		margin-top:15px;
    }

    canvas {
        width: 100%;
        height: 60px !important;
        margin-top: 5px;
        margin-bottom: 5px;
    }

    /* === Small chart next to alert === */
    .alert-row {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        margin-top: 5px;
    }

    .alert-icon {
        color: #e63946;
        font-size: 4.5rem; /* Bigger icon */
        flex-shrink: 0;
    }

    .alert-icon.warning {
        color: #ffb703;
    }

    .mini-chart {
        height: 25px !important;
        flex-grow: 1;
        opacity: 0.9;
    }
	
	/* ============================
	SYSTEM CATEGORY HEATMAP STYLES
	============================ */
	.system-card {
		color: #fff;
		font-weight: 600;
		height: 160px;
		margin-bottom: 20px;
		overflow: hidden;
		position: relative;
		box-shadow: 0 2px 6px rgba(0,0,0,0.1);
		transition: transform 0.2s ease, box-shadow 0.2s ease;
	}

	.system-card:hover {
		transform: scale(1.05);
		box-shadow: 0 3px 8px rgba(0,0,0,0.15);
	}

	/* Position text at top of section */
	.system-header {
		position: absolute;
		top: 5px;
		left: 0;
		width: 100%;
		text-align: center;
		font-size: 1.8rem;
		font-weight: 700;
		z-index: 2;
		letter-spacing:2px;
	}

	/* MULTI-LINE HEATMAP EFFECT USING REPEATING LINEAR GRADIENTS */
	.bg-cardiovascular {
		background: repeating-linear-gradient(
			to bottom,
			#4a90e2,  /* medium blue */
			#4a90e2 25%,
			#7fb3e6 25%, /* light blue */
			#7fb3e6 50%,
			#5a9bd5 50%, /* blue again */
			#5a9bd5 75%,
			#a3c8ed 75%, /* bright light blue */
			#a3c8ed 100%
		);
	}

	.bg-metabolic {
		background: repeating-linear-gradient(
			to bottom,
			#5db7a1,  /* 1 - medium teal green */
			#5db7a1 25%,
			#9fd5c3 25%, /* 2 - light mint green */
			#9fd5c3 50%,
			#6fbfa8 50%, /* 3 - teal again */
			#6fbfa8 75%,
			#b9e4d2 75%, /* 4 - bright pale mint */
			#b9e4d2 100%
		);
	}

	.bg-renal {
		background: repeating-linear-gradient(
			to bottom,
			#9b8fc1,  /* 1 - medium lavender purple */
			#9b8fc1 25%,
			#c5b8dd 25%, /* 2 - light lavender */
			#c5b8dd 50%,
			#ab9ccc 50%, /* 3 - soft purple */
			#ab9ccc 75%,
			#d5c9e8 75%, /* 4 - pale lilac */
			#d5c9e8 100%
		);
	}
	
	.bg-renal::before {
	  content: '';
	  display: block;
	  background-color: #b48edb;
	  height: 40px;
	  border-top-left-radius: 8px;
	  border-top-right-radius: 8px;
	}

	.bg-inflammatory {
		background: repeating-linear-gradient(
			to bottom,
			#f28b82,  /* 1 - coral/salmon */
			#f28b82 25%,
			#fbbda6 25%, /* 2 - light peach */
			#fbbda6 50%,
			#f4a391 50%, /* 3 - medium coral */
			#f4a391 75%,
			#fdd5c1 75%, /* 4 - pale peach */
			#fdd5c1 100%
		);
	}

	.bg-support {
		background: repeating-linear-gradient(
			to bottom,
			#7a8593,  /* 1 - dark gray-blue */
			#7a8593 25%,
			#9ba3af 25%, /* 2 - medium gray-blue */
			#9ba3af 50%,
			#b7bcc4 50%, /* 3 - light steel gray */
			#b7bcc4 75%,
			#d4d7dc 75%, /* 4 - pale gray (bottom) */
			#d4d7dc 100%
		);
	}
	
	.glucose-card {
	  border-radius: 16px;
	  box-shadow: 0 2px 6px rgba(0,0,0,0.1);
	  border: 1px solid #36527a;
	  background: #fff;
	  padding: 10px;
	}

	.glucose-card .card-body {
	  padding: 20px;
	}

	.labels-side {
	  display: flex;
	  flex-direction: column;
	  justify-content: space-between;
	  height: 120px;
	  padding-left: 20px;
	}

	.chart-label {
	  font-weight: 700;
	  font-size: 1rem;
	  color: #0d3b66;
	}

	canvas {
	  width: 100% !important;
	  height: 120px !important;
	}


    body {
        background-color: #f7f9fb;
    }
</style>
<style>
.card-header {
    border-radius: 6px !important;
    transition: background-color 0.2s ease;
}
.card-header:hover {
    background-color: #e9ecef;
}
.table th, .table td {
    vertical-align: middle !important;
}
.badge-pill {
    font-size: 0.75rem;
    padding: 0.35em 0.65em;
}

.badge {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font-weight: 600;
  font-size: 0.85rem;
  padding: 0.45rem 0.9rem;
  border-radius: 50px;
  letter-spacing: 0.2px;
  line-height: 1;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
  transition: all 0.15s ease;
}

/* red “Therapy” style */
.badge-danger {
  background-color: #e74c3c !important;
  color: #fff;
}

/* yellow/orange “Soft” / “Drug-g” style */
.badge-warning {
  background-color: #f4b400 !important;
  color: #212529 !important;
}

/* grey default */
.badge-secondary {
  background-color: #dee2e6 !important;
  color: #495057 !important;
}

/* blue primary (if needed) */
.badge-primary {
  background-color: #36527a !important;
  color: #fff !important;
}

/* hover effect for buttons or interactive badges */
.badge:hover {
  transform: translateY(-1px);
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
}

/* subtle text smaller for x count */
.badge small {
  font-size: 0.75rem;
  opacity: 0.9;
}

 .panel{
    max-width: 760px;
    margin: 0 auto;
    border-radius: var(--panel-radius);
    overflow: hidden;                 /* keeps rounded corners */
    background: #ffffff;
    box-shadow: 0 6px 24px rgba(0,0,0,.06);
  }

  /* header with NAME */
  .panel__header{
    height: var(--header-h);
    display:flex;
    align-items:center;
    padding: 0 20px;
    color:#fff;
    background:#8f6cc6;              /* change as you like */
    font-size: 26px;
    font-weight: 700;
    letter-spacing:.2px;
  }

  /* body area with left bar, grid, right bar */
  .panel__body{
    display:grid;
    grid-template-columns: var(--bar-w) 1fr var(--bar-w);
    align-items:stretch;
  }

  /* side bars (set colors individually) */
  .bar-left{ background:#66c2b4; }    /* change */
  .bar-right{ background:#f4a088; }   /* change */

  .grid{
    display:grid;
    grid-template-columns: repeat(3, 1fr); /* 3x2 like the screenshot */
    gap: var(--gap);
  }
  .sq{
    aspect-ratio: 1 / 1;
    background:#e7e0f3;               /* default; override per box */
    /* optional subtle border: */
    /* border:1px solid #dedbe6; */
  }

  /* Example: style squares individually (replace/delete) */
  #sq1{ background:#cdb9ea; }
  #sq2{ background:#bfa7e5; }
  #sq3{ background:#b49de0; }
  #sq4{ background:#b89fe3; }
  #sq5{ background:#a98fdb; }
  #sq6{ background:#b79fe3; }
  
  .grid .sq {
  background: rgb(var(--r), var(--g), var(--b));
  border: var(--bd);
}
.bar-left, .bar-right { background: rgb(var(--r), var(--g), var(--b)); }
</style>


<div class="py-4">
    <div class="row justify-content-center">
	  @foreach ($latest as $sensor)
		@php
		  $id = strtolower(preg_replace('/[^\w]+/', '_', $sensor->name));
		@endphp

		<div class="col-md-2 col-sm-4 col-6">
		  <div class="metric-card">
			<div class="metric-header bg-il6">{{ $sensor->name }}</div>

			<div class="metric-value" id="{{ $id }}_value">{{ $sensor->value }}</div>

			<canvas id="chart_{{ $id }}"></canvas>

			<div class="row p-3">
			  <div class="col-md-3">
				<div class="alert-icon">&#9888;</div>
			  </div>
			  <div class="col-md-9">
				<canvas id="chart_{{ $id }}_small" class="mini-chart"></canvas>
			  </div>
			</div>
		  </div>
		</div>
	  @endforeach
		{{-- Middle Live-Conflicts summary --}}
		<div class="col-md-4">
			<div class="card border-0 shadow-sm" style="border-radius:12px;">
				<div class="card-body">
					<h2 class="font-weight-bold mb-1">Live conflicts</h2>
					<small class="text-muted d-block mb-3">
						Last change · {{ optional($conflicts->last())->created_at?->format('Y-m-d H:i:s') ?? 'N/A' }}
					</small>

					{{-- Summary badges --}}
					<div class="mb-3">
						@php
							$kinds = $conflicts->groupBy('kind')->map->count();
						@endphp
						@foreach($kinds as $kind => $count)
							@php
								$badge = match(strtolower($kind)) {
									'therapy'    => 'badge-danger',
									'drug-guard' => 'badge-warning text-dark',
									'soft'       => 'badge-warning text-dark',
									default      => 'badge-secondary'
								};
							@endphp
							<span class="badge badge-pill {{ $badge }} px-3 py-2 mr-2">
								{{ ucfirst($kind) }} × {{ $count }}
							</span>
						@endforeach
					</div>

					{{-- Conflicts grouped by scope --}}
					<div class="list-group small">
						@foreach($conflicts->groupBy('scope') as $scope => $items)
							@php $collapseId = 'conflict_' . Str::slug($scope); @endphp
							<a href="#{{ $collapseId }}" data-toggle="collapse"
							   class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
								<span>{{ $scope }}</span>
								<span class="text-primary">({{ $items->count() }} live)</span>
							</a>

							<div id="{{ $collapseId }}" class="collapse">
								<div class="p-2 border-top">
									<table class="table table-sm mb-0">
										<thead>
											<tr class="text-muted small">
												<th>Time</th>
												<th>Sensor</th>
												<th>Reading</th>
												<th>Action</th>
											</tr>
										</thead>
										<tbody>
											@foreach($items as $c)
												<tr>
													<td>{{ \Carbon\Carbon::parse($c->created_at)->format('H:i:s') }}</td>
													<td>{{ Str::before($c->scope,'↔') }}</td>
													<td>{{ Str::afterLast($c->reason,'=') }}</td>
													<td>{{ $c->orders[0]['drug_guard_action'] ?? '—' }}</td>
												</tr>
											@endforeach
										</tbody>
									</table>
									<div class="text-right text-muted small mt-1">
										Updated {{ $items->first()->updated_at?->format('Y-m-d H:i:s') }}
									</div>
								</div>
							</div>
						@endforeach
					</div>
				</div>
			</div>
		</div>

		{{-- Right detailed card (first scope open) --}}
		@php $firstScope = $conflicts->groupBy('scope')->first(); @endphp
		@if($firstScope)
			@php $scopeName = $conflicts->groupBy('scope')->keys()->first(); @endphp
			<div class="col-md-4">
				<div class="card border-0 shadow-sm" style="border-radius:12px;">
					<div class="card-body">
						<div class="d-flex justify-content-between align-items-center mb-2">
							<h6 class="font-weight-bold mb-0">{{ $scopeName }}</h6>
							<span class="text-danger" style="font-size:1.3rem;">&#9888;</span>
						</div>

						<table class="table table-sm mb-0">
							<thead>
								<tr class="text-muted small">
									<th>Time</th>
									<th>Sensor</th>
									<th>Reading</th>
									<th>Action</th>
								</tr>
							</thead>
							<tbody>
								@foreach($firstScope as $c)
									<tr>
										<td>{{ \Carbon\Carbon::parse($c->created_at)->format('H:i:s') }}</td>
										<td>{{ Str::before($c->scope,'↔') }}</td>
										<td>{{ Str::afterLast($c->reason,'=') }}</td>
										<td>{{ $c->orders[0]['drug_guard_action'] ?? '—' }}</td>
									</tr>
								@endforeach
							</tbody>
						</table>
					</div>
				</div>
			</div>
		@endif
	</div>

	<!-- =========================
     SECOND SECTION: SYSTEM OVERVIEW / HEATMAP
	========================= -->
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

	<div class="row justify-content-center">
	  @foreach ($domainColorsN as $labelKey => [$rBase, $gBase, $bBase])
		@php
		  // Get sensors for this normalized key (cap to 6)
		  $sensors = $domainSensorsN->get($labelKey, collect())->take(6);
		  $count   = $sensors->count();

		  // Nice display label (optional): use one from your original map if you want
		  $displayLabel = collect($domainColors)->keys()->first(fn ($k) => $norm($k) === $labelKey) ?? $labelKey;

		  // Header color from average intensity of shown sensors
		  $avgI = $count ? max(min($sensors->avg('intensity'), 1), 0) : 0;
		  $fH   = 0.3 + ($avgI * 0.7);
		  $rH   = intval($rBase * $fH);
		  $gH   = intval($gBase * $fH);
		  $bH   = intval($bBase * $fH);
		  $lum  = 0.2126*$rH + 0.7152*$gH + 0.0722*$bH;
		  $headerText = $lum > 160 ? '#111' : '#fff';
		@endphp

		<div class="col-md-2 col-sm-4 col-6 mb-3">
		  <section class="panel">
			<div class="panel__header" style="background:rgb({{ $rH }},{{ $gH }},{{ $bH }});color:{{ $headerText }};">
			  {{ $displayLabel }}
			</div>

			<div class="panel__body">
			  <div class="bar-left" style="background:rgb({{ $rH }},{{ $gH }},{{ $bH }});"></div>

			  <div class="grid-wrap">
				<div class="grid">
				  @foreach ($sensors as $sensor)
					@php
					  $f = 0.3 + ($sensor->intensity * 0.7);
					  $r = intval($rBase * $f);
					  $g = intval($gBase * $f);
					  $b = intval($bBase * $f);
					@endphp
					<div class="sq"
						 title="{{ $sensor->name }}: {{ round($sensor->value, 2) }} (i={{ round($sensor->intensity, 2) }})"
						 style="background:rgb({{ $r }},{{ $g }},{{ $b }});border: {{ $sensor->intensity >= $threshold ? '2px solid rgba(0,0,0,0.35)' : '1px solid rgba(0,0,0,0.08)' }};">
					</div>
				  @endforeach

				  {{-- Pad to exactly 6 boxes --}}
				  @for ($i = $count; $i < 6; $i++)
					<div class="sq" style="background:#f2f2f2;border:1px solid rgba(0,0,0,0.08);" title="No data"></div>
				  @endfor
				</div>
			  </div>

			  <div class="bar-right" style="background:rgb({{ $rH }},{{ $gH }},{{ $bH }});"></div>
			</div>
		  </section>
		</div>
	  @endforeach
	</div>


	<div class="row justify-content-center">
		<div class="col-md-10 col-sm-4 col-6">
		  <div class="card glucose-card">
			<div class="card-body">
			  <div class="row align-items-center">
				<!-- Left labels -->
				<div class="col-md-2 col-3 text-left labels-side">
				  <div class="chart-label">Insulin dose</div>
				  <div class="chart-label">Glucose</div>
				</div>

				<!-- Chart area -->
				<div class="col-md-10 col-9">
				  <canvas id="insulinGlucoseChart" height="100"></canvas>
				</div>
			  </div>
			</div>
		  </div>
		</div>
	</div>
</div>
@endsection

@push('js-scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const sensors = @json($latest);

  sensors.forEach(sensor => {
    const id = sensor.name.toLowerCase().replace(/[^\w]+/g, '_');
    const history = sensor.history && sensor.history.length ? sensor.history : [sensor.value];
    const mainCanvas = document.getElementById(`chart_${id}`);
    const smallCanvas = document.getElementById(`chart_${id}_small`);

    if (!mainCanvas || !smallCanvas) {
      console.warn(`Canvas not found for ${sensor.name}`);
      return;
    }

    // MAIN chart with real data
    new Chart(mainCanvas.getContext('2d'), {
      type: 'line',
      data: {
        labels: history.map((_, i) => i + 1),
        datasets: [{
          data: history,
          borderColor: '#36527a',
          borderWidth: 2,
          fill: false,
          tension: 0.4,
          pointRadius: 0
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: { x: { display: false }, y: { display: false } },
        plugins: { legend: { display: false }, tooltip: { enabled: false } }
      }
    });

    // SMALL chart (show last 5)
    new Chart(smallCanvas.getContext('2d'), {
      type: 'line',
      data: {
        labels: history.slice(-5).map((_, i) => i + 1),
        datasets: [{
          data: history.slice(-5),
          borderColor: '#8ecae6',
          borderWidth: 1.5,
          fill: false,
          tension: 0.4,
          pointRadius: 0
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: { x: { display: false }, y: { display: false } },
        plugins: { legend: { display: false }, tooltip: { enabled: false } }
      }
    });
  });
});

const insulinData = @json($insulin);
const glucoseData = @json($glucose);

const ctxGlucose = document.getElementById('insulinGlucoseChart').getContext('2d');

new Chart(ctxGlucose, {
  type: 'line',
  data: {
    labels: Array.from({ length: Math.max(insulinData.length, glucoseData.length) }, (_, i) => i + 1),
    datasets: [
      {
        label: 'Insulin dose',
        data: insulinData,
        borderColor: '#2a9d8f',
        borderWidth: 2,
        fill: false,
        tension: 0.4,
        pointRadius: 0
      },
      {
        label: 'Glucose',
        data: glucoseData,
        borderColor: '#e63946',
        borderWidth: 2,
        fill: false,
        tension: 0.4,
        pointRadius: 0
      }
    ]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    scales: {
      x: { display: false },
      y: { display: true } // turn on to confirm scale
    },
    plugins: {
      legend: { display: true },
      tooltip: { enabled: true }
    }
  }
});

</script>
@endpush
